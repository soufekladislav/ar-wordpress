<?php defined('ABSPATH') || exit; get_header(); ?>
<section class="ar-hero ar-home-hero">
<div class="ar-hero-copy"><h1>Pojď s námi<span>.</span></h1>
<p>Adrenaline Race je komunita pro všechny, kteří chtějí žít aktivně. Najdeš tu inspiraci, lidi a akce, se kterými vyrazíš ven. A když potřebuješ výbavu nebo radu, jsme tu pro tebe.</p>
<div class="ar-actions"><?php ar_link('ze-sveta-sportu','Objevuj Adrenaline Live'); ar_link('udalosti','Najdi akci','ar-button ar-outline'); ?></div></div>
<img src="<?php echo esc_url(ar_media('2026/05/pochod3.jpg')); ?>" alt="Turistika a společný pohyb venku" width="900" height="540" fetchpriority="high">
</section>
<section class="ar-section"><div class="ar-section-head"><h2>Co dnes podnikneš?</h2></div>
<div class="ar-grid ar-three">
<?php ar_feature('Inspiruj se','Články, videa a nápady na aktivní život.','ze-sveta-sportu','2026/06/pochod3-1-1.jpg','Prozkoumat Live');
ar_feature('Vyraz ven','Najdi společný výlet, závod nebo trénink.','udalosti','2026/12/pochod6-1.jpg','Najít událost');
ar_feature('Najdi parťáky','Sdílej své zážitky a potkej lidi se stejnými zájmy.','app','2026/10/sport-2262083_960_720.jpg','Komunita'); ?>
</div></section>
<section class="ar-paja"><div><h2>Kam vyrazit? Co si vzít s sebou?</h2><p>Pája ti pomůže najít inspiraci, správné vybavení nebo odpověď na otázku.</p></div><?php ar_paja(); ?></section>
<section class="ar-section"><div class="ar-section-head"><h2>Adrenaline Live</h2><?php ar_link('ze-sveta-sportu','Všechny články','ar-text-link'); ?></div><?php ar_articles(3); ?>
<div class="ar-inline"><div><h3>Adrenaline Live TV</h3><p>Sport a dobrodružství i na obrazovce. Inspiruj se a pak vyraz ven.</p></div><?php ar_link('live-tv','Přejít na Live TV','ar-button ar-outline'); ?></div>
</section>
<section class="ar-section"><div class="ar-section-head"><h2>Výbava pro tvoje dobrodružství</h2><?php ar_link('obchod','Do obchodu','ar-text-link'); ?></div>
<?php if (class_exists('WooCommerce')) ar_integrate('products','limit="4" columns="4" orderby="date" order="DESC"',''); else ar_link('obchod','Prozkoumat nabídku'); ?>
</section>
<section class="ar-premium-banner"><div><h2>Více možností s Premium</h2><p>Praktické nástroje pro plánování pohybu, jídla, výletů a zimních aktivit. Vše na jednom místě.</p></div><?php ar_link('premium','Objev Premium','ar-button'); ?></section>
<?php get_footer(); ?>
