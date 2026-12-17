<?php defined('ABSPATH') || exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="ar-skip" href="#main">Přejít k obsahu</a>
<?php if (shortcode_exists('ar_live_topbar')) { echo do_shortcode('[ar_live_topbar]'); } ?>
<header class="fresh-header ar-header"><div class="fresh-wrap fresh-bar">
<a class="ar-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Adrenaline Race – úvod"><img src="<?php echo esc_url(ar_asset('logo')); ?>" alt="Adrenaline Race" width="70" height="42"></a>
<?php ar_link('app','Adrenaline Live','ar-nav-live'); ?>
<button type="button" class="fresh-menu-toggle" data-fresh-menu aria-controls="fresh-navigation" aria-expanded="false">Menu</button>
<nav class="fresh-navigation" id="fresh-navigation" aria-label="Hlavní navigace">
<ul class="fresh-menu">
<li class="ar-nav-group"><?php ar_link('ze-sveta-sportu','Magazín a TV','ar-nav-link'); ?><ul class="sub-menu"><li><?php ar_link('ze-sveta-sportu','Magazín','ar-nav-link'); ?></li><li><?php ar_link('live-tv','Adrenaline Live TV','ar-nav-link'); ?></li></ul></li>
<li><?php ar_link('udalosti','Události','ar-nav-link'); ?></li><li><?php ar_link('adrenaline-shop','Obchod','ar-nav-link'); ?></li><li><?php ar_link('premium','Premium','ar-nav-link'); ?></li>
<li class="ar-nav-group"><?php ar_link('kontakty','O nás','ar-nav-link'); ?><ul class="sub-menu"><li><?php ar_link('pro-partnery','Partnerský program','ar-nav-link'); ?></li><li><?php ar_link('kontakty','Kontakty','ar-nav-link'); ?></li></ul></li>
</ul></nav>
<form class="ar-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"><label class="screen-reader-text" for="ar-header-search">Hledat</label><input id="ar-header-search" type="search" name="s" placeholder="Hledat…" value="<?php echo esc_attr(get_search_query(false)); ?>"><button aria-label="Hledat" type="submit"><?php ar_icon('search'); ?></button></form>
<div class="ar-header-actions"><a class="ar-account" href="<?php echo esc_url(ar_url('muj-ucet') ?: wp_login_url()); ?>" aria-label="Můj účet"><?php ar_icon('user'); ?></a><?php if(ar_url('kosik')): ?><a class="ar-account" href="<?php echo esc_url(ar_url('kosik')); ?>" aria-label="Košík"><?php ar_icon('cart'); ?></a><?php endif; ?></div>
</div></header>
<main id="main" class="fresh-wrap fresh-main">
