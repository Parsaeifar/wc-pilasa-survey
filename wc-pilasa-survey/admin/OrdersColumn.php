<?php
namespace PilasaSurvey\Admin;

use PilasaSurvey\Database;
use PilasaSurvey\Token;

if (!defined('ABSPATH')) exit;

class OrdersColumn {

    public function __construct() {
        add_filter('manage_edit-shop_order_columns', [$this, 'add_column']);
        add_action('manage_shop_order_posts_custom_column', [$this, 'render_column'], 10, 2);
    }

    public function add_column($columns) {
        $columns['pilasa_survey'] = 'نظرسنجی پیل آسا';
        return $columns;
    }

    public function render_column($column, $post_id) {
        if ($column !== 'pilasa_survey') return;

        $order = wc_get_order($post_id);
        if (!$order || $order->get_status() !== 'completed') {
            echo '<span class="pilasa-muted">—</span>';
            return;
        }

        $survey = Database::get_by_order($post_id);

        // اگر هنوز رکورد ساخته نشده
        if (!$survey) {
            $token = Token::generate();
            Database::create($post_id, $order->get_user_id(), $token);

            $url = admin_url('admin.php?page=pilasa-survey&order_id=' . $post_id);
            echo $this->icon('edit', 'شروع نظرسنجی', $url, 'warning');
            return;
        }

        switch ($survey->status) {
            case 'completed':
                echo $this->icon('yes', 'تکمیل شده', '#', 'success disabled');
                echo $this->icon(
                    'visibility',
                    'مشاهده',
                    admin_url('admin.php?page=pilasa-survey-view&order_id=' . $post_id),
                    'info'
                );
                break;

            case 'rejected':
                echo $this->icon('no', 'رد شده', '#', 'danger disabled');
                break;

            default:
                echo $this->icon(
                    'edit',
                    'تکمیل نظرسنجی',
                    admin_url('admin.php?page=pilasa-survey&order_id=' . $post_id),
                    'warning'
                );
        }
    }

    private function icon($dashicon, $title, $url, $class) {
        $disabled = str_contains($class, 'disabled') ? 'onclick="return false;"' : '';
        return sprintf(
            '<a href="%s" class="pilasa-survey-icon %s" title="%s" %s>
                <span class="dashicons dashicons-%s"></span>
            </a>',
            esc_url($url),
            esc_attr($class),
            esc_attr($title),
            $disabled,
            esc_attr($dashicon)
        );
    }
}

new OrdersColumn();
