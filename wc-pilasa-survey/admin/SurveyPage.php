<?php
namespace PilasaSurvey\Admin;

use PilasaSurvey\Database;

if (!defined('ABSPATH')) exit;

class SurveyPage {

    public function __construct() {
        add_action('admin_menu', [$this, 'menu']);
    }

    public function menu() {
        add_submenu_page(
            null,
            'نظرسنجی',
            'نظرسنجی',
            'manage_pilasa_surveys',
            'pilasa-survey',
            [$this, 'render_form']
        );

        add_submenu_page(
            null,
            'مشاهده نظرسنجی',
            'مشاهده نظرسنجی',
            'manage_pilasa_surveys',
            'pilasa-survey-view',
            [$this, 'render_view']
        );
    }

    public function render_form() {
        include PILASA_SURVEY_PATH . 'public/Form.php';
    }

    public function render_view() {
        $order_id = intval($_GET['order_id'] ?? 0);
        $survey = Database::get_by_order($order_id);

        if (!$survey) {
            wp_die('نظرسنجی یافت نشد');
        }

        $data = json_decode($survey->data, true);
        $order = wc_get_order($order_id);

        include PILASA_SURVEY_PATH . 'templates/survey-view.php';
    }
}

new SurveyPage();
