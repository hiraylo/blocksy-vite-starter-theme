<?php
/**
 * Example class demonstrating the autoloader.
 *
 * @package Blocksy_Child
 */

namespace Blocksy_Child;

defined('ABSPATH') || exit;

/**
 * Example class.
 */
class Example {

    /**
     * Constructor.
     */
    public function __construct() {
        add_action('init', [$this, 'init']);
    }

    /**
     * Initialize.
     */
    public function init() {
        // Your initialization code here.
    }
}
