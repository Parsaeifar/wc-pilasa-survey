<?php
/**
 * Plugin Name: Pil Asa Order Survey
 * Plugin URI: https://pilasa.ir
 * Description: سیستم نظرسنجی سفارشات ووکامرس – نظرسنجی پیل آسا
 * Version: 1.0.0
 * Author: Mohammad Reza Parsaeifar – Pil Asa
 * Author URI: https://pilasa.ir
 * Text Domain: pilasa-survey
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) exit;

define('PILASA_SURVEY_VERSION', '1.0.0');
define('PILASA_SURVEY_PATH', plugin_dir_path(__FILE__));
define('PILASA_SURVEY_URL', plugin_dir_url(__FILE__));

/**
 * Autoload Classes
 */
spl_autoload_register(function ($class) {
    if (strpos($class, 'PilasaSurvey') === false) return;
    $class = str_replace('\\', '/', $class);
    $file  = PILASA_SURVEY_PATH . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

/**
 * Activation / Deactivation
 */
register_activation_hook(__FILE__, function () {
    require_once PILASA_SURVEY_PATH . 'includes/Installer.php';
    PilasaSurvey\Installer::install();
});

register_uninstall_hook(__FILE__, 'pilasa_survey_uninstall');
function pilasa_survey_uninstall() {
    global $wpdb;
    $table = $wpdb->prefix . 'pilasa_surveys';
    $wpdb->query("DROP TABLE IF EXISTS {$table}");
}

/**
 * Init Plugin
 */
add_action('plugins_loaded', function () {

    if (!class_exists('WooCommerce')) return;

    // Load textdomain
    load_plugin_textdomain(
        'pilasa-survey',
        false,
        dirname(plugin_basename(__FILE__)) . '/languages'
    );

    // Core
    require_once PILASA_SURVEY_PATH . 'includes/Database.php';
    require_once PILASA_SURVEY_PATH . 'includes/Survey.php';
    require_once PILASA_SURVEY_PATH . 'includes/Token.php';
    require_once PILASA_SURVEY_PATH . 'includes/PrintView.php';

    // Admin
    if (is_admin()) {
        require_once PILASA_SURVEY_PATH . 'admin/OrdersColumn.php';
        require_once PILASA_SURVEY_PATH . 'admin/BulkActions.php';
        require_once PILASA_SURVEY_PATH . 'admin/SurveyPage.php';
    }

    // Public
    require_once PILASA_SURVEY_PATH . 'public/Router.php';
    require_once PILASA_SURVEY_PATH . 'public/Form.php';
});

/**
 * Assets
 */
add_action('admin_enqueue_scripts', function () {
    wp_enqueue_style(
        'pilasa-survey-admin',
        PILASA_SURVEY_URL . 'assets/css/admin.css',
        [],
        PILASA_SURVEY_VERSION
    );

    wp_enqueue_script(
        'pilasa-survey-admin',
        PILASA_SURVEY_URL . 'assets/js/admin.js',
        ['jquery'],
        PILASA_SURVEY_VERSION,
        true
    );
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'pilasa-survey-front',
        PILASA_SURVEY_URL . 'assets/css/front.css',
        [],
        PILASA_SURVEY_VERSION
    );

    wp_enqueue_script(
        'pilasa-survey-front',
        PILASA_SURVEY_URL . 'assets/js/front.js',
        [],
        PILASA_SURVEY_VERSION,
        true
    );
});
