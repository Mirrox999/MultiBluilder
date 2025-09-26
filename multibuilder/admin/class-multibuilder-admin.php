<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://ellcards.com
 * @since      1.0.0
 *
 * @package    Multibuilder
 * @subpackage Multibuilder/admin
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Multibuilder
 * @subpackage Multibuilder/admin
 * @author     Ell Cards <luiiz14989@gmail.com>
 */
class MultiBuilder_Admin {

    /**
     * The ID of this plugin
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $plugin_name    The ID of this plugin
     */
    private $plugin_name;

    /**
     * The version of this plugin
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin
     */
    private $version;

    /**
     * Initialize the class and set its properties
     *
     * @since    1.0.0
     * @param    string    $plugin_name    The name of this plugin
     * @param    string    $version        The version of this plugin
     */
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;

        $this->init_hooks();
    }

    /**
     * Initialize admin hooks
     *
     * @since    1.0.0
     */
    private function init_hooks() {
        add_action('admin_enqueue_scripts', array($this, 'enqueue_styles'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_menu', array($this, 'add_plugin_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_filter('plugin_action_links_' . MULTIBUILDER_PLUGIN_BASENAME, array($this, 'add_action_links'));
        add_action('admin_bar_menu', array($this, 'add_admin_bar_menu'), 100);
    }

    /**
     * Register the stylesheets for the admin area
     *
     * @since    1.0.0
     * @param    string    $hook_suffix    The current admin page
     */
    public function enqueue_styles($hook_suffix) {
        if (!$this->is_multibuilder_admin_page($hook_suffix)) {
            return;
        }

        wp_enqueue_style(
            $this->plugin_name,
            MULTIBUILDER_PLUGIN_URL . 'admin/css/multibuilder-admin.css',
            array('wp-components'),
            $this->version,
            'all'
        );

        // Monaco Editor
        wp_enqueue_style(
            'multibuilder-monaco',
            'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.44.0/min/vs/editor/editor.main.min.css',
            array(),
            '0.44.0'
        );
    }

    /**
     * Register the JavaScript for the admin area
     *
     * @since    1.0.0
     * @param    string    $hook_suffix    The current admin page
     */
    public function enqueue_scripts($hook_suffix) {
        if (!$this->is_multibuilder_admin_page($hook_suffix)) {
            return;
        }

        // React and dependencies
        wp_enqueue_script(
            $this->plugin_name,
            MULTIBUILDER_PLUGIN_URL . 'admin/js/multibuilder-admin.js',
            array('jquery', 'wp-element', 'wp-components', 'wp-api'),
            $this->version,
            false
        );

        // Monaco Editor
        wp_enqueue_script(
            'multibuilder-monaco',
            'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.44.0/min/vs/loader.min.js',
            array(),
            '0.44.0',
            true
        );

        // Localize script
        wp_localize_script($this->plugin_name, 'multibuilderAdmin', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'rest_url' => rest_url('multibuilder/v1/'),
            'nonce' => wp_create_nonce('multibuilder_admin_nonce'),
            'plugin_url' => MULTIBUILDER_PLUGIN_URL,
            'version' => $this->version,
            'is_pro' => $this->is_pro_license(),
            'license_status' => get_option('multibuilder_license_status', 'inactive'),
            'user' => array(
                'id' => get_current_user_id(),
                'name' => wp_get_current_user()->display_name,
                'email' => wp_get_current_user()->user_email,
                'can_manage_options' => current_user_can('manage_options')
            ),
            'settings' => get_option('multibuilder_settings', array()),
            'upgrade_url' => 'https://multibuilder.pro/upgrade',
            'support_url' => 'https://multibuilder.pro/support',
            'i18n' => array(
                'confirm_delete' => __('Are you sure you want to delete this template?', 'multibuilder'),
                'saving' => __('Saving...', 'multibuilder'),
                'saved' => __('Saved successfully', 'multibuilder'),
                'error' => __('An error occurred', 'multibuilder'),
                'loading' => __('Loading...', 'multibuilder'),
                'pro_feature' => __('This is a Pro feature', 'multibuilder'),
                'upgrade_required' => __('Upgrade to Pro to unlock this feature', 'multibuilder'),
                'template_limit' => __('Free version is limited to 5 templates', 'multibuilder'),
                'visual_mode' => __('Visual Mode', 'multibuilder'),
                'code_mode' => __('Code Mode', 'multibuilder'),
                'hybrid_mode' => __('Hybrid Mode', 'multibuilder'),
                'preview' => __('Preview', 'multibuilder'),
                'save_template' => __('Save Template', 'multibuilder'),
                'duplicate_template' => __('Duplicate Template', 'multibuilder'),
                'export_template' => __('Export Template', 'multibuilder'),
                'import_template' => __('Import Template', 'multibuilder'),
                'delete_template' => __('Delete Template', 'multibuilder'),
                'new_template' => __('New Template', 'multibuilder'),
                'template_name' => __('Template Name', 'multibuilder'),
                'template_description' => __('Template Description', 'multibuilder'),
                'template_category' => __('Template Category', 'multibuilder'),
                'select_category' => __('Select Category', 'multibuilder'),
                'search_templates' => __('Search templates...', 'multibuilder'),
                'no_templates' => __('No templates found', 'multibuilder'),
                'license_key' => __('License Key', 'multibuilder'),
                'activate_license' => __('Activate License', 'multibuilder'),
                'deactivate_license' => __('Deactivate License', 'multibuilder'),
                'license_active' => __('License Active', 'multibuilder'),
                'license_inactive' => __('License Inactive', 'multibuilder'),
                'buy_pro' => __('Buy Pro License', 'multibuilder')
            )
        ));
    }

    /**
     * Add the plugin admin menu
     *
     * @since    1.0.0
     */
    public function add_plugin_admin_menu() {
        // Main menu
        add_menu_page(
            __('MultiBuilder', 'multibuilder'),
            __('MultiBuilder', 'multibuilder'),
            'edit_posts',
            'multibuilder',
            array($this, 'display_plugin_admin_page'),
            'dashicons-layout',
            30
        );

        // Templates submenu
        add_submenu_page(
            'multibuilder',
            __('Templates', 'multibuilder'),
            __('Templates', 'multibuilder'),
            'edit_posts',
            'multibuilder-templates',
            array($this, 'display_templates_page')
        );

        // Editor submenu
        add_submenu_page(
            'multibuilder',
            __('Editor', 'multibuilder'),
            __('Editor', 'multibuilder'),
            'edit_posts',
            'multibuilder-editor',
            array($this, 'display_editor_page')
        );

        // Settings submenu
        add_submenu_page(
            'multibuilder',
            __('Settings', 'multibuilder'),
            __('Settings', 'multibuilder'),
            'manage_options',
            'multibuilder-settings',
            array($this, 'display_settings_page')
        );

        // License submenu
        add_submenu_page(
            'multibuilder',
            __('License', 'multibuilder'),
            __('License', 'multibuilder'),
            'manage_options',
            'multibuilder-license',
            array($this, 'display_license_page')
        );

        // Remove duplicate main menu item
        remove_submenu_page('multibuilder', 'multibuilder');
    }

    /**
     * Display the plugin admin dashboard page
     *
     * @since    1.0.0
     */
    public function display_plugin_admin_page() {
        include_once MULTIBUILDER_PLUGIN_PATH . 'admin/partials/multibuilder-admin-display.php';
    }

    /**
     * Display the templates page
     *
     * @since    1.0.0
     */
    public function display_templates_page() {
        include_once MULTIBUILDER_PLUGIN_PATH . 'admin/partials/multibuilder-templates-display.php';
    }

    /**
     * Display the editor page
     *
     * @since    1.0.0
     */
    public function display_editor_page() {
        include_once MULTIBUILDER_PLUGIN_PATH . 'admin/partials/multibuilder-editor-display.php';
    }

    /**
     * Display the settings page
     *
     * @since    1.0.0
     */
    public function display_settings_page() {
        include_once MULTIBUILDER_PLUGIN_PATH . 'admin/partials/multibuilder-settings-display.php';
    }

    /**
     * Display the license page
     *
     * @since    1.0.0
     */
    public function display_license_page() {
        include_once MULTIBUILDER_PLUGIN_PATH . 'admin/partials/multibuilder-license-display.php';
    }

    /**
     * Register plugin settings
     *
     * @since    1.0.0
     */
    public function register_settings() {
        register_setting(
            'multibuilder_settings',
            'multibuilder_settings',
            array(
                'type' => 'array',
                'sanitize_callback' => array($this, 'sanitize_settings')
            )
        );

        // General settings section
        add_settings_section(
            'multibuilder_general',
            __('General Settings', 'multibuilder'),
            array($this, 'general_section_callback'),
            'multibuilder_settings'
        );

        // Editor settings
        add_settings_field(
            'editor_mode',
            __('Default Editor Mode', 'multibuilder'),
            array($this, 'editor_mode_callback'),
            'multibuilder_settings',
            'multibuilder_general'
        );

        add_settings_field(
            'enable_animations',
            __('Enable Animations', 'multibuilder'),
            array($this, 'enable_animations_callback'),
            'multibuilder_settings',
            'multibuilder_general'
        );

        add_settings_field(
            'enable_responsive',
            __('Enable Responsive Design', 'multibuilder'),
            array($this, 'enable_responsive_callback'),
            'multibuilder_settings',
            'multibuilder_general'
        );

        // Performance settings section
        add_settings_section(
            'multibuilder_performance',
            __('Performance Settings', 'multibuilder'),
            array($this, 'performance_section_callback'),
            'multibuilder_settings'
        );

        add_settings_field(
            'css_output',
            __('CSS Output Method', 'multibuilder'),
            array($this, 'css_output_callback'),
            'multibuilder_settings',
            'multibuilder_performance'
        );

        add_settings_field(
            'js_output',
            __('JavaScript Output Method', 'multibuilder'),
            array($this, 'js_output_callback'),
            'multibuilder_settings',
            'multibuilder_performance'
        );

        add_settings_field(
            'google_fonts',
            __('Enable Google Fonts', 'multibuilder'),
            array($this, 'google_fonts_callback'),
            'multibuilder_settings',
            'multibuilder_performance'
        );

        // Advanced settings section
        add_settings_section(
            'multibuilder_advanced',
            __('Advanced Settings', 'multibuilder'),
            array($this, 'advanced_section_callback'),
            'multibuilder_settings'
        );

        add_settings_field(
            'custom_css',
            __('Custom CSS', 'multibuilder'),
            array($this, 'custom_css_callback'),
            'multibuilder_settings',
            'multibuilder_advanced'
        );

        add_settings_field(
            'custom_js',
            __('Custom JavaScript', 'multibuilder'),
            array($this, 'custom_js_callback'),
            'multibuilder_settings',
            'multibuilder_advanced'
        );

        add_settings_field(
            'disable_gutenberg',
            __('Disable Gutenberg on MultiBuilder Posts', 'multibuilder'),
            array($this, 'disable_gutenberg_callback'),
            'multibuilder_settings',
            'multibuilder_advanced'
        );
    }

    /**
     * Sanitize settings
     *
     * @since    1.0.0
     * @param    array    $input    Input settings
     * @return   array    Sanitized settings
     */
    public function sanitize_settings($input) {
        $sanitized = array();

        if (isset($input['editor_mode'])) {
            $sanitized['editor_mode'] = sanitize_text_field($input['editor_mode']);
        }

        if (isset($input['enable_animations'])) {
            $sanitized['enable_animations'] = (bool) $input['enable_animations'];
        }

        if (isset($input['enable_responsive'])) {
            $sanitized['enable_responsive'] = (bool) $input['enable_responsive'];
        }

        if (isset($input['css_output'])) {
            $sanitized['css_output'] = sanitize_text_field($input['css_output']);
        }

        if (isset($input['js_output'])) {
            $sanitized['js_output'] = sanitize_text_field($input['js_output']);
        }

        if (isset($input['google_fonts'])) {
            $sanitized['google_fonts'] = (bool) $input['google_fonts'];
        }

        if (isset($input['custom_css'])) {
            $sanitized['custom_css'] = wp_strip_all_tags($input['custom_css']);
        }

        if (isset($input['custom_js'])) {
            $sanitized['custom_js'] = wp_strip_all_tags($input['custom_js']);
        }

        if (isset($input['disable_gutenberg'])) {
            $sanitized['disable_gutenberg'] = (bool) $input['disable_gutenberg'];
        }

        if (isset($input['admin_access'])) {
            $sanitized['admin_access'] = array_map('sanitize_text_field', (array) $input['admin_access']);
        }

        if (isset($input['frontend_editing'])) {
            $sanitized['frontend_editing'] = (bool) $input['frontend_editing'];
        }

        if (isset($input['backup_templates'])) {
            $sanitized['backup_templates'] = (bool) $input['backup_templates'];
        }

        if (isset($input['performance_mode'])) {
            $sanitized['performance_mode'] = (bool) $input['performance_mode'];
        }

        return $sanitized;
    }

    /**
     * General section callback
     *
     * @since    1.0.0
     */
    public function general_section_callback() {
        echo '<p>' . __('Configure general MultiBuilder settings.', 'multibuilder') . '</p>';
    }

    /**
     * Performance section callback
     *
     * @since    1.0.0
     */
    public function performance_section_callback() {
        echo '<p>' . __('Optimize MultiBuilder performance settings.', 'multibuilder') . '</p>';
    }

    /**
     * Advanced section callback
     *
     * @since    1.0.0
     */
    public function advanced_section_callback() {
        echo '<p>' . __('Advanced settings for experienced users.', 'multibuilder') . '</p>';
    }

    /**
     * Editor mode callback
     *
     * @since    1.0.0
     */
    public function editor_mode_callback() {
        $settings = get_option('multibuilder_settings', array());
        $value = $settings['editor_mode'] ?? 'visual';

        echo '<select name="multibuilder_settings[editor_mode]">';
        echo '<option value="visual"' . selected($value, 'visual', false) . '>' . __('Visual', 'multibuilder') . '</option>';
        echo '<option value="code"' . selected($value, 'code', false) . '>' . __('Code', 'multibuilder') . '</option>';
        echo '<option value="hybrid"' . selected($value, 'hybrid', false) . '>' . __('Hybrid', 'multibuilder') . '</option>';
        echo '</select>';
        echo '<p class="description">' . __('Default editor mode for new templates.', 'multibuilder') . '</p>';
    }

    /**
     * Enable animations callback
     *
     * @since    1.0.0
     */
    public function enable_animations_callback() {
        $settings = get_option('multibuilder_settings', array());
        $value = $settings['enable_animations'] ?? true;

        echo '<input type="checkbox" name="multibuilder_settings[enable_animations]" value="1"' . checked($value, true, false) . '>';
        echo '<p class="description">' . __('Enable element animations and transitions.', 'multibuilder') . '</p>';
    }

    /**
     * Enable responsive callback
     *
     * @since    1.0.0
     */
    public function enable_responsive_callback() {
        $settings = get_option('multibuilder_settings', array());
        $value = $settings['enable_responsive'] ?? true;

        echo '<input type="checkbox" name="multibuilder_settings[enable_responsive]" value="1"' . checked($value, true, false) . '>';
        echo '<p class="description">' . __('Enable responsive design controls.', 'multibuilder') . '</p>';
    }

    /**
     * CSS output callback
     *
     * @since    1.0.0
     */
    public function css_output_callback() {
        $settings = get_option('multibuilder_settings', array());
        $value = $settings['css_output'] ?? 'inline';

        echo '<select name="multibuilder_settings[css_output]">';
        echo '<option value="inline"' . selected($value, 'inline', false) . '>' . __('Inline', 'multibuilder') . '</option>';
        echo '<option value="file"' . selected($value, 'file', false) . '>' . __('External File', 'multibuilder') . '</option>';
        echo '</select>';
        echo '<p class="description">' . __('How to output generated CSS.', 'multibuilder') . '</p>';
    }

    /**
     * JavaScript output callback
     *
     * @since    1.0.0
     */
    public function js_output_callback() {
        $settings = get_option('multibuilder_settings', array());
        $value = $settings['js_output'] ?? 'inline';

        echo '<select name="multibuilder_settings[js_output]">';
        echo '<option value="inline"' . selected($value, 'inline', false) . '>' . __('Inline', 'multibuilder') . '</option>';
        echo '<option value="file"' . selected($value, 'file', false) . '>' . __('External File', 'multibuilder') . '</option>';
        echo '</select>';
        echo '<p class="description">' . __('How to output generated JavaScript.', 'multibuilder') . '</p>';
    }

    /**
     * Google fonts callback
     *
     * @since    1.0.0
     */
    public function google_fonts_callback() {
        $settings = get_option('multibuilder_settings', array());
        $value = $settings['google_fonts'] ?? true;

        echo '<input type="checkbox" name="multibuilder_settings[google_fonts]" value="1"' . checked($value, true, false) . '>';
        echo '<p class="description">' . __('Enable Google Fonts integration.', 'multibuilder') . '</p>';
    }

    /**
     * Custom CSS callback
     *
     * @since    1.0.0
     */
    public function custom_css_callback() {
        $settings = get_option('multibuilder_settings', array());
        $value = $settings['custom_css'] ?? '';

        echo '<textarea name="multibuilder_settings[custom_css]" rows="10" cols="80" class="large-text code">' . esc_textarea($value) . '</textarea>';
        echo '<p class="description">' . __('Add custom CSS that will be included on pages using MultiBuilder.', 'multibuilder') . '</p>';
    }

    /**
     * Custom JavaScript callback
     *
     * @since    1.0.0
     */
    public function custom_js_callback() {
        $settings = get_option('multibuilder_settings', array());
        $value = $settings['custom_js'] ?? '';

        echo '<textarea name="multibuilder_settings[custom_js]" rows="10" cols="80" class="large-text code">' . esc_textarea($value) . '</textarea>';
        echo '<p class="description">' . __('Add custom JavaScript that will be included on pages using MultiBuilder.', 'multibuilder') . '</p>';
    }

    /**
     * Disable Gutenberg callback
     *
     * @since    1.0.0
     */
    public function disable_gutenberg_callback() {
        $settings = get_option('multibuilder_settings', array());
        $value = $settings['disable_gutenberg'] ?? false;

        echo '<input type="checkbox" name="multibuilder_settings[disable_gutenberg]" value="1"' . checked($value, true, false) . '>';
        echo '<p class="description">' . __('Disable Gutenberg editor on posts that use MultiBuilder.', 'multibuilder') . '</p>';
    }

    /**
     * Add action links to plugin page
     *
     * @since    1.0.0
     * @param    array    $links    Existing action links
     * @return   array    Modified action links
     */
    public function add_action_links($links) {
        $settings_link = '<a href="' . admin_url('admin.php?page=multibuilder-settings') . '">' . __('Settings', 'multibuilder') . '</a>';
        
        if (!$this->is_pro_license()) {
            $upgrade_link = '<a href="https://multibuilder.pro/upgrade" target="_blank" style="color: #e26f56; font-weight: bold;">' . __('Upgrade to Pro', 'multibuilder') . '</a>';
            array_unshift($links, $upgrade_link);
        }
        
        array_unshift($links, $settings_link);

        return $links;
    }

    /**
     * Add admin bar menu
     *
     * @since    1.0.0
     * @param    WP_Admin_Bar  $wp_admin_bar    Admin bar object
     */
    public function add_admin_bar_menu($wp_admin_bar) {
        if (!current_user_can('edit_posts')) {
            return;
        }

        $wp_admin_bar->add_menu(array(
            'id' => 'multibuilder',
            'title' => '<span class="ab-icon dashicons dashicons-layout"></span>' . __('MultiBuilder', 'multibuilder'),
            'href' => admin_url('admin.php?page=multibuilder-templates'),
            'meta' => array(
                'title' => __('MultiBuilder Templates', 'multibuilder')
            )
        ));

        $wp_admin_bar->add_menu(array(
            'parent' => 'multibuilder',
            'id' => 'multibuilder-templates',
            'title' => __('Templates', 'multibuilder'),
            'href' => admin_url('admin.php?page=multibuilder-templates')
        ));

        $wp_admin_bar->add_menu(array(
            'parent' => 'multibuilder',
            'id' => 'multibuilder-editor',
            'title' => __('Editor', 'multibuilder'),
            'href' => admin_url('admin.php?page=multibuilder-editor')
        ));

        if (current_user_can('manage_options')) {
            $wp_admin_bar->add_menu(array(
                'parent' => 'multibuilder',
                'id' => 'multibuilder-settings',
                'title' => __('Settings', 'multibuilder'),
                'href' => admin_url('admin.php?page=multibuilder-settings')
            ));

            if (!$this->is_pro_license()) {
                $wp_admin_bar->add_menu(array(
                    'parent' => 'multibuilder',
                    'id' => 'multibuilder-upgrade',
                    'title' => '<span style="color: #e26f56;">' . __('Upgrade to Pro', 'multibuilder') . '</span>',
                    'href' => 'https://multibuilder.pro/upgrade',
                    'meta' => array('target' => '_blank')
                ));
            }
        }
    }

    /**
     * AJAX handler for saving templates
     *
     * @since    1.0.0
     */
    public function save_template_ajax() {
        check_ajax_referer('multibuilder_admin_nonce', 'nonce');

        if (!current_user_can('edit_posts')) {
            wp_send_json_error(__('Insufficient permissions', 'multibuilder'));
        }

        $template_manager = new MultiBuilder_Templates();
        
        // Delegate to template manager AJAX handler
        $template_manager->save_template_ajax();
    }

    /**
     * AJAX handler for loading templates
     *
     * @since    1.0.0
     */
    public function load_template_ajax() {
        check_ajax_referer('multibuilder_admin_nonce', 'nonce');

        if (!current_user_can('edit_posts')) {
            wp_send_json_error(__('Insufficient permissions', 'multibuilder'));
        }

        $template_manager = new MultiBuilder_Templates();
        
        // Delegate to template manager AJAX handler
        $template_manager->load_template_ajax();
    }

    /**
     * AJAX handler for deleting templates
     *
     * @since    1.0.0
     */
    public function delete_template_ajax() {
        check_ajax_referer('multibuilder_admin_nonce', 'nonce');

        if (!current_user_can('delete_posts')) {
            wp_send_json_error(__('Insufficient permissions', 'multibuilder'));
        }

        $template_manager = new MultiBuilder_Templates();
        
        // Delegate to template manager AJAX handler
        $template_manager->delete_template_ajax();
    }

    /**
     * AJAX handler for validating license
     *
     * @since    1.0.0
     */
    public function validate_license_ajax() {
        check_ajax_referer('multibuilder_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Insufficient permissions', 'multibuilder'));
        }

        $license_manager = new MultiBuilder_License();
        
        // Delegate to license manager AJAX handler
        $license_manager->check_license_ajax();
    }

    /**
     * AJAX handler for getting custom fields
     *
     * @since    1.0.0
     */
    public function get_custom_fields_ajax() {
        check_ajax_referer('multibuilder_admin_nonce', 'nonce');

        if (!current_user_can('edit_posts')) {
            wp_send_json_error(__('Insufficient permissions', 'multibuilder'));
        }

        $api = new MultiBuilder_API();
        $request = new WP_REST_Request('GET', '/multibuilder/v1/custom-fields');
        
        $response = $api->get_custom_fields($request);
        
        if (is_wp_error($response)) {
            wp_send_json_error($response->get_error_message());
        }

        wp_send_json_success($response->get_data());
    }

    /**
     * AJAX handler for preview template
     *
     * @since    1.0.0
     */
    public function preview_template_ajax() {
        check_ajax_referer('multibuilder_admin_nonce', 'nonce');

        if (!current_user_can('edit_posts')) {
            wp_send_json_error(__('Insufficient permissions', 'multibuilder'));
        }

        $template_manager = new MultiBuilder_Templates();
        
        // Delegate to template manager AJAX handler
        $template_manager->preview_template_ajax();
    }

    /**
     * Update plugin options
     *
     * @since    1.0.0
     */
    public function options_update() {
        if (isset($_POST['submit']) && isset($_POST['multibuilder_settings'])) {
            if (!wp_verify_nonce($_POST['_wpnonce'], 'multibuilder_settings-options')) {
                return;
            }

            if (!current_user_can('manage_options')) {
                return;
            }

            $settings = $this->sanitize_settings($_POST['multibuilder_settings']);
            update_option('multibuilder_settings', $settings);

            add_settings_error(
                'multibuilder_settings',
                'settings_updated',
                __('Settings saved successfully.', 'multibuilder'),
                'updated'
            );
        }
    }

    /**
     * Check if current page is MultiBuilder admin page
     *
     * @since    1.0.0
     * @param    string    $hook_suffix    Admin page hook suffix
     * @return   bool      Whether current page is MultiBuilder admin page
     */
    private function is_multibuilder_admin_page($hook_suffix = '') {
        $multibuilder_pages = array(
            'toplevel_page_multibuilder',
            'multibuilder_page_multibuilder-templates',
            'multibuilder_page_multibuilder-editor',
            'multibuilder_page_multibuilder-settings',
            'multibuilder_page_multibuilder-license'
        );

        if (!empty($hook_suffix)) {
            return in_array($hook_suffix, $multibuilder_pages);
        }

        return isset($_GET['page']) && strpos($_GET['page'], 'multibuilder') === 0;
    }

    /**
     * Check if Pro license is active
     *
     * @since    1.0.0
     * @return   bool     Whether Pro license is active
     */
    private function is_pro_license() {
        $license_status = get_option('multibuilder_license_status', 'inactive');
        return $license_status === 'active';
    }

    /**
     * Get plugin statistics for dashboard
     *
     * @since    1.0.0
     * @return   array    Plugin statistics
     */
    public function get_plugin_stats() {
        $stats = array();

        // Template count
        $template_count = wp_count_posts('multibuilder_template');
        $stats['templates'] = array(
            'total' => intval($template_count->publish ?? 0),
            'limit' => $this->is_pro_license() ? 'unlimited' : 5,
            'remaining' => $this->is_pro_license() ? 'unlimited' : max(0, 5 - intval($template_count->publish ?? 0))
        );

        // License info
        $license_data = get_option('multibuilder_license_data', array());
        $stats['license'] = array(
            'status' => get_option('multibuilder_license_status', 'inactive'),
            'key' => get_option('multibuilder_license_key', ''),
            'expires' => $license_data['current_period_end'] ?? null,
            'plan' => $license_data['plan'] ?? 'Free'
        );

        // Usage statistics
        global $wpdb;
        $stats['usage'] = array(
            'posts_with_multibuilder' => $wpdb->get_var("
                SELECT COUNT(*) 
                FROM {$wpdb->postmeta} 
                WHERE meta_key = 'multibuilder_enabled' 
                AND meta_value = '1'
            "),
            'active_elements' => $wpdb->get_var("
                SELECT COUNT(*) 
                FROM {$wpdb->posts} 
                WHERE post_type = 'multibuilder_template' 
                AND post_status = 'publish'
            ")
        );

        // Plugin info
        $stats['plugin'] = array(
            'version' => MULTIBUILDER_VERSION,
            'installed' => get_option('multibuilder_install_date', ''),
            'last_update' => get_option('multibuilder_last_update', '')
        );

        return $stats;
    }

    /**
     * Get recent activity
     *
     * @since    1.0.0
     * @return   array    Recent activity
     */
    public function get_recent_activity() {
        $activities = array();

        // Recent templates
        $recent_templates = get_posts(array(
            'post_type' => 'multibuilder_template',
            'post_status' => 'publish',
            'numberposts' => 5,
            'orderby' => 'modified',
            'order' => 'DESC'
        ));

        foreach ($recent_templates as $template) {
            $activities[] = array(
                'type' => 'template_updated',
                'title' => $template->post_title,
                'date' => $template->post_modified,
                'url' => admin_url('post.php?post=' . $template->ID . '&action=edit')
            );
        }

        // Recent posts using MultiBuilder
        global $wpdb;
        $recent_posts = $wpdb->get_results("
            SELECT p.ID, p.post_title, p.post_modified, p.post_type
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            WHERE pm.meta_key = 'multibuilder_enabled'
            AND pm.meta_value = '1'
            AND p.post_status = 'publish'
            ORDER BY p.post_modified DESC
            LIMIT 5
        ");

        foreach ($recent_posts as $post) {
            $activities[] = array(
                'type' => 'post_updated',
                'title' => $post->post_title,
                'date' => $post->post_modified,
                'url' => admin_url('post.php?post=' . $post->ID . '&action=edit'),
                'post_type' => $post->post_type
            );
        }

        // Sort by date
        usort($activities, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

        return array_slice($activities, 0, 10);
    }

    /**
     * Get system information
     *
     * @since    1.0.0
     * @return   array    System information
     */
    public function get_system_info() {
        global $wp_version;

        return array(
            'wordpress' => array(
                'version' => $wp_version,
                'multisite' => is_multisite(),
                'debug' => WP_DEBUG,
                'memory_limit' => WP_MEMORY_LIMIT
            ),
            'php' => array(
                'version' => PHP_VERSION,
                'memory_limit' => ini_get('memory_limit'),
                'max_execution_time' => ini_get('max_execution_time'),
                'upload_max_filesize' => ini_get('upload_max_filesize')
            ),
            'server' => array(
                'software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
                'php_sapi' => php_sapi_name(),
                'https' => is_ssl()
            ),
            'plugins' => array(
                'acf_active' => is_plugin_active('advanced-custom-fields-pro/acf.php'),
                'meta_box_active' => is_plugin_active('meta-box/meta-box.php'),
                'elementor_active' => is_plugin_active('elementor/elementor.php'),
                'gutenberg_disabled' => !function_exists('register_block_type')
            )
        );
    }

    public function add_admin_body_class($classes) {
        if ($this->is_multibuilder_page()) {
            $classes .= ' multibuilder-admin-page';
        }
        return $classes;
    }
}