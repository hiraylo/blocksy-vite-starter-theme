<?php
/**
 * Blocksy Child Theme Functions
 *
 * @package Blocksy_Child
 */

defined('ABSPATH') || exit;

/**
 * PSR-4 style autoloader for theme classes.
 * Maps namespace 'Blocksy_Child\' to the 'classes/' directory.
 */
spl_autoload_register(function ($class) {
    $prefix = 'Blocksy_Child\\';
    $base_dir = get_stylesheet_directory() . '/classes/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

/**
 * Enqueue parent theme styles.
 */
function blocksy_child_enqueue_styles() {
    wp_enqueue_style(
        'blocksy-parent-style',
        get_template_directory_uri() . '/style.css',
        [],
        wp_get_theme('blocksy')->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'blocksy_child_enqueue_styles');

/**
 * Initialize theme classes.
 * Add your class initializations here.
 */
function blocksy_child_init() {
    new \Blocksy_Child\Register();
}
add_action('after_setup_theme', 'blocksy_child_init');
