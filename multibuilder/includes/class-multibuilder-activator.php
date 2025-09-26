<?php

/**
 * Fired during plugin activation
 *
 * @link       https://ellcards.com
 * @since      1.0.0
 *
 * @package    Multibuilder
 * @subpackage Multibuilder/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Multibuilder
 * @subpackage Multibuilder/includes
 * @author     Ell Cards <luiiz14989@gmail.com>
 */
class MultiBuilder_Activator {

    /**
     * Plugin activation tasks
     */
    public static function activate() {
        
        // Create default options
        $default_options = array(
            'version' => MULTIBUILDER_VERSION,
            'editor_mode' => 'visual',
            'enable_gutenberg_block' => true,
            'enable_animations' => true,
            'animation_speed' => 300,
            'auto_save' => true
        );
        
        add_option('multibuilder_options', $default_options);
        
        // Create default templates
        self::create_default_templates();
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }

    /**
     * Create default templates
     */
    private static function create_default_templates() {
        // Check if templates file exists
        $templates_file = MULTIBUILDER_PLUGIN_PATH . 'templates/default-templates.php';
        
        if (file_exists($templates_file)) {
            require_once $templates_file;
            
            // Check if function exists
            if (function_exists('get_multibuilder_default_templates')) {
                $templates = get_multibuilder_default_templates();
                update_option('multibuilder_templates', $templates);
            } else {
                // Fallback: create minimal templates
                self::create_minimal_templates();
            }
        } else {
            // Fallback: create minimal templates
            self::create_minimal_templates();
        }
    }
    
    /**
     * Create minimal templates as fallback
     */
    private static function create_minimal_templates() {
        $minimal_templates = array(
            'basic-page' => array(
                'name' => 'Basic Page',
                'type' => 'default',
                'category' => 'basic',
                'description' => 'Simple page template',
                'created' => current_time('mysql'),
                'modified' => current_time('mysql'),
                'content' => '<div class="mb-container"><h1>Welcome to MultiBuilder</h1><p>This is a basic template. You can customize it in the editor.</p></div>'
            )
        );
        
        update_option('multibuilder_templates', $minimal_templates);
    }
}