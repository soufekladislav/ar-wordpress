<?php defined('ABSPATH') || exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="ar-skip" href="#main">Přejít k obsahu</a>
<header class="fresh-header"><div class="fresh-wrap fresh-bar">
<?php if (has_custom_logo()) { the_custom_logo(); } else { ?>
<a class="ar-brand" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(ar_media('2026/06/logo-AR-new2.png')); ?>" alt="Adrenaline Race" width="160" height="54"></a><?php } ?>
<button type="button" class="fresh-menu-toggle" data-fresh-menu aria-controls="fresh-navigation" aria-expanded="false">Menu</button>
<nav class="fresh-navigation" id="fresh-navigation" aria-label="Hlavní navigace">
<?php wp_nav_menu(['theme_location'=>'primary','container'=>false,'menu_class'=>'fresh-menu','fallback_cb'=>false]); ?>
</nav>
<div class="ar-header-actions"><?php ar_link('muj-ucet','Můj účet','ar-account'); ar_link('kosik','Košík','ar-account'); ?></div>
</div></header>
<main id="main" class="fresh-wrap fresh-main">
