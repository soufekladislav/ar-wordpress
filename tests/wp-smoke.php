<?php
// Run only on an isolated fresh WordPress via wp eval-file. Never use on a real site.
defined('ABSPATH') || exit;
function ar_smoke_assert($ok,$message) {
    if (!$ok) throw new RuntimeException($message);
}
ar_smoke_assert(ar_builder_is_dev(),'Installation environment not DEV');
ar_smoke_assert(class_exists('WooCommerce'),'WooCommerce missing');
$old_theme=get_stylesheet();
$old_front=get_option('page_on_front');
ar_smoke_assert($old_theme!=='ar-theme','Activation unexpectedly switched theme');
ar_smoke_assert(!get_option('ar_builder_installed'),'Activation unexpectedly ran installer');
$existing=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>'kontakty','post_title'=>'Existing contact','post_content'=>'Keep this text'],true);
ar_smoke_assert(!is_wp_error($existing),'Cannot create fixture');
$r=ar_builder_install(true);
ar_smoke_assert(!is_wp_error($r),is_wp_error($r)?$r->get_error_message():'Install failed');
ar_smoke_assert(get_stylesheet()==='ar-theme','Theme not active');
ar_smoke_assert(get_option('show_on_front')==='page','Front page not set');
ar_smoke_assert((int)get_option('page_on_front')===(int)get_page_by_path('homepage')->ID,'Home page mapping failed');
ar_smoke_assert(get_post($existing)->post_content==='Keep this text','Existing page changed');
$data=ar_builder_data();
$ids=[];
foreach($data['articles'] as $article) {
    $p=get_page_by_path($article['slug'],OBJECT,'post');
    ar_smoke_assert($p && $p->post_status==='publish','Article missing: '.$article['slug']);
    $ids[]=(int)$p->ID;
}
$product_ids=[];
foreach($data['products'] as $item) {
    $id=wc_get_product_id_by_sku($item['sku']);
    ar_smoke_assert($id>0,'Missing SKU: '.$item['sku']);
    $p=wc_get_product($id);
    ar_smoke_assert((float)$p->get_price()===(float)$item['price'],'Price mismatch');
    $product_ids[]=(int)$id;
}
foreach(['shop','cart','checkout','myaccount'] as $key) ar_smoke_assert(wc_get_page_id($key)>0,'Woo page missing: '.$key);
$count_pages=(int)wp_count_posts('page')->publish;
$count_posts=(int)wp_count_posts('post')->publish;
$count_products=(int)wp_count_posts('product')->publish;
$r=ar_builder_install(true);
ar_smoke_assert(!is_wp_error($r),is_wp_error($r)?$r->get_error_message():'Repeat failed');
ar_smoke_assert((int)wp_count_posts('page')->publish===$count_pages,'Duplicate pages');
ar_smoke_assert((int)wp_count_posts('post')->publish===$count_posts,'Duplicate posts');
ar_smoke_assert((int)wp_count_posts('product')->publish===$count_products,'Duplicate products');
// Simulate the installed preceding version and verify the update preserves its files in a backup.
$style=get_theme_root().'/ar-theme/style.css';
$css=file_get_contents($style);
file_put_contents($style,str_replace(AR_BUILDER_VERSION,'0.1.0-beta.1',$css));
file_put_contents(get_theme_root().'/ar-theme/ar-test-marker.txt','previous theme');
wp_clean_themes_cache(true);
$r=ar_builder_install(true);
ar_smoke_assert(!is_wp_error($r),is_wp_error($r)?$r->get_error_message():'Upgrade failed');
ar_smoke_assert(wp_get_theme('ar-theme')->get('Version')===AR_BUILDER_VERSION,'Theme upgrade version mismatch');
ar_smoke_assert(!file_exists(get_theme_root().'/ar-theme/ar-test-marker.txt'),'Old marker in new theme');
$backups=glob(WP_CONTENT_DIR.'/upgrade/ar-theme-backup-*/ar-test-marker.txt');
ar_smoke_assert(!empty($backups),'Theme backup missing');
ar_smoke_assert((int)wp_count_posts('product')->publish===$count_products,'Upgrade duplicated products');
$r=ar_builder_restore();
ar_smoke_assert(!is_wp_error($r),'Rollback failed');
ar_smoke_assert(get_stylesheet()===$old_theme,'Rollback theme mismatch');
ar_smoke_assert((int)get_option('page_on_front')===(int)$old_front,'Rollback front page mismatch');
$r=ar_builder_install(true);
ar_smoke_assert(!is_wp_error($r),'Reinstall failed');
echo "OK: activation inert, install, Woo data, existing page preserved, repeat, beta.1 upgrade and backup, rollback, reinstall\n";
