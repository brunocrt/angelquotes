<?php
get_header();

$qotd = angelquotes_quote_of_the_day();
$topics = get_terms([
    'taxonomy' => 'quote_topic',
    'hide_empty' => true,
    'number' => 10,
]);

$popular_quotes = new WP_Query([
    'post_type' => 'quote',
    'posts_per_page' => 18,
]);
?>
<section class="hero-search">
    <h1><?php esc_html_e('Who or what are you looking for?', 'angelquotes'); ?></h1>
    <?php get_search_form(); ?>
</section>

<?php if ($qotd instanceof WP_Post) : setup_postdata($qotd); ?>
<section class="qotd">
    <h2><?php esc_html_e('Quote of the Day', 'angelquotes'); ?></h2>
    <blockquote>
        <p class="quote-text"><?php echo esc_html(get_the_excerpt($qotd)); ?></p>
        <cite class="quote-cite">— <?php echo esc_html(angelquotes_author_name($qotd->ID)); ?></cite>
    </blockquote>
</section>
<?php wp_reset_postdata(); endif; ?>

<?php if (!empty($topics) && !is_wp_error($topics)) : ?>
<div class="topic-pills">
    <?php foreach ($topics as $topic) : ?>
        <a href="<?php echo esc_url(get_term_link($topic)); ?>">#<?php echo esc_html($topic->name); ?></a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<section>
    <h2><?php esc_html_e('Popular Quotes', 'angelquotes'); ?></h2>
    <div class="masonry">
        <?php while ($popular_quotes->have_posts()) : $popular_quotes->the_post(); ?>
            <?php get_template_part('template-parts/quote-card'); ?>
        <?php endwhile; wp_reset_postdata(); ?>
    </div>
</section>
<?php get_footer();
