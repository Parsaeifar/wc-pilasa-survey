<?php
use PilasaSurvey\Database;

if (!isset($survey) || !$survey) {
    // اگر نظرسنجی موجود نبود، صفحه را متوقف نکن
    // می‌توانیم پیام جایگزین نمایش دهیم یا خالی بگذاریم
    echo "<p>هیچ نظرسنجی موجود نیست.</p>";
    return; // ادامه کد را متوقف می‌کند اما بدون wp_die()
}

$order  = wc_get_order($survey->order_id);

if (!$order) {
    wp_die('سفارش یافت نشد.');
}

$is_operator = is_user_logged_in() && current_user_can('manage_pilasa_surveys');
$is_completed = $survey->status === 'completed';

// ⏳ قفل اپراتور
if ($survey->status === 'in_progress' && !$is_operator) {
    wp_die('این نظرسنجی در حال تکمیل توسط اپراتور است.');
}

if ($is_operator && $survey->status === 'sent') {
    \PilasaSurvey\Database::update_status($survey->id, 'in_progress');
}

// فرم submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$is_completed) {

    check_admin_referer('pilasa_survey_submit');

	$data = [
		'satisfaction'       => sanitize_text_field($_POST['satisfaction'] ?? ''),
		'satisfaction_comment'=> sanitize_textarea_field($_POST['satisfaction_comment'] ?? ''),
		'product_quality'    => sanitize_textarea_field($_POST['product_quality'] ?? ''),
		'gift'               => sanitize_text_field($_POST['gift'] ?? ''),
		'gift_comment'       => sanitize_textarea_field($_POST['gift_comment'] ?? ''),
		'feedback'           => sanitize_textarea_field($_POST['feedback'] ?? ''),
		'support'            => sanitize_text_field($_POST['support'] ?? ''),
		'overall_score'      => sanitize_text_field($_POST['overall_score'] ?? '')
	];


    $score = round(($data['quality'] + $data['support']) / 2);

    Database::update_survey(
        $survey->id,
        $data,
        $score,
        'completed',
        $is_operator ? 'operator' : 'customer',
        $is_operator ? get_current_user_id() : null
    );

    wp_safe_redirect(add_query_arg('done', '1', get_permalink()));
    exit;
}

include PILASA_SURVEY_PATH . 'templates/survey-form.php';
