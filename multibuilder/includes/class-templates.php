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
class MultiBuilder_Templates {

    /**
     * Save a template
     */
    public function save_template($name, $content, $type = 'custom') {
        $templates = $this->get_templates();
        
        $template_data = array(
            'name' => sanitize_text_field($name),
            'content' => $content,
            'type' => $type,
            'created' => current_time('mysql'),
            'modified' => current_time('mysql')
        );
        
        $templates[sanitize_key($name)] = $template_data;
        
        return update_option('multibuilder_templates', $templates);
    }

    /**
     * Get all templates
     */
    public function get_templates() {
        return get_option('multibuilder_templates', array());
    }

    /**
     * Get single template
     */
    public function get_template($name) {
        $templates = $this->get_templates();
        return isset($templates[$name]) ? $templates[$name] : false;
    }

    /**
     * Delete a template
     */
    public function delete_template($name) {
        $templates = $this->get_templates();
        
        if (isset($templates[$name])) {
            unset($templates[$name]);
            return update_option('multibuilder_templates', $templates);
        }
        
        return false;
    }

    /**
     * Process template variables
     */
    public function process_template_variables($content) {
        $variables = array(
            '{{site_name}}' => get_bloginfo('name'),
            '{{site_description}}' => get_bloginfo('description'),
            '{{site_url}}' => get_site_url(),
            '{{page_title}}' => get_the_title(),
            '{{current_year}}' => date('Y'),
            '{{current_date}}' => date(get_option('date_format')),
            '{{admin_email}}' => get_option('admin_email')
        );

        return str_replace(array_keys($variables), array_values($variables), $content);
    }

    /**
     * Import templates from JSON
     */
    public function import_templates($json_data) {
        $imported_templates = json_decode($json_data, true);
        
        if (!is_array($imported_templates)) {
            return false;
        }

        $current_templates = $this->get_templates();
        $merged_templates = array_merge($current_templates, $imported_templates);
        
        return update_option('multibuilder_templates', $merged_templates);
    }

    /**
     * Export templates to JSON
     */
    public function export_templates() {
        $templates = $this->get_templates();
        return json_encode($templates, JSON_PRETTY_PRINT);
    }
}