<?php
/**
 * Uninstall Open Bio Links.
 */

declare(strict_types=1);

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('obl_settings');
delete_option('obl_links');
delete_option('obl_version');

global $wpdb;

$wpdb->query('DROP TABLE IF EXISTS ' . $wpdb->prefix . 'obl_clicks'); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
$wpdb->query('DROP TABLE IF EXISTS ' . $wpdb->prefix . 'obl_views'); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
