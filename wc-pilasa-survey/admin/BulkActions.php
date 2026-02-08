<?php
namespace PilasaSurvey\Admin;

use PilasaSurvey\Database;

if (!defined('ABSPATH')) exit;

class BulkActions {

    public function __construct() {
        add_filter('bulk_actions-edit-shop_order', [$this, 'add_action']);
        add_filter('handle_bulk_actions-edit-shop_order', [$this, 'handle'], 10, 3);
    }

    public function add_action($actions) {
        $actions['pilasa_print_surveys'] = '🖨️ چاپ نتایج نظرسنجی';
        return $actions;
    }

    public function handle($redirect, $action, $order_ids) {
        if ($action !== 'pilasa_print_surveys') return $redirect;

        $ids = implode(',', array_map('intval', $order_ids));
        $url = admin_url('admin.php?page=pilasa-survey-print&orders=' . $ids);

        wp_redirect($url);
        exit;
    }
}

new BulkActions();
