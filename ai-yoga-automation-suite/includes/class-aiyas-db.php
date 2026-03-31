<?php

if (! defined('ABSPATH')) {
    exit;
}

class AIYAS_DB {
    public static function leads_table_name() {
        global $wpdb;
        return $wpdb->prefix . 'aiyas_leads';
    }

    public static function create_tables() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();
        $table_name      = self::leads_table_name();

        $sql = "CREATE TABLE {$table_name} (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(200) NOT NULL,
            email VARCHAR(200) NOT NULL,
            phone VARCHAR(50) DEFAULT '',
            message TEXT,
            source VARCHAR(50) NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'new',
            meta LONGTEXT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            KEY source_idx (source),
            KEY status_idx (status),
            KEY created_at_idx (created_at)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }
}
