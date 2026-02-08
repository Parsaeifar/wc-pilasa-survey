<div class="wrap pilasa-survey-view">
    <h1>نتیجه نظرسنجی سفارش #<?php echo esc_html($order->get_id()); ?></h1>

    <table class="widefat striped">
		<tr>
			<th>رضایت از آخرین خرید</th>
			<td><?php echo esc_html($data['satisfaction']); ?></td>
		</tr>
		<tr>
			<th>توضیحات رضایت</th>
			<td><?php echo nl2br(esc_html($data['satisfaction_comment'])); ?></td>
		</tr>
		<tr>
			<th>کیفیت محصول</th>
			<td><?php echo nl2br(esc_html($data['product_quality'])); ?></td>
		</tr>
		<tr>
			<th>خرید هدیه</th>
			<td><?php echo esc_html($data['gift']); ?></td>
		</tr>
		<tr>
			<th>توضیحات هدیه</th>
			<td><?php echo nl2br(esc_html($data['gift_comment'])); ?></td>
		</tr>
		<tr>
			<th>پیشنهاد یا انتقاد</th>
			<td><?php echo nl2br(esc_html($data['feedback'])); ?></td>
		</tr>
		<tr>
			<th>رضایت از پاسخگویی</th>
			<td><?php echo esc_html($data['support']); ?></td>
		</tr>
		<tr>
			<th>امتیاز کلی</th>
			<td><?php echo esc_html($data['overall_score']); ?></td>
		</tr>

    </table>
</div>
