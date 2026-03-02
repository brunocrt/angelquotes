<?php get_header(); ?>
<header>
    <h1><?php post_type_archive_title(); ?></h1>
    <?php get_search_form(); ?>
</header>
<div class="masonry">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <?php get_template_part('template-parts/quote-card'); ?>
    <?php endwhile; endif; ?>
</div>
<?php the_posts_pagination(); ?>
<?php get_footer(); ?>
