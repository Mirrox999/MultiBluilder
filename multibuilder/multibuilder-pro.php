<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://ellcards.com
 * @since             1.0.0
 * @package           Multibuilder
 *
 * @wordpress-plugin
 * Plugin Name:       MultiBuilder Pro
 * Plugin URI:        https://ellcards.com
 * Description:       Editor híbrido visual/código que combina la simplicidad de drag & drop con la potencia del código personalizado. Crea páginas profesionales con plantillas dinámicas.
 * Version:           1.0.0
 * Author:            Ell Cards
 * Author URI:        https://ellcards.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       multibuilder
 * Domain Path:       /languages
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    die('Direct access not allowed');
}

// Define plugin constants
define('MULTIBUILDER_VERSION', '1.0.0');
define('MULTIBUILDER_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MULTIBUILDER_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('MULTIBUILDER_PLUGIN_BASENAME', plugin_basename(__FILE__));
define('MULTIBUILDER_TEXT_DOMAIN', 'multibuilder');

/**
 * The code that runs during plugin activation.
 */
function activate_multibuilder() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-multibuilder-activator.php';
    MultiBuilder_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_multibuilder() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-multibuilder-deactivator.php';
    MultiBuilder_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_multibuilder');
register_deactivation_hook(__FILE__, 'deactivate_multibuilder');

/**
 * The core plugin class
 */
require plugin_dir_path(__FILE__) . 'includes/class-multibuilder.php';

/**
 * Begins execution of the plugin.
 */
function run_multibuilder() {
    $plugin = new MultiBuilder();
    $plugin->run();
}

// Initialize the plugin
run_multibuilder();

/**
 * Add plugin action links
 */
function multibuilder_plugin_action_links($links) {
    $settings_link = '<a href="' . admin_url('admin.php?page=multibuilder') . '">' . __('Settings', 'multibuilder') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
}
add_filter('plugin_action_links_' . MULTIBUILDER_PLUGIN_BASENAME, 'multibuilder_plugin_action_links');

/**
 * Add plugin meta links
 */
function multibuilder_plugin_meta_links($links, $file) {
    if ($file === MULTIBUILDER_PLUGIN_BASENAME) {
        $links[] = '<a href="https://multibuilder.pro/docs" target="_blank">' . __('Documentation', 'multibuilder') . '</a>';
        $links[] = '<a href="https://multibuilder.pro/support" target="_blank">' . __('Support', 'multibuilder') . '</a>';
    }
    return $links;
}
add_filter('plugin_row_meta', 'multibuilder_plugin_meta_links', 10, 2);