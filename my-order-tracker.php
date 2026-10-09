<?php
/**
 * Plugin Name: My Order Tracker
 * Plugin URI:  https://github.com/your-username/my-order-tracker
 * Description: پلاگین پیشرفته پیگیری سفارشات ووکامرس مبتنی بر REST API و تایم‌لاین گرافیکی.
 * Version:     1.0.0
 * Author:      Your Name
 * Text Domain: my-order-tracker
 */

if (!defined('ABSPATH')) exit;

define('MOT_TRACKER_PATH', plugin_dir_path(__FILE__));
define('MOT_TRACKER_URL', plugin_dir_url(__FILE__));

require_once MOT_TRACKER_PATH . 'includes/class-tracker-api.php';

class MY_Order_Tracker {

    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_shortcode('my_order_tracker', array($this, 'render_shortcode'));
        new MY_Tracker_API();
    }

    public function enqueue_assets() {
        wp_enqueue_style('mot-tracker-css', MOT_TRACKER_URL . 'assets/css/tracker-style.css', array(), '1.0.0');
        wp_enqueue_script('mot-tracker-js', MOT_TRACKER_URL . 'assets/js/tracker-script.js', array(), '1.0.0', true);

        // ارسال آدرس API به فایل JS
        wp_localize_script('mot-tracker-js', 'motSettings', array(
            'apiUrl' => esc_url_raw(rest_url('custom/v1/track-order'))
        ));
    }

    public function render_shortcode() {
        ob_start();
        ?>
        <div class="mot-tracker-container">
            <form id="mot-tracking-form" class="mot-form" action="javascript:void(0);">
                <input type="text" id="track_order_id" placeholder="شناسه سفارش (ID)" required>
                <input type="email" id="track_email" placeholder="ایمیل صورتحساب" required>
                <button type="submit" id="track_btn">پیگیری سفارش</button>
            </form>

            <div id="tracker-loading" style="display:none;" class="mot-msg">در حال دریافت اطلاعات...</div>
            <div id="tracker-error" class="mot-msg error" style="display:none;"></div>

            <div id="tracker-result" style="display:none;" class="mot-result-card">
                <div class="mot-alert">✔ سفارش شما با موفقیت پیدا شد.</div>

                <div class="mot-info-grid">
                    <div><span>شماره سفارش:</span> <strong id="res-order-id">-</strong></div>
                    <div><span>تاریخ ثبت سفارش:</span> <strong id="res-order-date">-</strong></div>
                    <div><span>وضعیت فعلی:</span> <strong id="res-order-status">-</strong></div>
                </div>

                <div class="stepper-wrapper">
                    <div class="stepper-item step-1">
                        <div class="step-counter">✓</div>
                        <div class="step-name">ثبت سفارش</div>
                    </div>
                    <div class="stepper-item step-2">
                        <div class="step-counter">📦</div>
                        <div class="step-name">در حال آماده‌سازی</div>
                    </div>
                    <div class="stepper-item step-3">
                        <div class="step-counter">🚚</div>
                        <div class="step-name">ارسال شده</div>
                    </div>
                    <div class="stepper-item step-4">
                        <div class="step-counter">✓</div>
                        <div class="step-name">تحویل داده شد</div>
                    </div>
                </div>
            </div>
        </div>

<!-- // این بخش جدول بعد از تایم‌لاین قرار می‌گیرد -->
<div id="order-items-wrapper" style="margin-top: 30px;">
    <h4 style="font-size: 16px; margin-bottom: 15px; font-weight: bold;">مشخصات سفارش</h4>
    <table class="mot-items-table">
        <thead>
            <tr>
                <th>محصول</th>
                <th>تعداد</th>
                <th>مجموع</th>
            </tr>
        </thead>
        <tbody id="res-order-items">
            <!-- اقلام با JS اینجا رندر می‌شوند -->
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2"><strong>هزینه حمل و نقل:</strong></td>
                <td id="res-shipping-total">-</td>
            </tr>
            <tr>
                <td colspan="2"><strong>روش پرداخت:</strong></td>
                <td id="res-payment-method">-</td>
            </tr>
            <tr>
                <td colspan="2"><strong>قیمت نهایی:</strong></td>
                <td id="res-grand-total">-</td>
            </tr>
        </tfoot>
    </table>
</div>

        <?php
        return ob_get_clean();
    }
}

new MY_Order_Tracker();