<?php
namespace PilasaSurvey;

if (!defined('ABSPATH')) exit;

class Survey {

    /**
     * تولید لینک نظرسنجی برای یک سفارش
     *
     * @param int $order_id
     * @return string لینک امن
     */
    public static function get_link($order_id) {
        $survey = \PilasaSurvey\Database::get_by_order($order_id);

        if (!$survey) return '';

        return esc_url( add_query_arg(
            'pilasa_survey',
            $survey->token,
            site_url('/')
        ));
    }
}

// فیلتر برای پلاگین پیامکی
add_filter('pilasa_survey_link', function ($link = '', $order_id = 0) {
    return \PilasaSurvey\Survey::get_link($order_id);
}, 10, 2);
