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
    wp_enqueue_style('ar-theme', get_stylesheet_uri(), ['fresh-design'], '0.1.0-beta.1');
    wp_enqueue_script('fresh-menu', get_template_directory_uri() . '/assets/menu.js', [], '0.1.0-beta.1', true);
});

function ar_url($slug) {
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
function ar_media($file) { return 'https://adrenalinerace.eu/wp-content/uploads/'.$file; }
function ar_integrate($tag,$args='',$fallback='Tato služba zatím není na testovacím webu aktivní.') {
    if (shortcode_exists($tag)) echo do_shortcode('['.$tag.($args?' '.$args:'').']');
    elseif ($fallback) echo '<p class="ar-notice">'.esc_html($fallback).'</p>';
}
function ar_paja() {
    if (shortcode_exists('fresh_advisor_button')) ar_integrate('fresh_advisor_button');
    else { echo '<div><small>Pája zatím není aktivní na DEV.</small><br>'; ar_link('kontakty','Kontaktovat nás','ar-button ar-outline'); echo '</div>'; }
}
function ar_post_image($id,$size='medium_large') {
    if (has_post_thumbnail($id)) echo get_the_post_thumbnail($id,$size,['loading'=>'lazy','class'=>'ar-card-image']);
    else {
        $url=get_post_meta($id,'_ar_builder_image_url',true);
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
    echo '<section class="ar-hero"><div class="ar-hero-copy"><h1>'.esc_html($heading).'</h1><p>'.esc_html($text).'</p></div>';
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
