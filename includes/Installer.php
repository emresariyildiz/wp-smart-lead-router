<?php

namespace Emre\LeadRouter;

final class Installer
{
    public static function activate(): void
    {
        global $wpdb;

        $table = $wpdb->prefix . 'smart_leads';
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            email varchar(190) NOT NULL,
            name varchar(190) NOT NULL DEFAULT '',
            source varchar(120) NOT NULL DEFAULT '',
            payload longtext NOT NULL,
            status varchar(40) NOT NULL DEFAULT 'received',
            created_at datetime NOT NULL,
            PRIMARY KEY  (id),
            KEY email (email),
            KEY status (status)
        ) {$charset};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }
}
