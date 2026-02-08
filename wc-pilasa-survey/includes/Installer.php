<?php
namespace PilasaSurvey;

if (!defined('ABSPATH')) exit;

class Installer {

    public static function install() {
        self::create_tables();
        self::add_caps();
    }

    private static function create_tables() {
        global $wpdb;

        $table = $wpdb->prefix . 'pilasa_surveys';
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table} (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            order_id BIGINT UNSIGNED NOT NULL,
            user_id BIGINT UNSIGNED NULL,
            filled_by ENUM('customer','operator') NOT NULL,
            operator_id BIGINT UNSIGNED NULL,
            status ENUM('sent','in_progress','completed','rejected') DEFAULT 'sent',
            score TINYINT UNSIGNED NULL,
            data LONGTEXT NOT NULL,
            token VARCHAR(64) NOT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY order_unique (order_id),
            KEY status_idx (status),
            KEY token_idx (token)
        ) {$charset};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    private static function add_caps() {
        $role = get_role('shop_manager');
        if ($role) {
            $role->add_cap('manage_pilasa_surveys');
        }

        $admin = get_role('administrator');
        if ($admin) {
            $admin->add_cap('manage_pilasa_surveys');
        }
    }
}
