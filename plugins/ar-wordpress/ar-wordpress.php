<?php
/**
 * Plugin Name: AR WordPress – Builder
 * Description: Adrenaline Race: bezpečná instalace prezentační vrstvy a vzorových dat na DEV.
 * Version: 0.1.0-beta.2
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: Fresh Crackers
 * Text Domain: ar-wordpress
 */
defined('ABSPATH') || exit;
define('AR_BUILDER_VERSION', '0.1.0-beta.2');
define('AR_BUILDER_DIR', __DIR__);

/** No database/site changes on plugin activation. */
function ar_builder_is_dev() {
    $host = strtolower((string) wp_parse_url(home_url('/'), PHP_URL_HOST));
    if (in_array($host, ['adrenalinerace.eu', 'www.adrenalinerace.eu'], true)) return false;
    return in_array(wp_get_environment_type(), ['local','development','staging'], true)
        || preg_match('/^(dev|staging|test)[.-]/', $host)
        || preg_match('/\.(test|localhost|local)$/', $host)
        || in_array($host, ['localhost','127.0.0.1','::1'], true);
}
function ar_builder_data() {
    $data = json_decode(file_get_contents(AR_BUILDER_DIR . '/site-data.json'), true);
    if (!is_array($data) || empty($data['pages']) || empty($data['articles'])) {
        return new WP_Error('ar_data', 'Chybí nebo je poškozený instalační soubor.');
    }
    return $data;
}
function ar_builder_insert_page($item) {
    $slug = sanitize_title($item['slug']);
    $found = get_page_by_path($slug, OBJECT, 'page');
    if ($found) {
        if ($found->post_status !== 'publish') return new WP_Error('ar_collision', 'Existující neveřejná stránka: '.$slug);
        return (int)$found->ID;
    }
    $id = wp_insert_post(['post_type'=>'page','post_name'=>$slug,'post_title'=>sanitize_text_field($item['title']),
        'post_status'=>'publish','post_content'=>wp_kses_post($item['content'] ?? '')], true);
    if (!is_wp_error($id)) {
        update_post_meta($id, '_ar_builder_managed', AR_BUILDER_VERSION);
        if (!empty($item['view'])) update_post_meta($id, '_ar_builder_view', sanitize_key($item['view']));
    }
    return $id;
}
function ar_builder_install_theme() {
    require_once ABSPATH . 'wp-admin/includes/file.php';
    $theme = wp_get_theme('ar-theme');
    $upgrade = $theme->exists();
    if ($upgrade && $theme->get('Version') === AR_BUILDER_VERSION) return true;
    // Only the known preceding AR release may be replaced automatically.
    if ($upgrade && ($theme->get('Version') !== '0.1.0-beta.1' || $theme->get('Name') !== 'AR Theme')) {
        return new WP_Error('ar_theme_version', 'Neznámá verze AR Theme. Aktualizuj ji samostatným ZIP balíčkem.');
    }
    if (get_filesystem_method() !== 'direct' || !WP_Filesystem()) return new WP_Error('ar_fs', 'WordPress nemá přímý zápis do themes. Nainstaluj samostatný ZIP AR Theme přes Vzhled → Šablony.');
    global $wp_filesystem;
    $dest = trailingslashit(get_theme_root()) . 'ar-theme';
    if (!$upgrade && $wp_filesystem->exists($dest)) return new WP_Error('ar_theme_dir', 'Složka ar-theme již existuje. Zkontroluj ji ručně.');
    $token = wp_generate_uuid4();
    $stage = $dest . '-stage-' . $token;
    $backup_root = WP_CONTENT_DIR . '/upgrade';
    $backup = $backup_root . '/ar-theme-backup-' . $token;
    if (!$wp_filesystem->mkdir($stage, FS_CHMOD_DIR)) return new WP_Error('ar_mkdir', 'Nelze vytvořit dočasnou složku šablony.');
    $copied = copy_dir(AR_BUILDER_DIR . '/theme/ar-theme', $stage);
    if (is_wp_error($copied)) { $wp_filesystem->delete($stage, true); return $copied; }
    if (!$wp_filesystem->is_file($stage . '/style.css') || !$wp_filesystem->is_file($stage . '/front-page.php')) {
        $wp_filesystem->delete($stage, true);
        return new WP_Error('ar_theme_package', 'Neúplný balíček šablony.');
    }
    if ($upgrade) {
        if ((!$wp_filesystem->is_dir($backup_root) && !$wp_filesystem->mkdir($backup_root, FS_CHMOD_DIR)) || !$wp_filesystem->move($dest, $backup, false)) {
            $wp_filesystem->delete($stage, true);
            return new WP_Error('ar_theme_backup', 'Nelze zálohovat původní AR Theme. Zvol ruční aktualizaci ZIP.');
        }
    }
    if (!$wp_filesystem->move($stage, $dest, false)) {
        if ($upgrade && !$wp_filesystem->move($backup, $dest, false)) {
            return new WP_Error('ar_theme_restore', 'Obnova šablony selhala. Původní složka je uchována v wp-content/upgrade/ar-theme-backup-*.');
        }
        $wp_filesystem->delete($stage, true);
        return new WP_Error('ar_theme_move', 'Nelze přesunout novou šablonu.');
    }
    wp_clean_themes_cache(true);
    $new = wp_get_theme('ar-theme');
    if ($new->exists() && $new->get('Version') === AR_BUILDER_VERSION) return true;
    return new WP_Error('ar_theme', 'WordPress nerozpoznal očekávanou verzi šablony. Případná záloha je v wp-content/upgrade.');
}
function ar_builder_create_menu($name, $entries, $pages) {
    $existing = wp_get_nav_menu_object($name);
    // Existing menus remain unchanged, including menus edited after first install.
    if ($existing) return (int)$existing->term_id;
    $id = wp_create_nav_menu($name);
    if (is_wp_error($id)) return $id;
    foreach ($entries as $slug => $label) {
        if (empty($pages[$slug])) continue;
        $result = wp_update_nav_menu_item($id, 0, ['menu-item-title'=>$label,'menu-item-object-id'=>$pages[$slug],
            'menu-item-object'=>'page','menu-item-type'=>'post_type','menu-item-status'=>'publish']);
        if (is_wp_error($result)) return $result;
    }
    return (int)$id;
}
function ar_builder_seed_articles($items) {
    foreach ($items as $item) {
        if (get_page_by_path($item['slug'], OBJECT, 'post')) continue;
        $id = wp_insert_post(['post_type'=>'post','post_name'=>sanitize_title($item['slug']),
            'post_title'=>sanitize_text_field($item['title']),'post_status'=>'publish',
            'post_content'=>wp_kses_post($item['content']),'post_excerpt'=>sanitize_text_field($item['excerpt'])], true);
        if (is_wp_error($id)) return $id;
        update_post_meta($id, '_ar_builder_managed', AR_BUILDER_VERSION);
        $url = esc_url_raw($item['image'] ?? '');
        if ($url && wp_parse_url($url, PHP_URL_HOST) === 'adrenalinerace.eu') update_post_meta($id, '_ar_builder_image_url', $url);
        $cats = [];
        foreach ($item['categories'] as $name) {
            $term = term_exists($name,'category');
            if (!$term) $term = wp_insert_term($name,'category');
            if (is_wp_error($term)) return $term;
            $cats[] = (int)(is_array($term) ? $term['term_id'] : $term);
        }
        if ($cats) wp_set_post_categories($id,$cats);
    }
    return true;
}
function ar_builder_seed_products($items) {
    if (!class_exists('WC_Product_Simple')) return new WP_Error('ar_wc', 'Aktivuj WooCommerce a opakuj instalaci, pokud chceš vzorové produkty.');
    foreach ($items as $item) {
        if (wc_get_product_id_by_sku($item['sku']) || get_page_by_path($item['slug'], OBJECT, 'product')) continue;
        $term = term_exists($item['category'], 'product_cat');
        if (!$term) $term = wp_insert_term($item['category'],'product_cat');
        if (is_wp_error($term)) return $term;
        try {
            $p = new WC_Product_Simple();
            $p->set_name($item['title']); $p->set_slug($item['slug']);
            $p->set_sku($item['sku']); $p->set_regular_price((string)$item['price']);
            $p->set_description('Testovací produkt pro ověření prezentace a košíku na DEV. Není skutečnou nabídkou.');
            $p->set_short_description($item['description']); $p->set_status('publish');
            $p->set_stock_status('instock'); $p->set_category_ids([(int)(is_array($term) ? $term['term_id'] : $term)]);
            $p->update_meta_data('_ar_builder_managed', AR_BUILDER_VERSION);
            if (!$p->save()) return new WP_Error('ar_product','Nelze uložit testovací produkt.');
        } catch (Exception $e) { return new WP_Error('ar_product', 'Nelze vytvořit testovací produkt: '.$item['sku']); }
    }
    return true;
}
function ar_builder_wc_pages(&$pages) {
    if (!class_exists('WooCommerce')) return true;
    foreach (['shop'=>['obchod','Obchod',''], 'cart'=>['kosik','Košík','[woocommerce_cart]'],
        'checkout'=>['pokladna','Pokladna','[woocommerce_checkout]'],
        'myaccount'=>['muj-ucet','Můj účet','[woocommerce_my_account]']] as $type=>$def) {
        $current = wc_get_page_id($type);
        if ($current > 0 && get_post_status($current) === 'publish') { $pages[$def[0]] = $current; continue; }
        $id = ar_builder_insert_page(['slug'=>$def[0],'title'=>$def[1],'content'=>$def[2]]);
        if (is_wp_error($id)) return $id;
        update_option('woocommerce_'.$type.'_page_id',$id);
        $pages[$def[0]] = $id;
    }
    return true;
}
function ar_builder_install($demo) {
    if (!ar_builder_is_dev()) return new WP_Error('ar_dev','Instalátor je povolen pouze na DEV/staging, nikdy na adrenalinerace.eu.');
    if (is_multisite()) return new WP_Error('ar_multisite','První beta nepodporuje multisite.');
    if ($demo && !class_exists('WooCommerce')) return new WP_Error('ar_wc','Nejdřív aktivuj WooCommerce, nebo zruš volbu vzorových dat.');
    $data = ar_builder_data(); if (is_wp_error($data)) return $data;
    $r = ar_builder_install_theme(); if (is_wp_error($r)) return $r;
    $pages=[];
    foreach ($data['pages'] as $item) {
        $id=ar_builder_insert_page($item); if (is_wp_error($id)) return $id;
        $pages[$item['slug']]=$id;
    }
    $r=ar_builder_wc_pages($pages); if (is_wp_error($r)) return $r;
    if ($demo) {
        $r=ar_builder_seed_articles($data['articles']); if (is_wp_error($r)) return $r;
        $r=ar_builder_seed_products($data['products']); if (is_wp_error($r)) return $r;
    }
    $primary=ar_builder_create_menu('AR – hlavní menu',$data['menu'],$pages); if (is_wp_error($primary)) return $primary;
    $footer=ar_builder_create_menu('AR – patička',$data['footer'],$pages); if (is_wp_error($footer)) return $footer;
    // Snapshot once for reversible presentation switch (no content deletion).
    if (!get_option('ar_builder_previous')) add_option('ar_builder_previous', [
        'theme'=>get_stylesheet(),'show_on_front'=>get_option('show_on_front'),'page_on_front'=>get_option('page_on_front'),
        'page_for_posts'=>get_option('page_for_posts')], '', false);
    switch_theme('ar-theme');
    $locations=get_theme_mod('nav_menu_locations',[]);
    if (empty($locations['primary'])) $locations['primary']=$primary;
    if (empty($locations['footer'])) $locations['footer']=$footer;
    set_theme_mod('nav_menu_locations',$locations);
    update_option('show_on_front','page'); update_option('page_on_front',$pages['homepage']);
    // Keep an existing posts page unless it is the new front page; Live has its own view.
    if ((int)get_option('page_for_posts') === (int)$pages['homepage']) update_option('page_for_posts',0);
    update_option('ar_builder_installed',AR_BUILDER_VERSION,false);
    return true;
}
function ar_builder_restore() {
    if (!ar_builder_is_dev()) return new WP_Error('ar_dev','Pouze DEV.');
    $old=get_option('ar_builder_previous');
    if (!$old || !wp_get_theme($old['theme'])->exists()) return new WP_Error('ar_restore','Původní šablona není dostupná.');
    switch_theme($old['theme']);
    foreach (['show_on_front','page_on_front','page_for_posts'] as $key) update_option($key,$old[$key]);
    delete_option('ar_builder_previous'); delete_option('ar_builder_installed');
    return true;
}
add_action('admin_menu', function () {
    add_theme_page('AR WordPress','AR WordPress','manage_options','ar-wordpress','ar_builder_admin');
});
function ar_builder_admin() {
    if (!current_user_can('manage_options')) return;
    $message=null;
    if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['ar_action'])) {
        check_admin_referer('ar_builder_action');
        if (!current_user_can('switch_themes') || !current_user_can('install_themes')) wp_die('Nedostatečné oprávnění.');
        if ($_POST['ar_action']==='restore') $message=ar_builder_restore();
        elseif ($_POST['ar_action']==='install' && !empty($_POST['ar_confirm'])) $message=ar_builder_install(!empty($_POST['ar_demo']));
    }
    echo '<div class="wrap"><h1>AR WordPress – '.esc_html(AR_BUILDER_VERSION).'</h1>';
    if (is_wp_error($message)) echo '<div class="notice notice-error"><p>'.esc_html($message->get_error_message()).'</p></div>';
    elseif ($message===true) echo '<div class="notice notice-success"><p>Hotovo. Ověř web a dostupnost integrací.</p></div>';
    echo '<p>Instaluje AR Theme, vytvoří chybějící stránky a navigaci. Existující obsah, ceny, objednávky a pluginy nemaže ani nepřepisuje.</p>';
    if (!ar_builder_is_dev()) { echo '<div class="notice notice-warning"><p>Instalace blokována: tento web není DEV. Použij WP_ENVIRONMENT_TYPE = staging nebo development na testovací doméně.</p></div></div>'; return; }
    echo '<p>WooCommerce: '.(class_exists('WooCommerce')?'aktivní':'neaktivní – pro testovací produkty aktivuj').'</p><form method="post">';
    wp_nonce_field('ar_builder_action');
    echo '<input type="hidden" name="ar_action" value="install"><p><label><input type="checkbox" name="ar_demo" value="1" '.checked(class_exists('WooCommerce'),true,false).'> Přidat 10 vzorových článků a 5 testovacích produktů</label></p><p><label><input required type="checkbox" name="ar_confirm" value="1"> Potvrzuji, že jde o DEV a mám zálohu.</label></p>';
    submit_button('Nainstalovat prezentační vrstvu'); echo '</form>';
    if (get_option('ar_builder_previous')) { echo '<hr><form method="post">'; wp_nonce_field('ar_builder_action'); echo '<input type="hidden" name="ar_action" value="restore">'; submit_button('Obnovit původní šablonu a titulní stránku','secondary'); echo '</form><p>Obnovení nemaže zkušební stránky, menu ani produkty.</p>'; }
    echo '</div>';
}
