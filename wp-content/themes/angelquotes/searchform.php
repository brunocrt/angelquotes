<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label>
        <span class="sr-only"><?php esc_html_e('Search for:', 'angelquotes'); ?></span>
        <input type="search" placeholder="<?php esc_attr_e('Search by quote, author, or topic…', 'angelquotes'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
    </label>
    <input type="hidden" name="post_type" value="quote" />
</form>
