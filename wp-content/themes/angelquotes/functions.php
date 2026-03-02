<?php

if (!defined('ABSPATH')) {
    exit;
}

function angelquotes_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => __('Primary Menu', 'angelquotes'),
    ]);
}
add_action('after_setup_theme', 'angelquotes_setup');

function angelquotes_enqueue_assets(): void
{
    wp_enqueue_style('angelquotes-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;700&display=swap', [], null);
    wp_enqueue_style('angelquotes-style', get_stylesheet_uri(), ['angelquotes-google-fonts'], wp_get_theme()->get('Version'));
    wp_enqueue_script('angelquotes-theme', get_template_directory_uri() . '/assets/js/theme.js', [], wp_get_theme()->get('Version'), true);
}
add_action('wp_enqueue_scripts', 'angelquotes_enqueue_assets');

function angelquotes_register_content_types(): void
{
    register_post_type('quote', [
        'labels' => [
            'name' => __('Quotes', 'angelquotes'),
            'singular_name' => __('Quote', 'angelquotes'),
        ],
        'public' => true,
        'has_archive' => true,
        'rewrite' => ['slug' => 'quotes'],
        'menu_icon' => 'dashicons-format-quote',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'show_in_rest' => true,
    ]);

    register_taxonomy('quote_author', 'quote', [
        'labels' => [
            'name' => __('Authors', 'angelquotes'),
            'singular_name' => __('Author', 'angelquotes'),
        ],
        'public' => true,
        'hierarchical' => false,
        'rewrite' => ['slug' => 'author'],
        'show_in_rest' => true,
    ]);

    register_taxonomy('quote_topic', 'quote', [
        'labels' => [
            'name' => __('Topics', 'angelquotes'),
            'singular_name' => __('Topic', 'angelquotes'),
        ],
        'public' => true,
        'hierarchical' => true,
        'rewrite' => ['slug' => 'topic'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'angelquotes_register_content_types');

function angelquotes_quote_of_the_day(): ?WP_Post
{
    $quotes = get_posts([
        'post_type' => 'quote',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC',
    ]);

    if (!$quotes) {
        return null;
    }

    $day = (int) gmdate('z');
    return $quotes[$day % count($quotes)];
}

function angelquotes_author_name(int $post_id): string
{
    $authors = get_the_terms($post_id, 'quote_author');
    if (!$authors || is_wp_error($authors)) {
        return __('Unknown Author', 'angelquotes');
    }

    return $authors[0]->name;
}

function angelquotes_a_to_z_authors(): array
{
    $terms = get_terms([
        'taxonomy' => 'quote_author',
        'hide_empty' => true,
    ]);

    if (is_wp_error($terms)) {
        return [];
    }

    $letters = [];
    foreach ($terms as $term) {
        $letter = strtoupper(substr($term->name, 0, 1));
        if (ctype_alpha($letter)) {
            $letters[$letter] = true;
        }
    }

    ksort($letters);
    return array_keys($letters);
}
