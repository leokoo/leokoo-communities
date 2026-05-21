<?php
/**
 * Uninstall handler — Leokoo Communities.
 *
 * Executed automatically when the user clicks "Delete" in the WordPress admin
 * plugins screen. Removes all plugin-owned data so the database is left clean.
 *
 * This skeleton is intentionally minimal because the alpha scaffold has no
 * persisted data yet. Each future module that adds its own options/meta is
 * responsible for adding cleanup lines below.
 *
 * @package LK\Communities
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// -----------------------------------------------------------------------------
// 1. Plugin-wide options (populate as the settings UI is built out).
// -----------------------------------------------------------------------------
$options = [
    // 'lkc_group_singular_label',
    // 'lkc_group_plural_label',
    // 'lkc_group_slug',
    // 'lkc_event_singular_label',
    // 'lkc_event_plural_label',
    // 'lkc_event_slug',
    // 'lkc_organizer_choices',
    // 'lkc_cta_label_choices',
    // 'lkc_fallback_event_image_id',
    // 'lkc_date_format',
    // 'lkc_default_location_type',
    // 'lkc_active_modules',
];

foreach ( $options as $opt ) {
    delete_option( $opt );
}

global $wpdb;

// -----------------------------------------------------------------------------
// 2. Transients (every cache key the plugin sets lives under the lkc_ prefix).
// -----------------------------------------------------------------------------
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_lkc_%' OR option_name LIKE '_transient_timeout_lkc_%'" );

// -----------------------------------------------------------------------------
// 3. Post meta (populate when ACF field group is finalised).
// -----------------------------------------------------------------------------
// Example for future cleanup:
// $wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE 'lkc_%'" );

// -----------------------------------------------------------------------------
// 4. CPT posts are intentionally NOT deleted on uninstall — the editor's events
//    and groups are their content, not the plugin's. If they want a clean wipe
//    they should delete the posts manually first.
// -----------------------------------------------------------------------------