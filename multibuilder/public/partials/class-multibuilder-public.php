<?php

/**
 * Provide a public-facing view for the plugin
 *
 * This file is used to markup the public-facing aspects of the plugin.
 *
 * @link       https://ellcards.com
 * @since      1.0.0
 *
 * @package    Multibuilder
 * @subpackage Multibuilder/public/partials
 */

class MultiBuilder_Public {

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
     * Register the stylesheets for the public-facing side of the site.
     */
    public function enqueue_styles() {
        
        // Only enqueue if MultiBuilder content is present on the page
        if ($this->has_multibuilder_content()) {
            wp_enqueue_style(
                $this->plugin_name,
                plugin_dir_url(__FILE__) . '../css/multibuilder-public.css',
                array(),
                $this->version,
                'all'
            );

            // Enqueue block styles for Gutenberg blocks
            wp_enqueue_style(
                $this->plugin_name . '-blocks',
                plugin_dir_url(__FILE__) . '../css/multibuilder-blocks.css',
                array(),
                $this->version,
                'all'
            );
        }
    }

    /**
     * Register the JavaScript for the public-facing side of the site.
     */
    public function enqueue_scripts() {
        
        // Only enqueue if MultiBuilder content is present on the page
        if ($this->has_multibuilder_content()) {
            wp_enqueue_script(
                $this->plugin_name,
                plugin_dir_url(__FILE__) . '../js/multibuilder-public.js',
                array('jquery'),
                $this->version,
                true
            );

            // Localize script with data
            wp_localize_script($this->plugin_name, 'multibuilder_public', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('multibuilder_public_nonce'),
                'plugin_url' => MULTIBUILDER_PLUGIN_URL,
                'settings' => array(
                    'animation_speed' => get_option('multibuilder_animation_speed', 300),
                    'enable_animations' => get_option('multibuilder_enable_animations', true)
                )
            ));
        }
    }

    /**
     * Check if the current page has MultiBuilder content
     */
    private function has_multibuilder_content() {
        global $post;
        
        if (!$post) {
            return false;
        }

        // Check for MultiBuilder shortcode
        if (has_shortcode($post->post_content, 'multibuilder')) {
            return true;
        }

        // Check for MultiBuilder Gutenberg blocks
        if (has_blocks($post->post_content)) {
            $blocks = parse_blocks($post->post_content);
            foreach ($blocks as $block) {
                if (strpos($block['blockName'], 'multibuilder/') === 0) {
                    return true;
                }
            }
        }

        // Check for MultiBuilder content in meta fields
        $multibuilder_content = get_post_meta($post->ID, '_multibuilder_content', true);
        if (!empty($multibuilder_content)) {
            return true;
        }

        return false;
    }

    /**
     * Render MultiBuilder shortcode
     */
    public function render_shortcode($atts) {
        $atts = shortcode_atts(array(
            'template' => '',
            'id' => '',
            'class' => '',
            'style' => ''
        ), $atts, 'multibuilder');

        $output = '';
        $content = '';

        // If template is specified, load template content
        if (!empty($atts['template'])) {
            $templates_manager = new MultiBuilder_Templates();
            $template = $templates_manager->get_template($atts['template']);
            
            if ($template) {
                $content = $template['content'];
            } else {
                return '<div class="multibuilder-error">Template "' . esc_html($atts['template']) . '" not found.</div>';
            }
        }

        // If ID is specified, load content from post meta
        if (!empty($atts['id'])) {
            $saved_content = get_post_meta($atts['id'], '_multibuilder_content', true);
            if (!empty($saved_content)) {
                $content = $saved_content;
            }
        }

        if (empty($content)) {
            return '<div class="multibuilder-error">No content found.</div>';
        }

        // Process template variables
        $templates_manager = new MultiBuilder_Templates();
        $content = $templates_manager->process_template_variables($content);

        // Build wrapper attributes
        $wrapper_atts = array();
        
        if (!empty($atts['id'])) {
            $wrapper_atts[] = 'id="' . esc_attr($atts['id']) . '"';
        }

        $classes = array('multibuilder-shortcode-content');
        if (!empty($atts['class'])) {
            $classes[] = esc_attr($atts['class']);
        }
        $wrapper_atts[] = 'class="' . implode(' ', $classes) . '"';

        if (!empty($atts['style'])) {
            $wrapper_atts[] = 'style="' . esc_attr($atts['style']) . '"';
        }

        $output = '<div ' . implode(' ', $wrapper_atts) . '>';
        $output .= $this->process_content($content);
        $output .= '</div>';

        return $output;
    }

    /**
     * Process content for frontend display
     */
    private function process_content($content) {
        // Remove admin-only elements
        $content = preg_replace('/<div class="mb-element-controls">.*?<\/div>/s', '', $content);
        $content = preg_replace('/data-element-[^=]*="[^"]*"/g', '', $content);
        $content = preg_replace('/class="mb-canvas-element[^"]*"/g', '', $content);

        // Add responsive classes
        $content = $this->add_responsive_classes($content);

        // Process custom elements
        $content = $this->process_custom_elements($content);

        return $content;
    }

    /**
     * Add responsive classes to elements
     */
    private function add_responsive_classes($content) {
        // Add responsive container class
        $content = str_replace('class="mb-container"', 'class="mb-container mb-responsive"', $content);
        
        // Add responsive image class
        $content = preg_replace('/<img([^>]*?)>/', '<img$1 class="mb-responsive-image">', $content);
        
        return $content;
    }

    /**
     * Process custom MultiBuilder elements
     */
    private function process_custom_elements($content) {
        // Process buttons
        $content = preg_replace_callback(
            '/<a([^>]*?)class="mb-button"([^>]*?)>(.*?)<\/a>/s',
            array($this, 'process_button_element'),
            $content
        );

        // Process spacers
        $content = preg_replace_callback(
            '/<div([^>]*?)class="mb-spacer"([^>]*?)><\/div>/s',
            array($this, 'process_spacer_element'),
            $content
        );

        // Process containers
        $content = preg_replace_callback(
            '/<div([^>]*?)class="mb-container([^"]*?)"([^>]*?)>(.*?)<\/div>/s',
            array($this, 'process_container_element'),
            $content
        );

        return $content;
    }

    /**
     * Process button elements
     */
    private function process_button_element($matches) {
        $before_class = $matches[1];
        $after_class = $matches[2];
        $content = $matches[3];

        // Add default button classes
        $classes = 'mb-button mb-btn-default';
        
        // Extract existing classes if any
        if (preg_match('/class="([^"]*)"/', $before_class . $after_class, $class_matches)) {
            $classes = $class_matches[1] . ' mb-btn-default';
        }

        // Rebuild the button
        $button = '<a' . $before_class . 'class="' . $classes . '"' . $after_class . '>';
        $button .= '<span class="mb-btn-text">' . $content . '</span>';
        $button .= '</a>';

        return $button;
    }

    /**
     * Process spacer elements
     */
    private function process_spacer_element($matches) {
        $before_class = $matches[1];
        $after_class = $matches[2];

        // Add spacer classes
        $classes = 'mb-spacer mb-spacer-responsive';

        return '<div' . $before_class . 'class="' . $classes . '"' . $after_class . '></div>';
    }

    /**
     * Process container elements
     */
    private function process_container_element($matches) {
        $before_class = $matches[1];
        $existing_classes = $matches[2];
        $after_class = $matches[3];
        $content = $matches[4];

        // Add container classes
        $classes = 'mb-container' . $existing_classes . ' mb-container-responsive';

        $container = '<div' . $before_class . 'class="' . $classes . '"' . $after_class . '>';
        $container .= $content;
        $container .= '</div>';

        return $container;
    }

    /**
     * Add custom body classes for MultiBuilder pages
     */
    public function add_body_classes($classes) {
        if ($this->has_multibuilder_content()) {
            $classes[] = 'has-multibuilder-content';
        }
        return $classes;
    }

    /**
     * Add custom post classes for MultiBuilder content
     */
    public function add_post_classes($classes, $class, $post_id) {
        if ($this->has_multibuilder_content()) {
            $classes[] = 'multibuilder-post';
        }
        return $classes;
    }

    /**
     * Filter the content to add MultiBuilder processing
     */
    public function filter_the_content($content) {
        global $post;
        
        if (!$post || !$this->has_multibuilder_content()) {
            return $content;
        }

        // Process any MultiBuilder content in the post
        $multibuilder_content = get_post_meta($post->ID, '_multibuilder_content', true);
        if (!empty($multibuilder_content)) {
            $templates_manager = new MultiBuilder_Templates();
            $processed_content = $templates_manager->process_template_variables($multibuilder_content);
            $processed_content = $this->process_content($processed_content);
            
            // Append or prepend MultiBuilder content based on settings
            $position = get_post_meta($post->ID, '_multibuilder_position', true);
            if ($position === 'before') {
                $content = $processed_content . $content;
            } else {
                $content = $content . $processed_content;
            }
        }

        return $content;
    }

    /**
     * Handle AJAX requests from frontend
     */
    public function ajax_handler() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'multibuilder_public_nonce')) {
            wp_die('Security check failed');
        }

        $action = sanitize_text_field($_POST['mb_action']);

        switch ($action) {
            case 'load_template':
                $this->ajax_load_template();
                break;
            case 'submit_form':
                $this->ajax_submit_form();
                break;
            default:
                wp_send_json_error('Invalid action');
        }
    }

    /**
     * AJAX: Load template content
     */
    private function ajax_load_template() {
        $template_id = sanitize_text_field($_POST['template_id']);
        
        $templates_manager = new MultiBuilder_Templates();
        $template = $templates_manager->get_template($template_id);
        
        if ($template) {
            $content = $templates_manager->process_template_variables($template['content']);
            $content = $this->process_content($content);
            wp_send_json_success(array('content' => $content));
        } else {
            wp_send_json_error('Template not found');
        }
    }

    /**
     * AJAX: Handle form submissions
     */
    private function ajax_submit_form() {
        $form_data = $_POST['form_data'];
        
        // Basic form processing - can be extended
        $response = array(
            'message' => 'Form submitted successfully!',
            'data' => $form_data
        );
        
        // Hook for custom form processing
        $response = apply_filters('multibuilder_process_form', $response, $form_data);
        
        wp_send_json_success($response);
    }

    /**
     * Add microdata for SEO
     */
    public function add_microdata($content) {
        // Add basic microdata attributes to common elements
        $content = preg_replace(
            '/<h([1-6])([^>]*)>/',
            '<h$1$2 itemprop="headline">',
            $content
        );
        
        $content = preg_replace(
            '/<img([^>]*?)src="([^"]*)"([^>]*?)>/',
            '<img$1src="$2"$3 itemprop="image">',
            $content
        );
        
        return $content;
    }
}