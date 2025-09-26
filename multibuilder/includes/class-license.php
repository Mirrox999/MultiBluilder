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

class MultiBuilder_License {

    /**
     * License API endpoint
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $api_endpoint    API endpoint URL
     */
    private $api_endpoint = 'https://api.multibuilder.pro/v1/';

    /**
     * Stripe API keys
     *
     * @since    1.0.0
     * @access   private
     * @var      array    $stripe_keys    Stripe API configuration
     */
    private $stripe_keys;

    /**
     * License cache
     *
     * @since    1.0.0
     * @access   private
     * @var      array    $license_cache    Cached license data
     */
    private $license_cache = array();

    /**
     * Initialize the license system
     *
     * @since    1.0.0
     */
    public function __construct() {
        $this->init_stripe_keys();
        $this->init_hooks();
        $this->schedule_license_check();
    }

    /**
     * Initialize Stripe keys
     *
     * @since    1.0.0
     */
    private function init_stripe_keys() {
        $this->stripe_keys = array(
            'secret_key' => get_option('multibuilder_stripe_secret_key', ''),
            'publishable_key' => get_option('multibuilder_stripe_publishable_key', ''),
            'webhook_secret' => get_option('multibuilder_stripe_webhook_secret', ''),
            'price_id' => get_option('multibuilder_stripe_price_id', '')
        );

        // Set constants if not already defined
        if (!defined('MULTIBUILDER_STRIPE_SECRET') && !empty($this->stripe_keys['secret_key'])) {
            define('MULTIBUILDER_STRIPE_SECRET', $this->stripe_keys['secret_key']);
        }

        if (!defined('MULTIBUILDER_STRIPE_PRICE_ID') && !empty($this->stripe_keys['price_id'])) {
            define('MULTIBUILDER_STRIPE_PRICE_ID', $this->stripe_keys['price_id']);
        }
    }

    /**
     * Initialize hooks
     *
     * @since    1.0.0
     */
    private function init_hooks() {
        // AJAX handlers
        add_action('wp_ajax_multibuilder_activate_license', array($this, 'activate_license_ajax'));
        add_action('wp_ajax_multibuilder_deactivate_license', array($this, 'deactivate_license_ajax'));
        add_action('wp_ajax_multibuilder_check_license', array($this, 'check_license_ajax'));
        add_action('wp_ajax_multibuilder_create_checkout', array($this, 'create_checkout_ajax'));
        add_action('wp_ajax_multibuilder_get_subscription', array($this, 'get_subscription_ajax'));

        // Stripe webhook
        add_action('rest_api_init', array($this, 'register_stripe_webhook'));

        // License validation
        add_filter('multibuilder_is_pro_license', array($this, 'validate_license_filter'));

        // Admin notices
        add_action('admin_notices', array($this, 'license_admin_notices'));

        // License check cron
        add_action('multibuilder_license_check_cron', array($this, 'check_license_status'));

        // Plugin updates
        add_filter('pre_set_site_transient_update_plugins', array($this, 'check_for_updates'));
        add_filter('plugins_api', array($this, 'plugin_api_request'), 10, 3);

        // Deactivation cleanup
        register_deactivation_hook(MULTIBUILDER_PLUGIN_FILE, array($this, 'deactivation_cleanup'));
    }

    /**
     * Schedule license check
     *
     * @since    1.0.0
     */
    private function schedule_license_check() {
        if (!wp_next_scheduled('multibuilder_license_check_cron')) {
            wp_schedule_event(time(), 'daily', 'multibuilder_license_check_cron');
        }
    }

    /**
     * Activate license via AJAX
     *
     * @since    1.0.0
     */
    public function activate_license_ajax() {
        check_ajax_referer('multibuilder_license_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Insufficient permissions', 'multibuilder'));
        }

        $license_key = sanitize_text_field($_POST['license_key'] ?? '');

        if (empty($license_key)) {
            wp_send_json_error(__('License key is required', 'multibuilder'));
        }

        $result = $this->activate_license($license_key);

        if ($result['success']) {
            wp_send_json_success($result['data']);
        } else {
            wp_send_json_error($result['message']);
        }
    }

    /**
     * Deactivate license via AJAX
     *
     * @since    1.0.0
     */
    public function deactivate_license_ajax() {
        check_ajax_referer('multibuilder_license_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Insufficient permissions', 'multibuilder'));
        }

        $result = $this->deactivate_license();

        if ($result['success']) {
            wp_send_json_success($result['data']);
        } else {
            wp_send_json_error($result['message']);
        }
    }

    /**
     * Check license via AJAX
     *
     * @since    1.0.0
     */
    public function check_license_ajax() {
        check_ajax_referer('multibuilder_license_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Insufficient permissions', 'multibuilder'));
        }

        $result = $this->check_license_status(true);

        wp_send_json_success($result);
    }

    /**
     * Create Stripe checkout via AJAX
     *
     * @since    1.0.0
     */
    public function create_checkout_ajax() {
        check_ajax_referer('multibuilder_checkout_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Insufficient permissions', 'multibuilder'));
        }

        $email = sanitize_email($_POST['email'] ?? '');
        $return_url = esc_url_raw($_POST['return_url'] ?? admin_url('admin.php?page=multibuilder-license'));

        if (empty($email)) {
            wp_send_json_error(__('Email is required', 'multibuilder'));
        }

        $result = $this->create_stripe_checkout_session($email, $return_url);

        if ($result['success']) {
            wp_send_json_success($result['data']);
        } else {
            wp_send_json_error($result['message']);
        }
    }

    /**
     * Get subscription via AJAX
     *
     * @since    1.0.0
     */
    public function get_subscription_ajax() {
        check_ajax_referer('multibuilder_license_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Insufficient permissions', 'multibuilder'));
        }

        $subscription = $this->get_subscription_details();

        wp_send_json_success($subscription);
    }

    /**
     * Activate license
     *
     * @since    1.0.0
     * @param    string   $license_key    License key
     * @return   array    Activation result
     */
    public function activate_license($license_key) {
        // Validate license key format
        if (!$this->is_valid_license_key_format($license_key)) {
            return array(
                'success' => false,
                'message' => __('Invalid license key format', 'multibuilder')
            );
        }

        // Make API request to validate license
        $response = $this->make_api_request('license/activate', array(
            'license_key' => $license_key,
            'domain' => $this->get_site_domain(),
            'site_url' => get_site_url(),
            'admin_email' => get_option('admin_email'),
            'version' => MULTIBUILDER_VERSION
        ));

        if (!$response['success']) {
            return array(
                'success' => false,
                'message' => $response['message'] ?? __('License activation failed', 'multibuilder')
            );
        }

        $license_data = $response['data'];

        // Store license data
        update_option('multibuilder_license_key', $license_key);
        update_option('multibuilder_license_status', 'active');
        update_option('multibuilder_license_data', $license_data);
        update_option('multibuilder_license_activated', current_time('mysql'));
        update_option('multibuilder_license_last_check', current_time('mysql'));

        // Clear cache
        $this->clear_license_cache();

        return array(
            'success' => true,
            'data' => array(
                'status' => 'active',
                'license_data' => $license_data,
                'message' => __('License activated successfully', 'multibuilder')
            )
        );
    }

    /**
     * Deactivate license
     *
     * @since    1.0.0
     * @return   array    Deactivation result
     */
    public function deactivate_license() {
        $license_key = get_option('multibuilder_license_key', '');

        if (empty($license_key)) {
            return array(
                'success' => false,
                'message' => __('No active license found', 'multibuilder')
            );
        }

        // Make API request to deactivate
        $response = $this->make_api_request('license/deactivate', array(
            'license_key' => $license_key,
            'domain' => $this->get_site_domain(),
            'site_url' => get_site_url()
        ));

        // Remove license data regardless of API response
        delete_option('multibuilder_license_key');
        delete_option('multibuilder_license_status');
        delete_option('multibuilder_license_data');
        delete_option('multibuilder_license_activated');
        delete_option('multibuilder_license_last_check');

        // Clear cache
        $this->clear_license_cache();

        return array(
            'success' => true,
            'data' => array(
                'status' => 'inactive',
                'message' => __('License deactivated successfully', 'multibuilder')
            )
        );
    }

    /**
     * Check license status
     *
     * @since    1.0.0
     * @param    bool     $force_check    Force remote check
     * @return   array    License status
     */
    public function check_license_status($force_check = false) {
        $license_key = get_option('multibuilder_license_key', '');
        $license_status = get_option('multibuilder_license_status', 'inactive');
        $last_check = get_option('multibuilder_license_last_check', '');

        // If no license key, return inactive
        if (empty($license_key)) {
            return array(
                'status' => 'inactive',
                'message' => __('No license key found', 'multibuilder')
            );
        }

        // Check if we need to validate remotely
        $should_check = $force_check || 
                       empty($last_check) || 
                       (time() - strtotime($last_check)) > (24 * HOUR_IN_SECONDS);

        if (!$should_check && $license_status === 'active') {
            return array(
                'status' => 'active',
                'license_data' => get_option('multibuilder_license_data', array()),
                'last_check' => $last_check
            );
        }

        // Make API request to check status
        $response = $this->make_api_request('license/check', array(
            'license_key' => $license_key,
            'domain' => $this->get_site_domain(),
            'site_url' => get_site_url()
        ));

        if ($response['success']) {
            $license_data = $response['data'];
            $status = $license_data['status'] ?? 'inactive';

            // Update stored data
            update_option('multibuilder_license_status', $status);
            update_option('multibuilder_license_data', $license_data);
            update_option('multibuilder_license_last_check', current_time('mysql'));

            return array(
                'status' => $status,
                'license_data' => $license_data,
                'last_check' => current_time('mysql')
            );
        } else {
            // If API fails but we have a previously active license, keep it active with warning
            if ($license_status === 'active') {
                return array(
                    'status' => 'active',
                    'license_data' => get_option('multibuilder_license_data', array()),
                    'warning' => __('Unable to verify license. Using cached data.', 'multibuilder')
                );
            }

            return array(
                'status' => 'inactive',
                'message' => $response['message'] ?? __('License check failed', 'multibuilder')
            );
        }
    }

    /**
     * Create Stripe checkout session
     *
     * @since    1.0.0
     * @param    string   $email        Customer email
     * @param    string   $return_url   Return URL
     * @return   array    Checkout result
     */
    public function create_stripe_checkout_session($email, $return_url) {
        if (empty($this->stripe_keys['secret_key']) || empty($this->stripe_keys['price_id'])) {
            return array(
                'success' => false,
                'message' => __('Stripe not configured', 'multibuilder')
            );
        }

        try {
            require_once MULTIBUILDER_PLUGIN_PATH . 'includes/stripe-php/init.php';

            \Stripe\Stripe::setApiKey($this->stripe_keys['secret_key']);

            $session = \Stripe\Checkout\Session::create(array(
                'customer_email' => $email,
                'payment_method_types' => array('card'),
                'line_items' => array(
                    array(
                        'price' => $this->stripe_keys['price_id'],
                        'quantity' => 1
                    )
                ),
                'mode' => 'subscription',
                'success_url' => $return_url . '&payment=success&session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => $return_url . '&payment=cancelled',
                'metadata' => array(
                    'domain' => $this->get_site_domain(),
                    'site_url' => get_site_url(),
                    'admin_email' => get_option('admin_email'),
                    'plugin_version' => MULTIBUILDER_VERSION
                )
            ));

            return array(
                'success' => true,
                'data' => array(
                    'checkout_url' => $session->url,
                    'session_id' => $session->id
                )
            );

        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => $e->getMessage()
            );
        }
    }

    /**
     * Get subscription details
     *
     * @since    1.0.0
     * @return   array    Subscription details
     */
    public function get_subscription_details() {
        $license_data = get_option('multibuilder_license_data', array());

        if (empty($license_data)) {
            return array(
                'status' => 'inactive',
                'message' => __('No subscription found', 'multibuilder')
            );
        }

        return array(
            'status' => 'active',
            'subscription' => array(
                'plan' => $license_data['plan'] ?? 'Pro',
                'status' => $license_data['subscription_status'] ?? 'active',
                'current_period_end' => $license_data['current_period_end'] ?? '',
                'cancel_at_period_end' => $license_data['cancel_at_period_end'] ?? false,
                'customer_email' => $license_data['customer_email'] ?? '',
                'created' => $license_data['created'] ?? ''
            )
        );
    }

    /**
     * Register Stripe webhook
     *
     * @since    1.0.0
     */
    public function register_stripe_webhook() {
        register_rest_route('multibuilder/v1', '/stripe-webhook', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_stripe_webhook'),
            'permission_callback' => '__return_true'
        ));
    }

    /**
     * Handle Stripe webhook
     *
     * @since    1.0.0
     * @param    WP_REST_Request  $request    Request object
     * @return   WP_REST_Response Response
     */
    public function handle_stripe_webhook($request) {
        $payload = $request->get_body();
        $sig_header = $request->get_header('stripe-signature');
        $webhook_secret = $this->stripe_keys['webhook_secret'];

        if (empty($webhook_secret)) {
            return new WP_REST_Response(array('error' => 'Webhook secret not configured'), 400);
        }

        try {
            require_once MULTIBUILDER_PLUGIN_PATH . 'includes/stripe-php/init.php';

            $event = \Stripe\Webhook::constructEvent($payload, $sig_header, $webhook_secret);

            switch ($event->type) {
                case 'checkout.session.completed':
                    $this->handle_checkout_completed($event->data->object);
                    break;

                case 'customer.subscription.created':
                case 'customer.subscription.updated':
                    $this->handle_subscription_updated($event->data->object);
                    break;

                case 'customer.subscription.deleted':
                    $this->handle_subscription_cancelled($event->data->object);
                    break;

                case 'invoice.payment_failed':
                    $this->handle_payment_failed($event->data->object);
                    break;

                default:
                    // Unhandled event type
                    break;
            }

            return new WP_REST_Response(array('status' => 'success'), 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array('error' => $e->getMessage()), 400);
        }
    }

    /**
     * Handle checkout completed
     *
     * @since    1.0.0
     * @param    object   $session    Stripe session object
     */
    private function handle_checkout_completed($session) {
        $domain = $session->metadata->domain ?? '';
        $site_url = $session->metadata->site_url ?? '';

        if (empty($domain) || $domain !== $this->get_site_domain()) {
            return;
        }

        // Generate license key
        $license_key = $this->generate_license_key();

        // Create license data
        $license_data = array(
            'license_key' => $license_key,
            'customer_id' => $session->customer,
            'subscription_id' => $session->subscription,
            'customer_email' => $session->customer_email,
            'domain' => $domain,
            'site_url' => $site_url,
            'status' => 'active',
            'plan' => 'Pro',
            'created' => current_time('mysql'),
            'session_id' => $session->id
        );

        // Store license
        update_option('multibuilder_license_key', $license_key);
        update_option('multibuilder_license_status', 'active');
        update_option('multibuilder_license_data', $license_data);
        update_option('multibuilder_license_activated', current_time('mysql'));

        // Send activation email
        $this->send_license_email('activated', $license_data);

        // Clear cache
        $this->clear_license_cache();
    }

    /**
     * Handle subscription updated
     *
     * @since    1.0.0
     * @param    object   $subscription    Stripe subscription object
     */
    private function handle_subscription_updated($subscription) {
        $license_data = get_option('multibuilder_license_data', array());

        if (empty($license_data) || $license_data['subscription_id'] !== $subscription->id) {
            return;
        }

        // Update license data
        $license_data['subscription_status'] = $subscription->status;
        $license_data['current_period_end'] = date('Y-m-d H:i:s', $subscription->current_period_end);
        $license_data['cancel_at_period_end'] = $subscription->cancel_at_period_end;

        // Update status based on subscription status
        $status = 'inactive';
        if (in_array($subscription->status, array('active', 'trialing'))) {
            $status = 'active';
        }

        update_option('multibuilder_license_status', $status);
        update_option('multibuilder_license_data', $license_data);

        // Clear cache
        $this->clear_license_cache();
    }

    /**
     * Handle subscription cancelled
     *
     * @since    1.0.0
     * @param    object   $subscription    Stripe subscription object
     */
    private function handle_subscription_cancelled($subscription) {
        $license_data = get_option('multibuilder_license_data', array());

        if (empty($license_data) || $license_data['subscription_id'] !== $subscription->id) {
            return;
        }

        // Update license status
        update_option('multibuilder_license_status', 'inactive');
        
        // Update license data
        $license_data['subscription_status'] = 'cancelled';
        $license_data['cancelled_at'] = current_time('mysql');
        update_option('multibuilder_license_data', $license_data);

        // Send cancellation email
        $this->send_license_email('cancelled', $license_data);

        // Clear cache
        $this->clear_license_cache();
    }

    /**
     * Handle payment failed
     *
     * @since    1.0.0
     * @param    object   $invoice    Stripe invoice object
     */
    private function handle_payment_failed($invoice) {
        $license_data = get_option('multibuilder_license_data', array());

        if (empty($license_data) || $license_data['subscription_id'] !== $invoice->subscription) {
            return;
        }

        // Update license data
        $license_data['payment_failed'] = true;
        $license_data['payment_failed_at'] = current_time('mysql');
        update_option('multibuilder_license_data', $license_data);

        // Send payment failed email
        $this->send_license_email('payment_failed', $license_data);
    }

    /**
     * Validate license filter
     *
     * @since    1.0.0
     * @param    bool     $is_valid    Current validation status
     * @return   bool     Updated validation status
     */
    public function validate_license_filter($is_valid) {
        $license_status = get_option('multibuilder_license_status', 'inactive');
        return $license_status === 'active';
    }

    /**
     * License admin notices
     *
     * @since    1.0.0
     */
    public function license_admin_notices() {
        if (!current_user_can('manage_options')) {
            return;
        }

        $license_status = get_option('multibuilder_license_status', 'inactive');
        $license_data = get_option('multibuilder_license_data', array());

        // Show activation success notice
        if (isset($_GET['payment']) && $_GET['payment'] === 'success') {
            echo '<div class="notice notice-success is-dismissible">';
            echo '<p>' . __('License activated successfully! You now have access to all Pro features.', 'multibuilder') . '</p>';
            echo '</div>';
        }

        // Show payment failed notice
        if (isset($license_data['payment_failed']) && $license_data['payment_failed']) {
            echo '<div class="notice notice-error">';
            echo '<p>' . __('Payment failed for your MultiBuilder Pro subscription. Please update your payment method.', 'multibuilder') . '</p>';
            echo '<p><a href="https://billing.stripe.com/p/login" target="_blank" class="button">' . __('Manage Subscription', 'multibuilder') . '</a></p>';
            echo '</div>';
        }

        // Show subscription ending soon notice
        if ($license_status === 'active' && !empty($license_data['current_period_end'])) {
            $end_time = strtotime($license_data['current_period_end']);
            $days_left = ceil(($end_time - time()) / (24 * 60 * 60));

            if ($days_left <= 7 && $days_left > 0) {
                echo '<div class="notice notice-warning">';
                echo '<p>' . sprintf(__('Your MultiBuilder Pro subscription expires in %d days.', 'multibuilder'), $days_left) . '</p>';
                echo '<p><a href="https://billing.stripe.com/p/login" target="_blank" class="button">' . __('Manage Subscription', 'multibuilder') . '</a></p>';
                echo '</div>';
            }
        }

        // Show inactive license notice on MultiBuilder pages
        if ($license_status !== 'active' && $this->is_multibuilder_page()) {
            echo '<div class="notice notice-info">';
            echo '<p>' . __('You are using the free version of MultiBuilder. Upgrade to Pro for unlimited templates and advanced features.', 'multibuilder') . '</p>';
            echo '<p><a href="' . admin_url('admin.php?page=multibuilder-license') . '" class="button button-primary">' . __('Upgrade to Pro', 'multibuilder') . '</a></p>';
            echo '</div>';
        }
    }

    /**
     * Check for plugin updates
     *
     * @since    1.0.0
     * @param    object   $transient    Update transient
     * @return   object   Modified transient
     */
    public function check_for_updates($transient) {
        if (empty($transient->checked)) {
            return $transient;
        }

        $license_status = get_option('multibuilder_license_status', 'inactive');
        if ($license_status !== 'active') {
            return $transient;
        }

        $plugin_slug = MULTIBUILDER_PLUGIN_BASENAME;
        $plugin_data = get_plugin_data(MULTIBUILDER_PLUGIN_FILE);
        $current_version = $plugin_data['Version'];

        // Check for updates
        $response = $this->make_api_request('updates/check', array(
            'slug' => $plugin_slug,
            'version' => $current_version,
            'license_key' => get_option('multibuilder_license_key', '')
        ));

        if ($response['success'] && version_compare($current_version, $response['data']['new_version'], '<')) {
            $transient->response[$plugin_slug] = (object) array(
                'slug' => dirname($plugin_slug),
                'plugin' => $plugin_slug,
                'new_version' => $response['data']['new_version'],
                'package' => $response['data']['download_url'],
                'url' => 'https://multibuilder.pro'
            );
        }

        return $transient;
    }

    /**
     * Plugin API request
     *
     * @since    1.0.0
     * @param    mixed    $result    Result
     * @param    string   $action    API action
     * @param    object   $args      Arguments
     * @return   mixed    Modified result
     */
    public function plugin_api_request($result, $action, $args) {
        if ($action !== 'plugin_information' || $args->slug !== 'multibuilder-pro') {
            return $result;
        }

        $response = $this->make_api_request('updates/info', array(
            'slug' => $args->slug,
            'license_key' => get_option('multibuilder_license_key', '')
        ));

        if ($response['success']) {
            return (object) $response['data'];
        }

        return $result;
    }

    /**
     * Make API request
     *
     * @since    1.0.0
     * @param    string   $endpoint    API endpoint
     * @param    array    $data        Request data
     * @return   array    API response
     */
    private function make_api_request($endpoint, $data = array()) {
        $url = $this->api_endpoint . $endpoint;

        $response = wp_remote_post($url, array(
            'timeout' => 30,
            'headers' => array(
                'Content-Type' => 'application/json',
                'User-Agent' => 'MultiBuilder Pro/' . MULTIBUILDER_VERSION
            ),
            'body' => json_encode($data)
        ));

        if (is_wp_error($response)) {
            return array(
                'success' => false,
                'message' => $response->get_error_message()
            );
        }

        $body = wp_remote_retrieve_body($response);
        $decoded = json_decode($body, true);

        if (!$decoded) {
            return array(
                'success' => false,
                'message' => __('Invalid API response', 'multibuilder')
            );
        }

        return $decoded;
    }

    /**
     * Generate license key
     *
     * @since    1.0.0
     * @return   string   Generated license key
     */
    private function generate_license_key() {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $key = '';
        
        for ($i = 0; $i < 4; $i++) {
            if ($i > 0) $key .= '-';
            for ($j = 0; $j < 4; $j++) {
                $key .= $chars[rand(0, strlen($chars) - 1)];
            }
        }
        
        return $key;
    }

    /**
     * Validate license key format
     *
     * @since    1.0.0
     * @param    string   $license_key    License key
     * @return   bool     Whether format is valid
     */
    private function is_valid_license_key_format($license_key) {
        return preg_match('/^[A-Z0-9]{4}-[A-Z0-9]{4}-[A-Z0-9]{4}-[A-Z0-9]{4}$/', $license_key);
    }

    /**
     * Get site domain
     *
     * @since    1.0.0
     * @return   string   Site domain
     */
    private function get_site_domain() {
        $domain = parse_url(get_site_url(), PHP_URL_HOST);
        return strtolower($domain);
    }

    /**
     * Send license email
     *
     * @since    1.0.0
     * @param    string   $type           Email type
     * @param    array    $license_data   License data
     */
    private function send_license_email($type, $license_data) {
        $to = $license_data['customer_email'] ?? get_option('admin_email');
        $site_name = get_bloginfo('name');

        switch ($type) {
            case 'activated':
                $subject = sprintf(__('[%s] MultiBuilder Pro License Activated', 'multibuilder'), $site_name);
                $message = sprintf(
                    __("Your MultiBuilder Pro license has been activated successfully!\n\nLicense Key: %s\nDomain: %s\n\nYou now have access to all Pro features.\n\nThank you for your purchase!", 'multibuilder'),
                    $license_data['license_key'],
                    $license_data['domain']
                );
                break;

            case 'cancelled':
                $subject = sprintf(__('[%s] MultiBuilder Pro Subscription Cancelled', 'multibuilder'), $site_name);
                $message = sprintf(
                    __("Your MultiBuilder Pro subscription has been cancelled.\n\nYour Pro features will remain active until the end of your current billing period.\n\nIf you have any questions, please contact our support team.", 'multibuilder')
                );
                break;

            case 'payment_failed':
                $subject = sprintf(__('[%s] MultiBuilder Pro Payment Failed', 'multibuilder'), $site_name);
                $message = sprintf(
                    __("We were unable to process payment for your MultiBuilder Pro subscription.\n\nPlease update your payment method to avoid service interruption.\n\nManage your subscription: https://billing.stripe.com/p/login", 'multibuilder')
                );
                break;

            default:
                return;
        }

        wp_mail($to, $subject, $message);
    }

    /**
     * Check if current page is MultiBuilder page
     *
     * @since    1.0.0
     * @return   bool     Whether current page is MultiBuilder page
     */
    private function is_multibuilder_page() {
        $screen = get_current_screen();
        return $screen && strpos($screen->id, 'multibuilder') !== false;
    }

    /**
     * Clear license cache
     *
     * @since    1.0.0
     */
    private function clear_license_cache() {
        $this->license_cache = array();
        delete_transient('multibuilder_license_check');
    }

    /**
     * Deactivation cleanup
     *
     * @since    1.0.0
     */
    public function deactivation_cleanup() {
        // Clear scheduled cron
        wp_clear_scheduled_hook('multibuilder_license_check_cron');
    }

    /**
     * Get license status
     *
     * @since    1.0.0
     * @return   string   License status
     */
    public function get_license_status() {
        return get_option('multibuilder_license_status', 'inactive');
    }

    /**
     * Get license data
     *
     * @since    1.0.0
     * @return   array    License data
     */
    public function get_license_data() {
        return get_option('multibuilder_license_data', array());
    }

    /**
     * Is pro license active
     *
     * @since    1.0.0
     * @return   bool     Whether pro license is active
     */
    public function is_pro_active() {
        return $this->get_license_status() === 'active';
    }

    /**
     * Get license key
     *
     * @since    1.0.0
     * @return   string   License key
     */
    public function get_license_key() {
        return get_option('multibuilder_license_key', '');
    }

    /**
     * Get days until expiration
     *
     * @since    1.0.0
     * @return   int|null Days until expiration or null if unlimited
     */
    public function get_days_until_expiration() {
        $license_data = $this->get_license_data();
        
        if (empty($license_data['current_period_end'])) {
            return null;
        }

        $end_time = strtotime($license_data['current_period_end']);
        $days = ceil(($end_time - time()) / (24 * 60 * 60));

        return max(0, $days);
    }
}