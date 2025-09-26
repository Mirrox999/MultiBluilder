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

class MultiBuilder_API {

    /**
     * Initialize API
     */
    public function init() {
        add_action('rest_api_init', array($this, 'register_routes'));
    }

    /**
     * Register REST API routes
     */
    public function register_routes() {
        
        // Templates endpoints
        register_rest_route('multibuilder/v1', '/templates', array(
            array(
                'methods' => 'GET',
                'callback' => array($this, 'get_templates'),
                'permission_callback' => array($this, 'check_permissions')
            ),
            array(
                'methods' => 'POST',
                'callback' => array($this, 'create_template'),
                'permission_callback' => array($this, 'check_permissions')
            )
        ));

        register_rest_route('multibuilder/v1', '/templates/(?P<id>[a-zA-Z0-9_-]+)', array(
            array(
                'methods' => 'GET',
                'callback' => array($this, 'get_template'),
                'permission_callback' => array($this, 'check_permissions')
            ),
            array(
                'methods' => 'PUT',
                'callback' => array($this, 'update_template'),
                'permission_callback' => array($this, 'check_permissions')
            ),
            array(
                'methods' => 'DELETE',
                'callback' => array($this, 'delete_template'),
                'permission_callback' => array($this, 'check_permissions')
            )
        ));

        // Elements endpoint
        register_rest_route('multibuilder/v1', '/elements', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_elements'),
            'permission_callback' => array($this, 'check_permissions')
        ));
    }

    /**
     * Check user permissions
     */
    public function check_permissions() {
        return current_user_can('edit_posts');
    }

    /**
     * Get all templates
     */
    public function get_templates($request) {
        $templates_manager = new MultiBuilder_Templates();
        $templates = $templates_manager->get_templates();
        
        return rest_ensure_response($templates);
    }

    /**
     * Get single template
     */
    public function get_template($request) {
        $id = $request['id'];
        $templates_manager = new MultiBuilder_Templates();
        $template = $templates_manager->get_template($id);
        
        if (!$template) {
            return new WP_Error('template_not_found', 'Template not found', array('status' => 404));
        }
        
        return rest_ensure_response($template);
    }

    /**
     * Create new template
     */
    public function create_template($request) {
        $name = $request->get_param('name');
        $content = $request->get_param('content');
        
        if (empty($name) || empty($content)) {
            return new WP_Error('missing_data', 'Name and content are required', array('status' => 400));
        }
        
        $templates_manager = new MultiBuilder_Templates();
        $result = $templates_manager->save_template($name, $content);
        
        if ($result) {
            return rest_ensure_response(array('success' => true, 'message' => 'Template created successfully'));
        } else {
            return new WP_Error('save_failed', 'Failed to save template', array('status' => 500));
        }
    }

    /**
     * Update template
     */
    public function update_template($request) {
        $id = $request['id'];
        $content = $request->get_param('content');
        
        $templates_manager = new MultiBuilder_Templates();
        $template = $templates_manager->get_template($id);
        
        if (!$template) {
            return new WP_Error('template_not_found', 'Template not found', array('status' => 404));
        }
        
        $result = $templates_manager->save_template($id, $content, $template['type']);
        
        if ($result) {
            return rest_ensure_response(array('success' => true, 'message' => 'Template updated successfully'));
        } else {
            return new WP_Error('update_failed', 'Failed to update template', array('status' => 500));
        }
    }

    /**
     * Delete template
     */
    public function delete_template($request) {
        $id = $request['id'];
        
        $templates_manager = new MultiBuilder_Templates();
        $result = $templates_manager->delete_template($id);
        
        if ($result) {
            return rest_ensure_response(array('success' => true, 'message' => 'Template deleted successfully'));
        } else {
            return new WP_Error('delete_failed', 'Failed to delete template', array('status' => 500));
        }
    }

    /**
     * Get available elements
     */
    public function get_elements($request) {
        $elements = array(
            'container' => array(
                'name' => 'Container',
                'icon' => 'dashicons-grid-view',
                'category' => 'layout'
            ),
            'text' => array(
                'name' => 'Text',
                'icon' => 'dashicons-text',
                'category' => 'content'
            ),
            'heading' => array(
                'name' => 'Heading',
                'icon' => 'dashicons-heading',
                'category' => 'content'
            ),
            'image' => array(
                'name' => 'Image',
                'icon' => 'dashicons-format-image',
                'category' => 'media'
            ),
            'button' => array(
                'name' => 'Button',
                'icon' => 'dashicons-button',
                'category' => 'content'
            ),
            'spacer' => array(
                'name' => 'Spacer',
                'icon' => 'dashicons-minus',
                'category' => 'layout'
            )
        );
        
        return rest_ensure_response($elements);
    }
}