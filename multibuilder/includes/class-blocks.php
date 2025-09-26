<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://ellcards.com
 * @since      1.0.0
 *
 * @package    Multibuilder
 * @subpackage Multibuilder/includes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Multibuilder
 * @subpackage Multibuilder/includes
 * @author     Ell Cards <luiiz14989@gmail.com>
 */

class MultiBuilder_Blocks {

    /**
     * Register Gutenberg blocks
     */
    public function register_blocks() {
        // Check if Gutenberg is available
        if (!function_exists('register_block_type')) {
            return;
        }

        // Register simple MultiBuilder block
        register_block_type('multibuilder/simple-block', array(
            'editor_script' => 'multibuilder-block-simple',
            'render_callback' => array($this, 'render_simple_block'),
            'attributes' => array(
                'content' => array(
                    'type' => 'string',
                    'default' => ''
                ),
                'templateId' => array(
                    'type' => 'string',
                    'default' => ''
                )
            )
        ));
    }

    /**
     * Enqueue block assets
     */
    public function enqueue_block_assets() {
        // Simple Block Script
        wp_enqueue_script(
            'multibuilder-block-simple',
            MULTIBUILDER_PLUGIN_URL . 'admin/js/multibuilder-block-simple.js',
            array('wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n'),
            MULTIBUILDER_VERSION,
            true
        );

        // Block Editor Styles
        wp_enqueue_style(
            'multibuilder-block-editor-style',
            MULTIBUILDER_PLUGIN_URL . 'admin/css/multibuilder-admin.css',
            array('wp-edit-blocks'),
            MULTIBUILDER_VERSION
        );
    }

    /**
     * Render editor block
     */
    public function render_editor_block($attributes) {
        $content = isset($attributes['content']) ? $attributes['content'] : '';
        $template_id = isset($attributes['templateId']) ? $attributes['templateId'] : '';
        
        // If template ID is provided, load template content
        if (!empty($template_id)) {
            $templates_manager = new MultiBuilder_Templates();
            $template = $templates_manager->get_template($template_id);
            if ($template) {
                $content = $template['content'];
            }
        }

        // Process template variables
        if (!empty($content)) {
            $templates_manager = new MultiBuilder_Templates();
            $content = $templates_manager->process_template_variables($content);
        }

        $output = '<div class="multibuilder-content">';
        $output .= $content;
        $output .= '</div>';

        return $output;
    }

    /**
     * Render template block
     */
    public function render_template_block($attributes) {
        $template_id = isset($attributes['templateId']) ? $attributes['templateId'] : '';
        
        if (empty($template_id)) {
            return '<div class="multibuilder-template-placeholder">' . 
                   __('Please select a template from the block settings.', 'multibuilder') . 
                   '</div>';
        }

        $templates_manager = new MultiBuilder_Templates();
        $template = $templates_manager->get_template($template_id);
        
        if (!$template) {
            return '<div class="multibuilder-template-error">' . 
                   __('Template not found.', 'multibuilder') . 
                   '</div>';
        }

        // Process template variables
        $content = $templates_manager->process_template_variables($template['content']);

        $output = '<div class="multibuilder-template-content" data-template-id="' . esc_attr($template_id) . '">';
        $output .= $content;
        $output .= '</div>';

        return $output;
    }

    /**
     * Get block categories
     */
    public function add_block_categories($categories) {
        return array_merge(
            $categories,
            array(
                array(
                    'slug' => 'multibuilder',
                    'title' => __('MultiBuilder', 'multibuilder'),
                    'icon' => 'layout'
                )
            )
        );
    }
    /**
     * Render simple block
     */
    public function render_simple_block($attributes) {
        $content = isset($attributes['content']) ? $attributes['content'] : '';
        $template_id = isset($attributes['templateId']) ? $attributes['templateId'] : '';
        
        if (!empty($template_id)) {
            // Use shortcode to render template
            return do_shortcode('[multibuilder template="' . esc_attr($template_id) . '"]');
        }
        
        if (!empty($content)) {
            return '<div class="multibuilder-content">' . wp_kses_post($content) . '</div>';
        }
        
        return '<div class="multibuilder-placeholder">MultiBuilder content will appear here</div>';
    }
}