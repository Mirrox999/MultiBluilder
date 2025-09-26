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
class MultiBuilder {

    /**
     * The loader that's responsible for maintaining and registering all hooks
     */
    protected $loader;

    /**
     * The unique identifier of this plugin.
     */
    protected $plugin_name;

    /**
     * The current version of the plugin.
     */
    protected $version;

    /**
     * Define the core functionality of the plugin.
     */
    public function __construct() {
        if (defined('MULTIBUILDER_VERSION')) {
            $this->version = MULTIBUILDER_VERSION;
        } else {
            $this->version = '1.0.0';
        }
        $this->plugin_name = 'multibuilder';

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
        $this->define_blocks_hooks();
    }

    /**
     * Load the required dependencies for this plugin.
     */
    private function load_dependencies() {
        
        /**
         * The class responsible for orchestrating the actions and filters
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-multibuilder-loader.php';

        /**
         * The class responsible for defining internationalization functionality
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-multibuilder-i18n.php';

        /**
         * The class responsible for defining all actions that occur in the admin area.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'admin/partials/class-multibuilder-admin.php';

        /**
         * The class responsible for defining all actions that occur in the public-facing
         * side of the site.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'public/partials/class-multibuilder-public.php';

        /**
         * The class responsible for managing templates
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-templates.php';

        /**
         * The class responsible for Gutenberg blocks
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-blocks.php';

        /**
         * The class responsible for API endpoints
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-api.php';

        $this->loader = new MultiBuilder_Loader();
    }

    /**
     * Define the locale for this plugin for internationalization.
     */
    private function set_locale() {
        $plugin_i18n = new MultiBuilder_i18n();
        $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');
    }

    /**
     * Register all of the hooks related to the admin area functionality
     */
    private function define_admin_hooks() {
        $plugin_admin = new MultiBuilder_Admin($this->get_plugin_name(), $this->get_version());

        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');
        $this->loader->add_action('admin_menu', $plugin_admin, 'add_plugin_admin_menu');
        
        // AJAX actions
        $this->loader->add_action('wp_ajax_multibuilder_save_template', $plugin_admin, 'ajax_save_template');
        $this->loader->add_action('wp_ajax_multibuilder_load_template', $plugin_admin, 'ajax_load_template');
        $this->loader->add_action('wp_ajax_multibuilder_delete_template', $plugin_admin, 'ajax_delete_template');
        $this->loader->add_action('wp_ajax_multibuilder_export_templates', $plugin_admin, 'ajax_export_templates');
        $this->loader->add_action('wp_ajax_multibuilder_import_templates', $plugin_admin, 'ajax_import_templates');
        $this->loader->add_filter('admin_body_class', $plugin_admin, 'add_admin_body_class');

    }

    /**
     * Register all of the hooks related to the public-facing functionality
     */
    private function define_public_hooks() {
        $plugin_public = new MultiBuilder_Public($this->get_plugin_name(), $this->get_version());

        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_styles');
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_scripts');
        $this->loader->add_shortcode('multibuilder', $plugin_public, 'render_shortcode');
        
        // AJAX for public
        $this->loader->add_action('wp_ajax_multibuilder_public_handler', $plugin_public, 'ajax_handler');
        $this->loader->add_action('wp_ajax_nopriv_multibuilder_public_handler', $plugin_public, 'ajax_handler');
    }

    /**
     * Register all hooks related to Gutenberg blocks
     */
    private function define_blocks_hooks() {
        $plugin_blocks = new MultiBuilder_Blocks();
        $this->loader->add_action('init', $plugin_blocks, 'register_blocks');
        $this->loader->add_action('enqueue_block_editor_assets', $plugin_blocks, 'enqueue_block_assets');
    }

    /**
     * Run the loader to execute all of the hooks with WordPress.
     */
    public function run() {
        $this->loader->run();
        
        // Initialize API
        $api = new MultiBuilder_API();
        $api->init();
    }

    /**
     * The name of the plugin used to uniquely identify it
     */
    public function get_plugin_name() {
        return $this->plugin_name;
    }

    /**
     * The reference to the class that orchestrates the hooks with the plugin.
     */
    public function get_loader() {
        return $this->loader;
    }

    /**
     * Retrieve the version number of the plugin.
     */
    public function get_version() {
        return $this->version;
    }
}