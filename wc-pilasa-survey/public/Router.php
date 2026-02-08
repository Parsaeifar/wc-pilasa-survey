<?php
namespace PilasaSurvey\PublicArea;

use PilasaSurvey\Database;

if (!defined('ABSPATH')) exit;

class Router {

    public function __construct() {
        add_action('init', [$this, 'handle']);
    }

    public function handle() {

        if (!isset($_GET['pilasa_survey'])) {
            return;
        }

        $token  = sanitize_text_field($_GET['pilasa_survey']);
        $survey = Database::get_by_token($token);

        if (!$survey) {
            wp_die('لینک نظرسنجی نامعتبر است.');
        }

        // ⏳ بررسی انقضای لینک (۱۴ روز)
        $created = strtotime($survey->created_at);
        if (time() - $created > 14 * DAY_IN_SECONDS) {
            wp_die('مهلت تکمیل نظرسنجی به پایان رسیده است.');
        }

        include PILASA_SURVEY_PATH . 'public/Form.php';
        exit;
    }
}

new Router();
