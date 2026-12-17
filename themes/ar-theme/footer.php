<?php defined('ABSPATH') || exit; ?></main>
<footer class="ar-footer"><div class="fresh-wrap ar-footer-grid">
<div><a class="ar-footer-brand" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(ar_asset('logo')); ?>" width="110" alt="Adrenaline Race"></a><p>Pojď s námi. Sport, výlety, zážitky a lidé, se kterými je zažiješ.</p><a href="https://www.facebook.com/AR.adrenalinerace">Facebook</a> · <a href="https://www.instagram.com/adrenalinerace/">Instagram</a> · <a href="https://www.strava.com/clubs/2428596">Strava</a></div>
<nav aria-label="Objevuj"><h2>Objevuj</h2><ul class="ar-footer-menu"><li><?php ar_link('app','Adrenaline Live','ar-nav-link'); ?></li><li><?php ar_link('ze-sveta-sportu','Magazín','ar-nav-link'); ?></li><li><?php ar_link('live-tv','Live TV','ar-nav-link'); ?></li><li><?php ar_link('udalosti','Události','ar-nav-link'); ?></li><li><?php ar_link('adrenaline-shop','Obchod','ar-nav-link'); ?></li><li><?php ar_link('premium','Premium','ar-nav-link'); ?></li></ul></nav>
<nav aria-label="Další informace"><h2>Informace a spolupráce</h2><?php wp_nav_menu(['theme_location'=>'footer','container'=>false,'menu_class'=>'ar-footer-menu','fallback_cb'=>false]); ?></nav>
</div><div class="fresh-wrap ar-footer-bottom">© <?php echo esc_html(wp_date('Y')); ?> Adrenaline Race · Fresh Crackers</div></footer>
<?php wp_footer(); ?></body></html>
