<article id="post-<?php the_ID(); ?>" <?php post_class('quote-card'); ?>>
    <blockquote>
        <p><?php echo esc_html(get_the_excerpt()); ?></p>
    </blockquote>
    <cite>— <?php echo esc_html(angelquotes_author_name(get_the_ID())); ?></cite>

    <?php $topics = get_the_terms(get_the_ID(), 'quote_topic'); ?>
    <?php if ($topics && !is_wp_error($topics)) : ?>
        <div class="tags">
            <?php foreach ($topics as $topic) : ?>
                <a href="<?php echo esc_url(get_term_link($topic)); ?>">#<?php echo esc_html($topic->name); ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="actions">
        <button class="action-btn" type="button" data-action="save" aria-label="Save quote">♥</button>
        <button class="action-btn" type="button" data-action="copy" data-quote="<?php echo esc_attr(wp_strip_all_tags(get_the_excerpt())); ?>" aria-label="Copy quote">📋</button>
        <button class="action-btn" type="button" data-action="share" data-url="<?php the_permalink(); ?>" aria-label="Share quote">↗</button>
    </div>
</article>
