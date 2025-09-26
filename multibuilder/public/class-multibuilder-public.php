<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://ellcards.com
 * @since      1.0.0
 *
 * @package    Multibuilder
 * @subpackage Multibuilder/public
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Multibuilder
 * @subpackage Multibuilder/public
 * @author     Ell Cards <luiiz14989@gmail.com>
 */
class MultiBuilder_Public {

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
     * Settings cache
     *
     * @since    1.0.0
     * @access   private
     * @var      array    $settings    Plugin settings cache
     */
    private $settings;

    /**
     * Initialize the class and set its properties
     *
     * @since    1.0.0
     * @param    string    $plugin_name    The name of the plugin
     * @param    string    $version        The version of this plugin
     */
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
        $this->settings = get_option('multibuilder_settings', array());

        $this->init_hooks();
    }

    /**
     * Initialize public hooks
     *
     * @since    1.0.0
     */
    private function init_hooks() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_filter('the_content', array($this, 'render_multibuilder_content'), 20);
        add_action('wp_head', array($this, 'add_custom_css'));
        add_action('wp_footer', array($this, 'add_custom_js'));
        add_action('wp_footer', array($this, 'add_frontend_editor'));
        add_shortcode('multibuilder', array($this, 'render_shortcode'));
        add_action('wp_ajax_multibuilder_frontend_save', array($this, 'frontend_save_ajax'));
        add_action('wp_ajax_multibuilder_frontend_preview', array($this, 'frontend_preview_ajax'));
    }

    /**
     * Register the stylesheets for the public-facing side of the site
     *
     * @since    1.0.0
     */
    public function enqueue_styles() {
        if (!$this->should_load_assets()) {
            return;
        }

        wp_enqueue_style(
            $this->plugin_name,
            MULTIBUILDER_PLUGIN_URL . 'public/css/multibuilder-public.css',
            array(),
            $this->version,
            'all'
        );

        // Add Google Fonts if enabled
        if ($this->settings['google_fonts'] ?? true) {
            $this->enqueue_google_fonts();
        }

        // Add animation styles if enabled
        if ($this->settings['enable_animations'] ?? true) {
            wp_enqueue_style(
                $this->plugin_name . '-animations',
                MULTIBUILDER_PLUGIN_URL . 'public/css/multibuilder-animations.css',
                array($this->plugin_name),
                $this->version
            );
        }

        // Add responsive styles if enabled
        if ($this->settings['enable_responsive'] ?? true) {
            wp_enqueue_style(
                $this->plugin_name . '-responsive',
                MULTIBUILDER_PLUGIN_URL . 'public/css/multibuilder-responsive.css',
                array($this->plugin_name),
                $this->version
            );
        }
    }

    /**
     * Register the JavaScript for the public-facing side of the site
     *
     * @since    1.0.0
     */
    public function enqueue_scripts() {
        if (!$this->should_load_assets()) {
            return;
        }

        wp_enqueue_script(
            $this->plugin_name,
            MULTIBUILDER_PLUGIN_URL . 'public/js/multibuilder-public.js',
            array('jquery'),
            $this->version,
            false
        );

        // Localize script
        wp_localize_script($this->plugin_name, 'multibuilder', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'rest_url' => rest_url('multibuilder/v1/'),
            'nonce' => wp_create_nonce('multibuilder_public_nonce'),
            'is_pro' => $this->is_pro_license(),
            'settings' => array(
                'animations' => $this->settings['enable_animations'] ?? true,
                'responsive' => $this->settings['enable_responsive'] ?? true,
                'frontend_editing' => $this->settings['frontend_editing'] ?? false
            ),
            'user' => array(
                'logged_in' => is_user_logged_in(),
                'can_edit' => current_user_can('edit_posts')
            ),
            'i18n' => array(
                'loading' => __('Loading...', 'multibuilder'),
                'saving' => __('Saving...', 'multibuilder'),
                'saved' => __('Saved', 'multibuilder'),
                'error' => __('Error occurred', 'multibuilder'),
                'edit_mode' => __('Edit Mode', 'multibuilder'),
                'preview_mode' => __('Preview Mode', 'multibuilder')
            )
        ));

        // Add animations JavaScript if enabled
        if ($this->settings['enable_animations'] ?? true) {
            wp_enqueue_script(
                $this->plugin_name . '-animations',
                MULTIBUILDER_PLUGIN_URL . 'public/js/multibuilder-animations.js',
                array($this->plugin_name),
                $this->version,
                true
            );
        }

        // Add frontend editing if enabled and user can edit
        if (($this->settings['frontend_editing'] ?? false) && current_user_can('edit_posts')) {
            wp_enqueue_script(
                $this->plugin_name . '-frontend-editor',
                MULTIBUILDER_PLUGIN_URL . 'public/js/multibuilder-frontend-editor.js',
                array($this->plugin_name, 'wp-api'),
                $this->version,
                true
            );
        }
    }

    /**
     * Enqueue Google Fonts
     *
     * @since    1.0.0
     */
    private function enqueue_google_fonts() {
        $fonts = array(
            'Roboto:300,400,500,700',
            'Open+Sans:300,400,600,700',
            'Lato:300,400,700',
            'Montserrat:300,400,500,600,700',
            'Poppins:300,400,500,600,700',
            'Nunito:300,400,600,700',
            'Source+Sans+Pro:300,400,600,700',
            'Raleway:300,400,500,600,700'
        );

        $fonts_url = add_query_arg(array(
            'family' => implode('|', $fonts),
            'subset' => 'latin,latin-ext',
            'display' => 'swap'
        ), 'https://fonts.googleapis.com/css');

        wp_enqueue_style('multibuilder-google-fonts', $fonts_url, array(), null);
    }

    /**
     * Render MultiBuilder content
     *
     * @since    1.0.0
     * @param    string   $content    Post content
     * @return   string   Modified content
     */
    public function render_multibuilder_content($content) {
        global $post;

        if (!$post || is_admin() || !is_main_query()) {
            return $content;
        }

        $multibuilder_enabled = get_post_meta($post->ID, 'multibuilder_enabled', true);
        
        if (!$multibuilder_enabled) {
            return $content;
        }

        $multibuilder_data = get_post_meta($post->ID, 'multibuilder_data', true);
        
        if (empty($multibuilder_data)) {
            return $content;
        }

        // Process template variables
        $templates_manager = new MultiBuilder_Templates();
        $processed_content = $templates_manager->process_template_variables($multibuilder_data, array(
            'post_id' => $post->ID,
            'post_type' => $post->post_type
        ));

        // Apply content filters
        $processed_content = apply_filters('multibuilder_process_content', $processed_content, $post->ID);

        // Wrap in MultiBuilder container
        $wrapper_classes = array('multibuilder-content');
        
        if ($this->settings['enable_animations'] ?? true) {
            $wrapper_classes[] = 'multibuilder-animations-enabled';
        }
        
        if ($this->settings['enable_responsive'] ?? true) {
            $wrapper_classes[] = 'multibuilder-responsive-enabled';
        }

        $wrapper_class = implode(' ', $wrapper_classes);
        
        $output = '<div class="' . esc_attr($wrapper_class) . '" data-post-id="' . $post->ID . '">';
        $output .= $processed_content;
        $output .= '</div>';

        // Add frontend editing controls if enabled
        if (($this->settings['frontend_editing'] ?? false) && current_user_can('edit_posts')) {
            $output .= $this->get_frontend_editing_controls($post->ID);
        }

        return $output;
    }

    /**
     * Render shortcode
     *
     * @since    1.0.0
     * @param    array    $atts    Shortcode attributes
     * @param    string   $content Shortcode content
     * @return   string   Rendered shortcode
     */
    public function render_shortcode($atts, $content = '') {
        $atts = shortcode_atts(array(
            'template' => '',
            'id' => 0,
            'class' => '',
            'variables' => ''
        ), $atts, 'multibuilder');

        $template_id = intval($atts['id']);
        $template_name = sanitize_text_field($atts['template']);
        $custom_class = sanitize_text_field($atts['class']);
        $variables = $atts['variables'];

        // Parse variables if provided
        $variable_context = array();
        if (!empty($variables)) {
            parse_str($variables, $variable_context);
        }

        $template_content = '';

        if ($template_id > 0) {
            $template = get_post($template_id);
            if ($template && $template->post_type === 'multibuilder_template') {
                $template_data = get_post_meta($template_id, 'multibuilder_template_data', true);
                $template_content = $template_data ?: $template->post_content;
            }
        } elseif (!empty($template_name)) {
            $template = get_page_by_title($template_name, OBJECT, 'multibuilder_template');
            if ($template) {
                $template_data = get_post_meta($template->ID, 'multibuilder_template_data', true);
                $template_content = $template_data ?: $template->post_content;
                $template_id = $template->ID;
            }
        } elseif (!empty($content)) {
            $template_content = $content;
        }

        if (empty($template_content)) {
            return '';
        }

        // Process template variables
        $templates_manager = new MultiBuilder_Templates();
        $processed_content = $templates_manager->process_template_variables($template_content, $variable_context);

        // Apply content filters
        $processed_content = apply_filters('multibuilder_shortcode_content', $processed_content, $atts, $template_id);

        $classes = array('multibuilder-shortcode');
        if (!empty($custom_class)) {
            $classes[] = $custom_class;
        }

        $output = '<div class="' . esc_attr(implode(' ', $classes)) . '"';
        if ($template_id > 0) {
            $output .= ' data-template-id="' . $template_id . '"';
        }
        $output .= '>';
        $output .= $processed_content;
        $output .= '</div>';

        return $output;
    }

    /**
     * Add custom CSS to head
     *
     * @since    1.0.0
     */
    public function add_custom_css() {
        if (!$this->should_load_assets()) {
            return;
        }

        $custom_css = $this->settings['custom_css'] ?? '';
        
        if (!empty($custom_css)) {
            echo '<style id="multibuilder-custom-css">' . wp_strip_all_tags($custom_css) . '</style>';
        }

        // Add dynamic CSS for current post
        global $post;
        if ($post && get_post_meta($post->ID, 'multibuilder_enabled', true)) {
            $post_css = get_post_meta($post->ID, 'multibuilder_custom_css', true);
            if (!empty($post_css)) {
                echo '<style id="multibuilder-post-css-' . $post->ID . '">' . wp_strip_all_tags($post_css) . '</style>';
            }
        }
    }

    /**
     * Add custom JavaScript to footer
     *
     * @since    1.0.0
     */
    public function add_custom_js() {
        if (!$this->should_load_assets()) {
            return;
        }

        $custom_js = $this->settings['custom_js'] ?? '';
        
        if (!empty($custom_js)) {
            echo '<script id="multibuilder-custom-js">' . wp_strip_all_tags($custom_js) . '</script>';
        }

        // Add dynamic JavaScript for current post
        global $post;
        if ($post && get_post_meta($post->ID, 'multibuilder_enabled', true)) {
            $post_js = get_post_meta($post->ID, 'multibuilder_custom_js', true);
            if (!empty($post_js)) {
                echo '<script id="multibuilder-post-js-' . $post->ID . '">' . wp_strip_all_tags($post_js) . '</script>';
            }
        }
    }

    /**
     * Add frontend editor
     *
     * @since    1.0.0
     */
    public function add_frontend_editor() {
        if (!($this->settings['frontend_editing'] ?? false) || !current_user_can('edit_posts')) {
            return;
        }

        global $post;
        if (!$post || is_admin()) {
            return;
        }

        $multibuilder_enabled = get_post_meta($post->ID, 'multibuilder_enabled', true);
        
        if (!$multibuilder_enabled) {
            return;
        }

        echo $this->get_frontend_editor_html($post->ID);
    }

    /**
     * Get frontend editing controls
     *
     * @since    1.0.0
     * @param    int      $post_id    Post ID
     * @return   string   Frontend controls HTML
     */
    private function get_frontend_editing_controls($post_id) {
        $html = '<div class="multibuilder-frontend-controls" data-post-id="' . $post_id . '">';
        $html .= '<button class="multibuilder-edit-btn" title="' . __('Edit with MultiBuilder', 'multibuilder') . '">';
        $html .= '<span class="dashicons dashicons-edit"></span>';
        $html .= '</button>';
        $html .= '</div>';

        return $html;
    }

    /**
     * Get frontend editor HTML
     *
     * @since    1.0.0
     * @param    int      $post_id    Post ID
     * @return   string   Frontend editor HTML
     */
    private function get_frontend_editor_html($post_id) {
        $multibuilder_data = get_post_meta($post_id, 'multibuilder_data', true);
        
        $html = '<div id="multibuilder-frontend-editor" class="multibuilder-frontend-editor" style="display: none;">';
        $html .= '<div class="multibuilder-frontend-editor-overlay"></div>';
        $html .= '<div class="multibuilder-frontend-editor-panel">';
        
        // Header
        $html .= '<div class="multibuilder-frontend-editor-header">';
        $html .= '<h3>' . __('MultiBuilder Editor', 'multibuilder') . '</h3>';
        $html .= '<div class="multibuilder-frontend-editor-actions">';
        $html .= '<button class="button" id="multibuilder-save-btn">' . __('Save', 'multibuilder') . '</button>';
        $html .= '<button class="button" id="multibuilder-preview-btn">' . __('Preview', 'multibuilder') . '</button>';
        $html .= '<button class="button" id="multibuilder-close-btn">' . __('Close', 'multibuilder') . '</button>';
        $html .= '</div>';
        $html .= '</div>';
        
        // Editor content
        $html .= '<div class="multibuilder-frontend-editor-content">';
        $html .= '<textarea id="multibuilder-frontend-editor-textarea" name="multibuilder_data">' . esc_textarea($multibuilder_data) . '</textarea>';
        $html .= '</div>';
        
        // Footer
        $html .= '<div class="multibuilder-frontend-editor-footer">';
        $html .= '<p class="description">' . __('Make changes to your content using the MultiBuilder editor.', 'multibuilder') . '</p>';
        $html .= '</div>';
        
        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }

    /**
     * Frontend save AJAX handler
     *
     * @since    1.0.0
     */
    public function frontend_save_ajax() {
        check_ajax_referer('multibuilder_public_nonce', 'nonce');

        if (!current_user_can('edit_posts')) {
            wp_send_json_error(__('Insufficient permissions', 'multibuilder'));
        }

        $post_id = intval($_POST['post_id'] ?? 0);
        $content = wp_kses_post($_POST['content'] ?? '');

        if (!$post_id || !get_post($post_id)) {
            wp_send_json_error(__('Invalid post ID', 'multibuilder'));
        }

        // Check if user can edit this post
        if (!current_user_can('edit_post', $post_id)) {
            wp_send_json_error(__('You cannot edit this post', 'multibuilder'));
        }

        // Save MultiBuilder data
        update_post_meta($post_id, 'multibuilder_data', $content);
        update_post_meta($post_id, 'multibuilder_enabled', '1');
        update_post_meta($post_id, 'multibuilder_modified', current_time('mysql'));

        wp_send_json_success(array(
            'message' => __('Content saved successfully', 'multibuilder'),
            'post_id' => $post_id,
            'modified' => current_time('mysql')
        ));
    }

    /**
     * Frontend preview AJAX handler
     *
     * @since    1.0.0
     */
    public function frontend_preview_ajax() {
        check_ajax_referer('multibuilder_public_nonce', 'nonce');

        if (!current_user_can('edit_posts')) {
            wp_send_json_error(__('Insufficient permissions', 'multibuilder'));
        }

        $post_id = intval($_POST['post_id'] ?? 0);
        $content = wp_kses_post($_POST['content'] ?? '');

        if (!$post_id || !get_post($post_id)) {
            wp_send_json_error(__('Invalid post ID', 'multibuilder'));
        }

        // Process template variables
        $templates_manager = new MultiBuilder_Templates();
        $processed_content = $templates_manager->process_template_variables($content, array(
            'post_id' => $post_id
        ));

        wp_send_json_success(array(
            'html' => $processed_content,
            'post_id' => $post_id
        ));
    }

    /**
     * Check if should load assets
     *
     * @since    1.0.0
     * @return   bool     Whether to load assets
     */
    private function should_load_assets() {
        global $post;

        // Always load on admin
        if (is_admin()) {
            return false;
        }

        // Load if post has MultiBuilder enabled
        if ($post && get_post_meta($post->ID, 'multibuilder_enabled', true)) {
            return true;
        }

        // Load if post contains MultiBuilder shortcode
        if ($post && has_shortcode($post->post_content, 'multibuilder')) {
            return true;
        }

        // Load if post contains MultiBuilder blocks
        if ($post && has_block('multibuilder/editor', $post->post_content)) {
            return true;
        }

        // Load on template pages
        if (is_page_template() || is_singular('multibuilder_template')) {
            return true;
        }

        // Load if frontend editing is enabled and user can edit
        if (($this->settings['frontend_editing'] ?? false) && current_user_can('edit_posts')) {
            return true;
        }

        return false;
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
     * Add structured data
     *
     * @since    1.0.0
     */
    public function add_structured_data() {
        if (!$this->should_load_assets()) {
            return;
        }

        global $post;
        if (!$post || !get_post_meta($post->ID, 'multibuilder_enabled', true)) {
            return;
        }

        $structured_data = array(
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => get_the_title($post->ID),
            'description' => get_the_excerpt($post->ID),
            'url' => get_permalink($post->ID),
            'author' => array(
                '@type' => 'Person',
                'name' => get_the_author_meta('display_name', $post->post_author)
            ),
            'datePublished' => get_the_date('c', $post->ID),
            'dateModified' => get_the_modified_date('c', $post->ID),
            'publisher' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
                'url' => home_url()
            )
        );

        echo '<script type="application/ld+json">' . json_encode($structured_data) . '</script>';
    }

    /**
     * Get performance metrics
     *
     * @since    1.0.0
     * @return   array    Performance metrics
     */
    public function get_performance_metrics() {
        if (!$this->should_load_assets()) {
            return array();
        }

        $metrics = array();

        // CSS size
        $css_file = MULTIBUILDER_PLUGIN_PATH . 'public/css/multibuilder-public.css';
        if (file_exists($css_file)) {
            $metrics['css_size'] = filesize($css_file);
        }

        // JS size
        $js_file = MULTIBUILDER_PLUGIN_PATH . 'public/js/multibuilder-public.js';
        if (file_exists($js_file)) {
            $metrics['js_size'] = filesize($js_file);
        }

        // Database queries
        global $wpdb;
        $metrics['queries_count'] = count($wpdb->queries);

        // Memory usage
        $metrics['memory_usage'] = memory_get_usage(true);
        $metrics['memory_peak'] = memory_get_peak_usage(true);

        return $metrics;
    }

    /**
     * Optimize output
     *
     * @since    1.0.0
     * @param    string   $content    Content to optimize
     * @return   string   Optimized content
     */
    public function optimize_output($content) {
        if (!($this->settings['performance_mode'] ?? false)) {
            return $content;
        }

        // Minify HTML
        $content = preg_replace('/\s+/', ' ', $content);
        $content = preg_replace('/>\s+</', '><', $content);

        // Remove comments
        $content = preg_replace('/<!--(.*?)-->/s', '', $content);

        return trim($content);
    }

    /**
     * Get cache key for content
     *
     * @since    1.0.0
     * @param    int      $post_id    Post ID
     * @param    array    $context    Context data
     * @return   string   Cache key
     */
    private function get_cache_key($post_id, $context = array()) {
        $key_parts = array(
            'multibuilder_content',
            $post_id,
            get_post_meta($post_id, 'multibuilder_modified', true),
            md5(serialize($context))
        );

        return implode('_', $key_parts);
    }

    /**
     * Cache content
     *
     * @since    1.0.0
     * @param    string   $key        Cache key
     * @param    string   $content    Content to cache
     * @param    int      $expiration Cache expiration
     */
    private function cache_content($key, $content, $expiration = 3600) {
        if ($this->settings['performance_mode'] ?? false) {
            set_transient($key, $content, $expiration);
        }
    }

    /**
     * Get cached content
     *
     * @since    1.0.0
     * @param    string   $key    Cache key
     * @return   string|false Cached content or false
     */
    private function get_cached_content($key) {
        if ($this->settings['performance_mode'] ?? false) {
            return get_transient($key);
        }
        return false;
    }

    /**
     * Clear content cache
     *
     * @since    1.0.0
     * @param    int      $post_id    Post ID
     */
    public function clear_content_cache($post_id = null) {
        if ($post_id) {
            // Clear specific post cache
            $pattern = 'multibuilder_content_' . $post_id . '_*';
        } else {
            // Clear all MultiBuilder cache
            $pattern = 'multibuilder_content_*';
        }

        global $wpdb;
        $wpdb->query($wpdb->prepare("
            DELETE FROM {$wpdb->options} 
            WHERE option_name LIKE %s
        ", $pattern));
    }
}