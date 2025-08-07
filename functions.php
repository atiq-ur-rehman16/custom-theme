<?php
// Disable all default block patterns
function myTheme_remove_block_patterns()
{
    remove_theme_support('core-block-patterns');
}
add_action('after_setup_theme', 'myTheme_remove_block_patterns');

// Enqueue theme stylesheet
function myTheme_enqueue_styles()
{
    wp_enqueue_style(
        'myCustom-style',                   // Handle name
        get_stylesheet_uri(),               // URL of style.css
        array(),                            // Dependencies (none)
        wp_get_theme()->get('Version')      // Version from style.css header
    );
}
add_action('wp_enqueue_scripts', 'myTheme_enqueue_styles');
