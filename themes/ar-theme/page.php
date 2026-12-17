<?php defined('ABSPATH') || exit; get_header();
while(have_posts()): the_post();
$view=get_post_meta(get_the_ID(),'_ar_builder_view',true);
switch ($view):
case 'live':
    ar_hero('Adrenaline Live','Magazín, videa a inspirace pro každý další krok.','2026/06/pochod3-1-1.jpg'); ?>
    <div class="ar-inline"><div><h2>Adrenaline Live TV</h2><p>Videa ze sportu, cest a aktivního života.</p></div><?php ar_link('live-tv','Sledovat TV'); ?></div>
    <?php $cats=get_categories(['hide_empty'=>true,'number'=>12]); if($cats): ?><nav class="ar-chips" aria-label="Rubriky"><?php foreach($cats as $cat) echo '<a href="'.esc_url(get_category_link($cat)).'">'.esc_html($cat->name).'</a>'; ?></nav><?php endif; ?>
    <section class="ar-section"><h2>Nejnovější články</h2><?php ar_articles(12); ?></section>
    <div class="ar-inline"><h2>Inspirace je začátek. Vyraz ven.</h2><?php ar_link('udalosti','Najdi akci'); ?></div>
    <?php break;
case 'events':
    ar_hero('Najdi akci, na kterou budeš vzpomínat','Běh, výlet, pochod nebo společný trénink. Najdi svůj termín, poznej nové lidi a vyraz ven.','2026/12/pochod6-1.jpg');
    echo '<div class="ar-section-head"><h2>Nejbližší události</h2>'; ar_link('pridat-udalost','+ Přidat událost'); echo '</div>';
    ar_integrate('fresh_event_browser','limit="100"'); break;
case 'community':
    ar_hero('Komunita, která jde ven','Sdílej své zážitky, najdi parťáky a vyrazte společně.','2026/10/sport-2262083_960_720.jpg');
    ar_integrate('ar_live','', 'Komunitní zeď se zobrazí po aktivaci stávajícího komunitního pluginu.'); ?>
    <div class="ar-inline"><div><h2>Přidej se k lidem v pohybu</h2><p>Účet a soukromí zůstávají pod správou komunitního pluginu.</p></div><?php ar_link('muj-ucet','Můj účet'); ?></div>
    <section class="ar-section"><h2>Inspirace z magazínu</h2><?php ar_articles(6); ?></section>
    <?php break;
case 'tv':
    ar_hero('Adrenaline Live TV','Sport, příroda a zážitky na obrazovce. Inspiruj se a pak vyraz ven.','2026/10/sport-2262083_960_720.jpg');
    ar_integrate('adrenaline_life_tv'); ar_link('ze-sveta-sportu','Zpět do Live','ar-text-link'); break;
case 'premium':
    ar_hero('Adrenaline Live Premium','Užitečné nástroje pro plánování aktivního života. Méně hledání, víc času na to, co tě baví.','2026/06/pochod3-1-1.jpg');
    ?><section class="ar-section"><h2>Co ti Premium přináší</h2><div class="ar-grid ar-three"><?php
    ar_feature('Jídelníček','Snadnější plánování stravování.','jidelnicek','','Otevřít jídelníček');
    ar_feature('Hory a sníh','Informace pro plánování zimních aktivit.','hory','','Sněhové zpravodajství');
    ar_feature('Adrenaline ZOO','Nápady, kam vyrazit za zážitky.','zoo','','Prozkoumat ZOO');
    ar_feature('Energetická kalkulačka','Nástroj pro orientaci v energetickém výdeji.','energeticka-kalkulacka','','Otevřít kalkulačku');
    ?></div></section><section class="ar-section"><h2>Členství a přístup</h2><?php
    ar_integrate('ar_live_premium','','Přihlášení a nabídka členství se zobrazí po aktivaci existujícího Premium pluginu.'); ar_link('muj-ucet','Můj účet','ar-button ar-outline'); ?></section><?php break;
case 'submit-event': echo '<h1>'.esc_html(get_the_title()).'</h1>'; ar_integrate('fresh_event_submit'); break;
case 'food': case 'snow': case 'zoo': case 'energy':
    echo '<h1>'.esc_html(get_the_title()).'</h1>';
    ar_integrate(['food'=>'ar_jidelnicek','snow'=>'ar_hory','zoo'=>'ar_zoo','energy'=>'ar_kalkulacka'][$view]); ar_link('premium','Zpět na Premium','ar-text-link'); break;
case 'shop':
    ar_hero('Adrenaline Shop','Výbava podle toho, co chceš dělat – turistika, kemping, sport a dobrodružství.','2026/09/woman-1836601_1280-jpg-1-1.webp');
    if (class_exists('WooCommerce')) { echo '<section class="ar-section"><h2>Nakupuj podle aktivity</h2>'; ar_gear_grid(); echo '</section><section class="ar-section"><h2>Doporučená výbava</h2>'; ar_integrate('products','limit="8" columns="4"'); echo '</section>'; }
    else echo '<p class="ar-notice">Obchod se zobrazí po aktivaci WooCommerce.</p>';
    break;
default:
    ?><article <?php post_class('ar-prose'); ?>><h1><?php the_title(); ?></h1><?php if(has_post_thumbnail()) the_post_thumbnail('large'); the_content(); wp_link_pages(); ?></article><?php
endswitch;
endwhile; get_footer();
