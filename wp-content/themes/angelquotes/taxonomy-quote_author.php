<?php get_header();
$term = get_queried_object();
?>
<section>
    <h1><?php single_term_title(); ?></h1>
    <?php if (!empty($term->description)) : ?>
        <p><?php echo esc_html($term->description); ?></p>
    <?php endif; ?>

    <div class="a-z-index">
        <?php foreach (angelquotes_a_to_z_authors() as $letter) : ?>
            <a href="<?php echo esc_url(add_query_arg('letter', $letter, get_post_type_archive_link('quote'))); ?>"><?php echo esc_html($letter); ?></a>
        <?php endforeach; ?>
    </div>

    <div class="masonry">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <?php get_template_part('template-parts/quote-card'); ?>
        <?php endwhile; endif; ?>
    </div>
</section>
<?php get_footer(); ?>
