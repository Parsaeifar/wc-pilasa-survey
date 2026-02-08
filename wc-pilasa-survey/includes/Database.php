<?php
namespace PilasaSurvey;

if (!defined('ABSPATH')) exit;

class Database {

    private static function table() {
        global $wpdb;
        return $wpdb->prefix . 'pilasa_surveys';
    }

    public static function get_by_order($order_id) {
        global $wpdb;
        return $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM " . self::table() . " WHERE order_id = %d",
                $order_id
            )
        );
    }

    public static function get_by_token($token) {
        global $wpdb;
        return $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM " . self::table() . " WHERE token = %s",
                $token
            )
        );
    }

    public static function create($order_id, $user_id, $token) {
        global $wpdb;

        return $wpdb->insert(self::table(), [
            'order_id'   => $order_id,
            'user_id'    => $user_id,
            'filled_by'  => 'customer',
            'status'     => 'sent',
            'token'      => $token,
            'data'       => json_encode([]),
            'created_at' => current_time('mysql'),
            'updated_at' => current_time('mysql')
        ]);
    }

    public static function update_survey($id, $data, $score, $status, $filled_by, $operator_id = null) {
        global $wpdb;

        return $wpdb->update(
            self::table(),
            [
                'data'        => json_encode($data, JSON_UNESCAPED_UNICODE),
                'score'       => $score,
                'status'      => $status,
                'filled_by'   => $filled_by,
                'operator_id' => $operator_id,
                'updated_at'  => current_time('mysql')
            ],
            ['id' => $id]
        );
    }

    public static function mark_rejected($id) {
        global $wpdb;
        return $wpdb->update(
            self::table(),
            ['status' => 'rejected'],
            ['id' => $id]
        );
    }
}
