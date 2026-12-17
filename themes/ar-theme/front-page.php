<?php defined('ABSPATH') || exit; get_header(); ?>
<section class="ar-hero ar-home-hero">
<img class="ar-hero-backdrop" src="<?php echo esc_url(ar_asset('hero')); ?>" alt="" width="1280" height="720" fetchpriority="high">
<div class="ar-home-hero-inner fresh-wrap">
<div class="ar-hero-copy"><p class="ar-brandline">ADRENALINE RACE</p><h1>Pojď s námi <span>ven.</span></h1>
<p>Adrenaline Race je komunita lidí, kteří chtějí žít aktivně. Objev inspiraci, najdi parťáky a vyraz za zážitky. S výbavou i radou ti pomůžeme.</p>
<div class="ar-actions"><?php ar_link('app','Objev Adrenaline Live','ar-button'); ar_link('udalosti','Najdi akci','ar-button ar-glass'); ?></div>
<div class="ar-hero-advisor"><?php ar_paja(); ?></div>
</div>
<div class="ar-quick-grid">
<?php ar_quick('ze-sveta-sportu','book','Inspirace a videa','Co dnes podniknout'); ar_quick('udalosti','calendar','Akce a události','Vyrazme společně'); ar_quick('adrenaline-shop','bag','Sportovní výbava','Vyber podle aktivity'); ?>
</div></div></section>

<section class="ar-section ar-live-feature"><div class="ar-section-head"><div><p class="ar-eyebrow"><span class="ar-live-dot"></span> Adrenaline Live</p><h2>Inspirace, která tě dostane ven.</h2><p>Čti, sleduj, sdílej zkušenosti. Objev, co podniknout příště.</p></div><?php ar_link('ze-sveta-sportu','Otevřít magazín →','ar-text-link'); ?></div>
<?php ar_articles(3); ?>
<div class="ar-live-actions"><div class="ar-tv-tile"><img src="<?php echo esc_url(ar_asset('live')); ?>" alt="" loading="lazy"><div><span class="ar-live-dot"></span> <b>Adrenaline Live TV</b><h3>Zažij sport z první ruky.</h3><?php ar_link('live-tv','Přejít na Live TV','ar-button ar-glass'); ?></div></div>
<div class="ar-community-tile"><img src="<?php echo esc_url(ar_asset('community')); ?>" alt="" loading="lazy"><div><h3>Nejsi na to sám.</h3><p>Najdi lidi, kteří to mají stejně jako ty.</p><?php ar_link('app','Vstoupit do komunity','ar-button'); ?></div></div></div>
</section>
<section class="ar-event-home"><div class="ar-event-photo"><img src="<?php echo esc_url(ar_asset('event')); ?>" alt="Společná sportovní výprava" loading="lazy"></div><div class="ar-event-copy"><h2>Skutečné zážitky. Skuteční lidé.</h2><p>Vyber si výlet, pochod nebo společný trénink. Nebo pozvi ostatní na vlastní akci.</p><div class="ar-actions"><?php ar_link('udalosti','Najít událost'); ar_link('pridat-udalost','+ Přidat vlastní akci','ar-button ar-outline'); ?></div></div></section>

<section class="ar-section ar-gear-section"><div class="ar-section-head"><div><h2>Výbava pro tvoje dobrodružství</h2><p>Nakupuj podle toho, co tě baví. Ne podle nekonečného katalogu.</p></div><?php ar_link('adrenaline-shop','Celý obchod →','ar-text-link'); ?></div>
<?php ar_gear_grid(); ?>
</section>
<section class="ar-premium-home"><div class="ar-premium-intro"><div><p class="ar-eyebrow">Adrenaline Live <span>Premium</span></p><h2>Plánuj méně. Zažívej víc.</h2><p>Praktické aplikace a informace pro aktivní život, na jednom místě.</p></div><?php ar_link('premium','Objev Premium','ar-button'); ?></div>
<div class="ar-premium-apps">
<?php ar_app_tile('jidelnicek','fitness','Buď FIT','Plánování jídel a pohybu'); ar_app_tile('hory','hero','Adrenaline Hory','Skiareály, sníh a webkamery'); ar_app_tile('zoo','zoo','Adrenaline ZOO','Inspirace na rodinný výlet'); ?>
</div></section>
<section class="ar-join-home"><div><h2>První krok je na tobě.</h2><p>Přidej se do Adrenaline Live. Inspiruj se, zapoj se a pojď s námi ven.</p></div><?php ar_link('app','Přidat se do komunity','ar-button'); ?></section>

<?php get_footer(); ?>
