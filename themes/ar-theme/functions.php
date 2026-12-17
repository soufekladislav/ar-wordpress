<?php
if (!defined('ABSPATH')) { exit; }
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('woocommerce');
    add_theme_support('responsive-embeds');
    register_nav_menus(['primary' => 'Hlavní navigace', 'footer' => 'Patička']);
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('fresh-design', get_template_directory_uri() . '/assets/fresh-design-v1.css', [], '1.0.0');
    wp_enqueue_style('ar-theme', get_stylesheet_uri(), ['fresh-design'], '0.1.0-beta.2');
    wp_enqueue_script('fresh-menu', get_template_directory_uri() . '/assets/menu.js', [], '0.1.0-beta.2', true);
});

function ar_url($slug) {
    // Match the existing live event taxonomy when available; DEV uses a shortcode page.
    if ($slug==='udalosti' && taxonomy_exists('product_cat')) {
        $term=get_term_by('slug','prehled-udalosti','product_cat');
        if($term) { $url=get_term_link($term); if(!is_wp_error($url)) return $url; }
    }
    if ($slug==='adrenaline-shop') {
        $shop=get_page_by_path('obchod',OBJECT,'page');
        if ($shop && $shop->post_status==='publish' && (int)get_option('woocommerce_shop_page_id') !== (int)$shop->ID) return get_permalink($shop);
    }
    if ($slug==='homepage') return home_url('/');
    if (function_exists('wc_get_page_permalink') && in_array($slug,['obchod','kosik','pokladna','muj-ucet'],true)) {
        $key=['obchod'=>'shop','kosik'=>'cart','pokladna'=>'checkout','muj-ucet'=>'myaccount'][$slug];
        if (wc_get_page_id($key)>0) return wc_get_page_permalink($key);
    }
    $p=get_page_by_path($slug,OBJECT,'page');
    return $p && $p->post_status==='publish' ? get_permalink($p) : '';
}
function ar_link($slug,$label,$class='ar-button') {
    $url=ar_url($slug); if ($url) echo '<a class="'.esc_attr($class).'" href="'.esc_url($url).'">'.esc_html($label).'</a>';
}
function ar_media($file) {
    $url='https://adrenalinerace.eu/wp-content/uploads/'.$file;
    $sources=json_decode(file_get_contents(get_template_directory().'/assets/media/sources.json'),true);
    if(is_array($sources)) foreach($sources as $key=>$source) if($source===$url && file_exists(get_template_directory().'/assets/media/'.$key.'.webp')) return ar_asset($key);
    return $url;
}
function ar_integrate($tag,$args='',$fallback='Tato služba zatím není na testovacím webu aktivní.') {
    if (shortcode_exists($tag)) echo do_shortcode('['.$tag.($args?' '.$args:'').']');
    elseif ($fallback) echo '<p class="ar-notice">'.esc_html($fallback).'</p>';
}
function ar_paja() {
    if (shortcode_exists('fresh_advisor_button')) ar_integrate('fresh_advisor_button');
    else { echo '<div class="ar-paja-preview"><div class="ar-paja-avatar">'; if(file_exists(get_template_directory().'/assets/media/paja.webp')) echo '<img src="'.esc_url(ar_asset('paja')).'" alt="">'; else ar_icon('chat'); echo '</div><div><strong>Můžu poradit?</strong><small>Pája · ukázka na DEV</small></div>'; ar_link('kontakty','Kontakt','ar-button'); echo '</div>'; }
}
function ar_post_image($id,$size='medium_large') {
    if (has_post_thumbnail($id)) echo get_the_post_thumbnail($id,$size,['loading'=>'lazy','class'=>'ar-card-image']);
    else {
        $url=get_post_meta($id,'_ar_builder_image_url',true);
        $sources=json_decode(file_get_contents(get_template_directory().'/assets/media/sources.json'),true);
        foreach(['article-1','article-2','article-3'] as $candidate) if(($sources[$candidate]??'')===$url) $url=ar_asset($candidate);
        if ($url) echo '<img class="ar-card-image" src="'.esc_url($url).'" alt="" loading="lazy" decoding="async">';
    }
}
function ar_card($id) {
    echo '<article class="ar-card"><a class="ar-card-link" href="'.esc_url(get_permalink($id)).'">';
    ar_post_image($id);
    echo '<div class="ar-card-body"><h3>'.esc_html(get_the_title($id)).'</h3><p>'.esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt($id)),22)).'</p><span class="ar-more">Přečíst článek →</span></div></a></article>';
}
function ar_articles($count=3) {
    $posts=get_posts(['numberposts'=>$count,'post_status'=>'publish','post_type'=>'post','ignore_sticky_posts'=>true]);
    if (!$posts) { echo '<p>Články zatím nejsou k dispozici.</p>'; return; }
    echo '<div class="ar-grid ar-three">';
    foreach ($posts as $p) ar_card($p->ID);
    echo '</div>';
}
function ar_hero($heading,$text,$image='') {
    echo '<section class="ar-hero"><div class="ar-hero-copy"><h1>'.esc_html($heading).'</h1><p>'.esc_html($text).'</p>'; if(shortcode_exists('fresh_advisor_button')) { echo '<div class="ar-hero-advisor ar-centered">'; ar_paja(); echo '</div>'; } echo '</div>';
    if($image) echo '<img src="'.esc_url(ar_media($image)).'" alt="" width="900" height="540" fetchpriority="high">';
    echo '</section>';
}
function ar_feature($title,$description,$slug,$image,$link) {
    echo '<article class="ar-card">';
    if($image) echo '<img class="ar-card-image" src="'.esc_url(ar_media($image)).'" alt="" loading="lazy" decoding="async">';
    echo '<div class="ar-card-body"><h3>'.esc_html($title).'</h3><p>'.esc_html($description).'</p>';
    ar_link($slug,$link,'ar-text-link'); echo '</div></article>';
}
add_action('after_setup_theme', function() {
    add_theme_support('woocommerce', ['product_grid'=>['default_rows'=>3,'default_columns'=>4,'min_columns'=>2,'max_columns'=>5]]);
}, 11);
add_action('wp', function() {
    if (!class_exists('WooCommerce')) return;
    remove_action('woocommerce_before_main_content','woocommerce_output_content_wrapper',10);
    remove_action('woocommerce_after_main_content','woocommerce_output_content_wrapper_end',10);
    add_action('woocommerce_before_main_content',function(){ echo '<div class="ar-woo-content">'; },10);
    add_action('woocommerce_after_main_content',function(){ echo '</div>'; },10);
    remove_action('woocommerce_sidebar','woocommerce_get_sidebar',10);
});
add_action('woocommerce_before_shop_loop', function() {
    if (!is_shop() || is_search() || is_paged() || !empty($_GET['orderby'])) return;
    echo '<section class="ar-section"><div class="ar-section-head"><h2>Nakupuj podle aktivity</h2>';
    ar_paja(); echo '</div>';
    ar_integrate('product_categories','number="8" columns="4" parent="0" hide_empty="1"','');
    echo '</section>';
}, 8);

function ar_asset($name) {
    $name=sanitize_key($name);
    return get_template_directory_uri().'/assets/media/'.$name.'.webp';
}
function ar_icon($name) {
    // Small native navigation icons; decorative paths are not user data.
    $paths=[
      'search'=>'<circle cx="11" cy="11" r="7"/><path d="m16 16 4 4"/>',
      'user'=>'<circle cx="12" cy="8" r="3"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/>',
      'cart'=>'<path d="M3 4h2l2 12h12l2-8H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>',
      'book'=>'<path d="M3 5h7a2 2 0 0 1 2 2v13a3 3 0 0 0-3-3H3zM21 5h-7a2 2 0 0 0-2 2v13a3 3 0 0 1 3-3h6z"/>',
      'calendar'=>'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4M17 3v4M3 10h18"/>',
      'bag'=>'<path d="M6 8h12l2 13H4zM9 10V6a3 3 0 0 1 6 0v4"/>',
      'chat'=>'<path d="M21 11a8 8 0 0 1-8 8H5l1-4a8 8 0 1 1 15-4z"/><path d="M8 11h8"/>',
      'arrow'=>'<path d="M4 12h15m-6-6 6 6-6 6"/>',
    ];
    if(isset($paths[$name])) echo '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$paths[$name].'</svg>';
}
function ar_quick($slug,$icon,$heading,$detail) {
    $url=ar_url($slug); if(!$url) return;
    echo '<a class="ar-quick" href="'.esc_url($url).'"><span class="ar-quick-icon">'; ar_icon($icon); echo '</span><span><strong>'.esc_html($heading).'</strong><small>'.esc_html($detail).'</small></span><span class="ar-quick-arrow">'; ar_icon('arrow'); echo '</span></a>';
}
function ar_gear_items() {
    return [
      ['hike','Turistika a pochody','turistika-a-pochody','Batohy, hole a výbava na trasu.'],
      ['bike','Jízdní kola BICI','jizdni-kola','Gravel, silniční a horská kola.'],
      ['run','Běh a kondice','beh-a-kondice','Vybavení pro pohyb a trénink.'],
      ['fitness','Fitness','fitness','Posilování a domácí trénink.'],
      ['camp','Kemping','kemping','Všechno pro noc venku.'],
      ['water','Léto a voda','leto-a-voda','Výbava k vodě a na dovolenou.'],
      ['nutrition','Sportovní výživa','sportovni-vyziva','Doplňky pro aktivní život.'],
      ['outdoor','Adrenalin a outdoor','adrenalin-a-outdoor','Brusle, koloběžky a chrániče.'],
      ['combat','Bojové sporty','bojove-sporty','Rukavice, lapy a pytle.'],
    ];
}
function ar_gear_url($slug) {
    $p=get_page_by_path('obchod/'.$slug,OBJECT,'page');
    if($p && $p->post_status==='publish') return get_permalink($p);
    if(taxonomy_exists('product_cat')) {
        $t=get_term_by('slug',$slug,'product_cat');
        if($t) { $u=get_term_link($t); if(!is_wp_error($u)) return $u; }
    }
    return ar_url('adrenaline-shop') ?: ar_url('obchod');
}
function ar_gear_grid() {
    echo '<div class="ar-gear-grid">';
    foreach(ar_gear_items() as $item) {
        $url=ar_gear_url($item[2]); if(!$url) continue;
        echo '<a class="ar-gear-card" href="'.esc_url($url).'"><img src="'.esc_url(ar_asset($item[0])).'" alt="" loading="lazy" decoding="async"><span class="ar-gear-text"><strong>'.esc_html($item[1]).'</strong><small>'.esc_html($item[3]).'</small><span class="ar-gear-arrow">'; ar_icon('arrow'); echo '</span></span></a>';
    }
    echo '</div>';
}
function ar_app_tile($slug,$image,$title,$text) {
    $url=ar_url($slug); if(!$url) return;
    echo '<a class="ar-app-tile" href="'.esc_url($url).'"><img src="'.esc_url(ar_asset($image)).'" alt="" loading="lazy"><span><strong>'.esc_html($title).'</strong><small>'.esc_html($text).'</small></span>'; ar_icon('arrow'); echo '</a>';
}
