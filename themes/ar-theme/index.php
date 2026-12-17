<?php defined('ABSPATH') || exit; get_header(); ?>
<?php if (is_search()): ?><h1>Výsledky hledání: <?php echo esc_html(get_search_query()); ?></h1>
<?php elseif(is_archive()): the_archive_title('<h1>','</h1>'); the_archive_description(); ?>
<?php else: ?><h1>Adrenaline Live</h1><?php endif; ?>
<?php get_search_form(); if(have_posts()): ?><div class="ar-grid ar-three"><?php while(have_posts()): the_post(); ar_card(get_the_ID()); endwhile; ?></div><?php the_posts_pagination(); else: ?><p>Nic jsme nenašli. Zkus jiné hledání.</p><?php endif; get_footer(); ?>
