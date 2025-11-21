<?php

/**
 * Holy Canvas functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Holy Canvas
 * @since Holy Canvas 1.0
 */
add_action('wp_enqueue_scripts', 'holy_canvas_styles');

function holy_canvas_styles() {
    wp_enqueue_style('holy-canvas-style', get_template_directory_uri() . '/style.css', array(), wp_get_theme()->get('Version'));
}

/**
 * Add fallback logo when no custom logo is set.
 *
 * @param string $html The custom logo HTML output.
 * @param int    $blog_id ID of the blog to get the custom logo for.
 * @return string Custom logo HTML with fallback if needed.
 */
function holy_canvas_fallback_logo($html, $blog_id = 0) {
    // If a custom logo is already set, return it
    if (!empty($html)) {
        return $html;
    }

    // Get the fallback logo path
    $fallback_logo_url = get_template_directory_uri() . '/assets/img/holy-canvas-logo.png';
    $fallback_logo_path = get_template_directory() . '/assets/img/holy-canvas-logo.png';

    // Check if the fallback logo file exists
    if (!file_exists($fallback_logo_path)) {
        return $html; // Return empty if fallback doesn't exist
    }

    // Get site title for alt text
    $site_title = get_bloginfo('name', 'display');
    $alt_text = !empty($site_title) ? esc_attr($site_title) : esc_attr__('Site Logo', 'holy-canvas');

    // Build the fallback logo HTML
    $fallback_html = sprintf(
            '<a href="%1$s" class="custom-logo-link" rel="home"><img class="custom-logo" src="%2$s" alt="%3$s" /></a>',
            esc_url(home_url('/')),
            esc_url($fallback_logo_url),
            $alt_text
    );

    return $fallback_html;
}

add_filter('get_custom_logo', 'holy_canvas_fallback_logo', 10, 2);
