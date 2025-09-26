<?php

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://ellcards.com
 * @since      1.0.0
 *
 * @package    Multibuilder
 */
class MultiBuilder_Admin {

    /**
     * The ID of this plugin.
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     */
    private $version;

    /**
     * Initialize the class and set its properties.
     */
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Register the stylesheets for the admin area.
     */
    public function enqueue_styles($hook) {
        
        // Only load on MultiBuilder admin pages
        if (!$this->is_multibuilder_page()) {
            return;
        }

        // Main admin styles (incluyendo estilos Figma)
        wp_enqueue_style(
            $this->plugin_name,
            plugin_dir_url(__FILE__) . '../css/multibuilder-admin.css',
            array(),
            $this->version,
            'all'
        );

        // CodeMirror CSS from CDN
        wp_enqueue_style(
            'codemirror-css',
            'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.css',
            array(),
            '5.65.2'
        );

        wp_enqueue_style(
            'codemirror-theme',
            'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/theme/monokai.min.css',
            array('codemirror-css'),
            '5.65.2'
        );

        // Add custom CSS for Figma interface
        wp_add_inline_style($this->plugin_name, '
            /* Hide WordPress admin elements when in fullscreen */
            .multibuilder-app.fullscreen ~ #wpadminbar,
            .multibuilder-app.fullscreen ~ #adminmenumain,
            .multibuilder-app.fullscreen ~ #wpfooter {
                display: none !important;
            }
            
            .multibuilder-app.fullscreen {
                top: 0 !important;
            }
        ');
    }

    /**
     * Register the JavaScript for the admin area.
     */
    public function enqueue_scripts($hook) {
        
        // Only load on MultiBuilder admin pages
        if (!$this->is_multibuilder_page()) {
            return;
        }

        // CodeMirror JS from CDN
        wp_enqueue_script(
            'codemirror-js',
            'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.js',
            array(),
            '5.65.2',
            true
        );

        wp_enqueue_script(
            'codemirror-mode-xml',
            'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/xml/xml.min.js',
            array('codemirror-js'),
            '5.65.2',
            true
        );

        wp_enqueue_script(
            'codemirror-mode-css',
            'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/css/css.min.js',
            array('codemirror-js'),
            '5.65.2',
            true
        );

        wp_enqueue_script(
            'codemirror-mode-htmlmixed',
            'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/htmlmixed/htmlmixed.min.js',
            array('codemirror-js', 'codemirror-mode-xml', 'codemirror-mode-css'),
            '5.65.2',
            true
        );

        // Figma-style editor script (reemplaza el admin.js anterior)
        wp_enqueue_script(
            $this->plugin_name . '-figma',
            plugin_dir_url(__FILE__) . '../js/multibuilder-figma-editor.js',
            array('jquery', 'codemirror-mode-htmlmixed'),
            $this->version,
            true
        );

        // Localize script
        wp_localize_script($this->plugin_name . '-figma', 'multibuilder_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('multibuilder_nonce'),
            'plugin_url' => MULTIBUILDER_PLUGIN_URL,
            'i18n' => array(
                'save_success' => __('Template saved successfully!', 'multibuilder'),
                'save_error' => __('Error saving template.', 'multibuilder'),
                'delete_confirm' => __('Are you sure you want to delete this template?', 'multibuilder'),
                'delete_success' => __('Template deleted successfully!', 'multibuilder'),
                'delete_error' => __('Error deleting template.', 'multibuilder'),
                'load_error' => __('Error loading template.', 'multibuilder'),
                'name_required' => __('Template name is required.', 'multibuilder'),
                'content_required' => __('Template content is required.', 'multibuilder')
            )
        ));
    }

    /**
     * Add admin menu
     */
    public function add_plugin_admin_menu() {
        
        // Main menu page
        add_menu_page(
            'MultiBuilder Pro',
            'MultiBuilder',
            'manage_options',
            $this->plugin_name,
            array($this, 'display_plugin_admin_page'),
            'dashicons-layout',
            30
        );

        // Templates submenu
        add_submenu_page(
            $this->plugin_name,
            __('Templates', 'multibuilder'),
            __('Templates', 'multibuilder'),
            'manage_options',
            $this->plugin_name . '-templates',
            array($this, 'display_templates_page')
        );

        // Settings submenu
        add_submenu_page(
            $this->plugin_name,
            __('Settings', 'multibuilder'),
            __('Settings', 'multibuilder'),
            'manage_options',
            $this->plugin_name . '-settings',
            array($this, 'display_settings_page')
        );
    }

    /**
     * Display main admin page
     */
    public function display_plugin_admin_page() {
        include_once 'multibuilder-admin-display.php';
    }

    /**
     * Display templates page
     */
    public function display_templates_page() {
        include_once 'multibuilder-templates-display.php';
    }

    /**
     * Display settings page
     */
    public function display_settings_page() {
        include_once 'multibuilder-settings-display.php';
    }

    /**
     * AJAX: Save template
     */
    public function ajax_save_template() {
        
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'multibuilder_nonce')) {
            wp_die(__('Security check failed', 'multibuilder'));
        }

        // Check user capabilities
        if (!current_user_can('manage_options')) {
            wp_die(__('Insufficient permissions', 'multibuilder'));
        }

        $name = sanitize_text_field($_POST['name']);
        $content = wp_kses_post($_POST['content']);

        if (empty($name) || empty($content)) {
            wp_send_json_error(__('Name and content are required', 'multibuilder'));
        }

        $templates_manager = new MultiBuilder_Templates();
        $result = $templates_manager->save_template($name, $content);

        if ($result) {
            wp_send_json_success(__('Template saved successfully', 'multibuilder'));
        } else {
            wp_send_json_error(__('Failed to save template', 'multibuilder'));
        }
    }

    /**
     * AJAX: Load template
     */
    public function ajax_load_template() {
        
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'multibuilder_nonce')) {
            wp_die(__('Security check failed', 'multibuilder'));
        }

        // Check user capabilities
        if (!current_user_can('manage_options')) {
            wp_die(__('Insufficient permissions', 'multibuilder'));
        }

        $template_name = sanitize_text_field($_POST['template_name']);

        $templates_manager = new MultiBuilder_Templates();
        $template = $templates_manager->get_template($template_name);

        if ($template) {
            wp_send_json_success($template);
        } else {
            wp_send_json_error(__('Template not found', 'multibuilder'));
        }
    }

    /**
     * AJAX: Delete template
     */
    public function ajax_delete_template() {
        
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'multibuilder_nonce')) {
            wp_die(__('Security check failed', 'multibuilder'));
        }

        // Check user capabilities
        if (!current_user_can('manage_options')) {
            wp_die(__('Insufficient permissions', 'multibuilder'));
        }

        $template_name = sanitize_text_field($_POST['template_name']);

        $templates_manager = new MultiBuilder_Templates();
        $result = $templates_manager->delete_template($template_name);

        if ($result) {
            wp_send_json_success(__('Template deleted successfully', 'multibuilder'));
        } else {
            wp_send_json_error(__('Failed to delete template', 'multibuilder'));
        }
    }
    /**
     * AJAX: Export templates
     */
    public function ajax_export_templates() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'multibuilder_nonce')) {
            wp_die(__('Security check failed', 'multibuilder'));
        }

        // Check user capabilities
        if (!current_user_can('manage_options')) {
            wp_die(__('Insufficient permissions', 'multibuilder'));
        }

        $templates_manager = new MultiBuilder_Templates();
        $templates = $templates_manager->get_templates();
        
        $export_data = json_encode($templates, JSON_PRETTY_PRINT);

        wp_send_json_success($export_data);
    }

    /**
     * AJAX: Import templates
     */
    public function ajax_import_templates() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'multibuilder_nonce')) {
            wp_die(__('Security check failed', 'multibuilder'));
        }

        // Check user capabilities
        if (!current_user_can('manage_options')) {
            wp_die(__('Insufficient permissions', 'multibuilder'));
        }

        $json_data = wp_unslash($_POST['json_data']);

        $templates_manager = new MultiBuilder_Templates();
        $result = $templates_manager->import_templates($json_data);

        if ($result) {
            wp_send_json_success(__('Templates imported successfully', 'multibuilder'));
        } else {
            wp_send_json_error(__('Failed to import templates', 'multibuilder'));
        }
    }

}