<?php get_header(); ?>
<section>
    <h1><?php single_term_title(); ?></h1>
    <div class="masonry">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <?php get_template_part('template-parts/quote-card'); ?>
        <?php endwhile; endif; ?>
    </div>
</section>
<?php get_footer(); ?>
