<div class="pilasa-survey-card">
    <h2>نظرسنجی رضایت مشتری</h2>

    <div class="pilasa-order-info">
        <span>شماره سفارش: <strong>#<?php echo esc_html($order->get_id()); ?></strong></span>
        <span>نام مشتری: <strong><?php echo esc_html($order->get_billing_first_name()); ?></strong></span>
    </div>

    <?php if (isset($_GET['done'])): ?>
        <div class="pilasa-success">✅ نظرسنجی با موفقیت ثبت شد</div>
    <?php elseif ($is_completed): ?>
        <div class="pilasa-info">این نظرسنجی قبلاً تکمیل شده است.</div>
    <?php else: ?>

    <form method="post">
        <?php wp_nonce_field('pilasa_survey_submit'); ?>

        <!-- سوال ۱ -->
        <label>از آخرین خرید خود از مجموعه ما راضی هستید؟</label>
        <select name="satisfaction" required>
            <option value="">انتخاب کنید</option>
            <option value="yes">بله</option>
            <option value="no">خیر</option>
        </select>
        <textarea name="satisfaction_comment" placeholder="توضیحات"></textarea>

        <!-- سوال ۲ -->
        <label>کیفیت محصول از نظر کیفیت، زیبایی و بسته بندی و ارسال چطور بود؟</label>
        <textarea name="product_quality" placeholder="توضیحات" required></textarea>

        <!-- سوال ۳ -->
        <label>آیا خرید شما بابت هدیه به عزیزانتان بوده؟ آیا مورد پسندشون بود؟ واکنششون چی بود؟</label>
        <select name="gift" required>
            <option value="">انتخاب کنید</option>
            <option value="yes">بله</option>
            <option value="no">خیر</option>
        </select>
        <textarea name="gift_comment" placeholder="توضیحات"></textarea>

        <!-- سوال ۴ -->
        <label>پیشنهاد یا انتقاد خاصی در هر مرحله ای از خرید دارین خوشحال میشیم بدونیم.</label>
        <textarea name="feedback" placeholder="توضیحات"></textarea>

        <!-- سوال ۵ -->
        <label>از نحوه پاسخگویی راضی بودید؟</label>
        <select name="support" required>
            <option value="">انتخاب کنید</option>
            <option value="yes">بله</option>
            <option value="no">خیر</option>
        </select>

        <!-- سوال ۶ -->
        <label>به طور کلی چه امتیازی به این خرید می دهید؟</label>
        <select name="overall_score" required>
            <option value="">انتخاب کنید</option>
            <option value="very_bad">خیلی بد</option>
            <option value="bad">بد</option>
            <option value="good">خوب</option>
            <option value="very_good">خیلی خوب</option>
            <option value="excellent">عالی</option>
        </select>

        <button type="submit" class="pilasa-btn">ثبت نظرسنجی</button>
    </form>

    <?php endif; ?>
</div>
