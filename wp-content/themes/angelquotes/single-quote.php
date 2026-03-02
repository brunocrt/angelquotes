<?php get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<article class="qotd">
    <blockquote>
        <p class="quote-text"><?php the_excerpt(); ?></p>
        <cite class="quote-cite">— <?php echo esc_html(angelquotes_author_name(get_the_ID())); ?></cite>
    </blockquote>
</article>

<section>
    <h2><?php esc_html_e('Similar Quotes', 'angelquotes'); ?></h2>
    <div class="masonry">
        <?php
        $topics = wp_get_post_terms(get_the_ID(), 'quote_topic', ['fields' => 'ids']);
        $similar = new WP_Query([
            'post_type' => 'quote',
            'post__not_in' => [get_the_ID()],
            'posts_per_page' => 6,
            'tax_query' => [
                [
                    'taxonomy' => 'quote_topic',
                    'field' => 'term_id',
                    'terms' => $topics,
                ],
            ],
        ]);
        while ($similar->have_posts()) : $similar->the_post();
            get_template_part('template-parts/quote-card');
        endwhile;
        wp_reset_postdata();
        ?>
    </div>
</section>
<?php endwhile; endif; ?>
<?php get_footer(); ?>
