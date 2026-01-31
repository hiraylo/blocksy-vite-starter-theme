<?php
/**
 * Vite asset registration class.
 *
 * @package Blocksy_Child
 */

namespace Blocksy_Child;

defined('ABSPATH') || exit;

/**
 * Handles registration and enqueueing of Vite-built assets.
 */
class Register {

    /**
     * Theme directory path.
     *
     * @var string
     */
    private string $theme_dir;

    /**
     * Theme directory URI.
     *
     * @var string
     */
    private string $theme_uri;

    /**
     * Vite dev server URL.
     *
     * @var string
     */
    private string $dev_server = 'http://localhost:5173';

    /**
     * Script handles that need module type.
     *
     * @var array
     */
    private array $module_handles = [];

    /**
     * Constructor.
     */
    public function __construct() {
        $this->theme_dir = get_stylesheet_directory();
        $this->theme_uri = get_stylesheet_directory_uri();

        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_filter('script_loader_tag', [$this, 'add_module_type'], 10, 3);
    }

    /**
     * Check if Vite dev server is running.
     *
     * @return bool
     */
    private function is_dev_mode(): bool {
        return defined('VITE_DEV') && VITE_DEV;
    }

    /**
     * Get the manifest data.
     *
     * @return array|null
     */
    private function get_manifest(): ?array {
        $manifest_path = $this->theme_dir . '/dist/.vite/manifest.json';

        if (!file_exists($manifest_path)) {
            return null;
        }

        $contents = file_get_contents($manifest_path);
        if ($contents === false) {
            return null;
        }

        return json_decode($contents, true);
    }

    /**
     * Enqueue assets from Vite.
     */
    public function enqueue_assets(): void {
        if ($this->is_dev_mode()) {
            $this->enqueue_dev_assets();
            return;
        }

        $this->enqueue_production_assets();
    }

    /**
     * Enqueue development assets from Vite dev server.
     */
    private function enqueue_dev_assets(): void {
        $this->module_handles[] = 'vite-client';
        $this->module_handles[] = 'blocksy-child-main';

        wp_enqueue_script(
            'vite-client',
            $this->dev_server . '/@vite/client',
            [],
            null,
            false
        );

        wp_enqueue_script(
            'blocksy-child-main',
            $this->dev_server . '/src/js/main.js',
            [],
            null,
            true
        );
    }

    /**
     * Enqueue production assets from manifest.
     */
    private function enqueue_production_assets(): void {
        $manifest = $this->get_manifest();

        if ($manifest === null) {
            return;
        }

        foreach ($manifest as $src => $entry) {
            if (empty($entry['isEntry'])) {
                continue;
            }

            $this->enqueue_entry($entry);
        }
    }

    /**
     * Enqueue a single entry point and its assets.
     *
     * @param array $entry Manifest entry data.
     */
    private function enqueue_entry(array $entry): void {
        $name = $entry['name'] ?? 'script';
        $handle = 'blocksy-child-' . $name;

        // Enqueue CSS from /dist/css/
        $css_path = $this->theme_dir . '/dist/css/' . $name . '.css';
        if (file_exists($css_path)) {
            wp_enqueue_style(
                $handle . '-style',
                $this->theme_uri . '/dist/css/' . $name . '.css',
                [],
                filemtime($css_path)
            );
        }

        // Enqueue JS file
        if (!empty($entry['file'])) {
            $this->module_handles[] = $handle;

            wp_enqueue_script(
                $handle,
                $this->theme_uri . '/dist/' . $entry['file'],
                [],
                null,
                true
            );
        }
    }

    /**
     * Add module type attribute to Vite scripts.
     *
     * @param string $tag    Script HTML tag.
     * @param string $handle Script handle.
     * @param string $src    Script source URL.
     * @return string Modified script tag.
     */
    public function add_module_type(string $tag, string $handle, string $src): string {
        if (!in_array($handle, $this->module_handles, true)) {
            return $tag;
        }

        return '<script type="module" src="' . esc_url($src) . '"></script>' . "\n";
    }
}
