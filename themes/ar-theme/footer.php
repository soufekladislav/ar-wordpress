<?php defined('ABSPATH') || exit; ?></main>
<footer class="ar-footer"><div class="fresh-wrap ar-footer-grid">
<div><a class="ar-footer-brand" href="<?php echo esc_url(home_url('/')); ?>">Adrenaline Race</a><p>Pojď s námi. Sport, výlety, zážitky a lidé, se kterými je zažiješ.</p></div>
<nav aria-label="Další informace"><?php wp_nav_menu(['theme_location'=>'footer','container'=>false,'menu_class'=>'ar-footer-menu','fallback_cb'=>false]); ?></nav>
<div><h2>Sleduj nás</h2><a href="https://www.facebook.com/AR.adrenalinerace">Facebook</a> · <a href="https://www.instagram.com/adrenalinerace/">Instagram</a> · <a href="https://www.strava.com/clubs/2428596">Strava</a></div>
</div><div class="fresh-wrap ar-footer-bottom">© <?php echo esc_html(wp_date('Y')); ?> Adrenaline Race · Fresh Crackers</div></footer>
<?php wp_footer(); ?></body></html>
