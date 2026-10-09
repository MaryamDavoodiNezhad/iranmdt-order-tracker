<?php
if (!defined('ABSPATH')) exit;

/**
 * @method static \WC_Order|false wc_get_order(mixed $the_order = false)
 * @method static string wc_format_datetime(\WC_DateTime $date, string $format = '')
 * @method static string wc_get_order_status_name(string $status)
 */
class MY_Tracker_API {

    public function __construct() {
        add_action('rest_api_init', array($this, 'register_routes'));
    }

    public function register_routes() {
        register_rest_route('custom/v1', '/track-order', array(
            'methods'             => array('GET', 'POST'),
            'callback'            => array($this, 'get_order_status'),
            'permission_callback' => '__return_true',
        ));
    }

    public function get_order_status($request) {
        $order_id      = sanitize_text_field($request->get_param('order_id'));
        $billing_email = sanitize_email($request->get_param('email'));

        if (empty($order_id) || empty($billing_email)) {
            return new WP_Error('missing_params', 'لطفاً تمامی فیلدها را پر کنید.', array('status' => 400));
        }

        if (!function_exists('wc_get_order')) {
            return new WP_Error('wc_missing', 'ووکامرس فعال نیست.', array('status' => 500));
        }

        $order = wc_get_order($order_id);

        if (!$order || strtolower($order->get_billing_email()) !== strtolower($billing_email)) {
            return new WP_Error('not_found', 'سفارشی با این اطلاعات یافت نشد.', array('status' => 404));
        }

        $status = $order->get_status();

        $step_map = array(
            'pending'    => 1,
            'processing' => 2,
            'on-hold'    => 2,
            'completed'  => 4,
        );

        $current_step = isset($step_map[$status]) ? $step_map[$status] : 1;

        // دریافت لیست اقلام سفارش و لینک محصول
        $items = array();
        foreach ($order->get_items() as $item) {
            /** @var WC_Order_Item_Product $item */
            $product   = $item->get_product();
            $permalink = $product ? $product->get_permalink() : '#';

            $items[] = array(
                'name'      => $item->get_name(),
                'permalink' => $permalink,
                'quantity'  => $item->get_quantity(),
                'total'     => wc_price($item->get_total()),
            );
        }

        return array(
            'success'        => true,
            'order_number'   => $order->get_order_number(),
            'date_created'   => function_exists('wc_format_datetime') ? wc_format_datetime($order->get_date_created(), 'Y/m/d') : '',
            'current_status' => function_exists('wc_get_order_status_name') ? wc_get_order_status_name($status) : $status,
            'current_step'   => $current_step,
            'shipping_total' => wc_price($order->get_shipping_total()),
            'grand_total'    => wc_price($order->get_total()),
            'payment_method' => $order->get_payment_method_title(),
            'items'          => $items,
        );
    }
}