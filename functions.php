<?php
// Disable all default block patterns
function myTheme_remove_block_patterns()
{
    remove_theme_support('core-block-patterns');
}
add_action('after_setup_theme', 'myTheme_remove_block_patterns');

// Theme setup function
function myTheme_setup()
{
    // Add theme support for responsive embeds
    add_theme_support('responsive-embeds');

    // Add theme support for editor styles
    add_theme_support('editor-styles');

    // Add theme support for wide alignment - ZAROORI!
    add_theme_support('align-wide');

    // Add theme support for custom spacing
    add_theme_support('custom-spacing');

    // Enable block editor features
    add_theme_support('wp-block-styles');

    // Enable appearance tools - YEH BHI ZAROORI!
    add_theme_support('appearance-tools');
}
add_action('after_setup_theme', 'myTheme_setup');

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

//Enable css for block editor
function enqueue_editor_styles()
{
    // Enqueue the theme's stylesheet for the block editor
    add_editor_style('style.css');
}

add_action('admin_init', 'enqueue_editor_styles');
