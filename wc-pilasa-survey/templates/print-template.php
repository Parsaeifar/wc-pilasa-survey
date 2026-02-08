<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>چاپ نظرسنجی‌ها</title>
    <link rel="stylesheet" href="<?php echo PILASA_SURVEY_URL; ?>assets/css/print.css">
</head>
<body>

<?php foreach ($orders as $order_id): 
    $survey = \PilasaSurvey\Database::get_by_order($order_id);
    if (!$survey) continue;

    $order = wc_get_order($order_id);
    $data = json_decode($survey->data, true);
?>
<div class="print-card">
    <h3>نظرسنجی سفارش #<?php echo $order_id; ?></h3>
    <p>مشتری: <?php echo esc_html($order->get_formatted_billing_full_name()); ?></p>
    <p>موبایل: <?php echo esc_html($order->get_billing_phone()); ?></p>
    <p>کیفیت: <?php echo $data['quality']; ?>/5</p>
    <p>پشتیبانی: <?php echo $data['support']; ?>/5</p>
    <p>امتیاز نهایی: <?php echo $survey->score; ?>/5</p>
    <p>نظر: <?php echo esc_html($data['comment']); ?></p>
</div>
<?php endforeach; ?>

<script>window.print();</script>
</body>
</html>
