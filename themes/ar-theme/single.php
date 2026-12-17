<?php defined('ABSPATH') || exit; get_header(); while(have_posts()): the_post(); ?>
<article <?php post_class('ar-prose'); ?>><div class="ar-kicker"><?php the_category(' · '); ?></div><h1><?php the_title(); ?></h1><p class="ar-meta"><?php echo esc_html(get_the_date()); ?></p><?php ar_post_image(get_the_ID(),'large'); the_content(); wp_link_pages(); ?></article>
<div class="ar-inline"><div><h2>Chceš vyrazit ven?</h2><p>Najdi společnou akci nebo se poraď s Pájou.</p></div><div class="ar-actions"><?php ar_link('udalosti','Najdi akci'); ar_paja(); ?></div></div>
<?php if(comments_open() || get_comments_number()) comments_template(); endwhile; ?><section class="ar-section"><h2>Další inspirace</h2><?php ar_articles(3); ?></section><?php get_footer(); ?>
