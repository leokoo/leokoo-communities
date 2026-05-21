<?php
/**
 * Plugin Name:       Leokoo Communities
 * Plugin URI:        https://leokoo.com/communities
 * Description:       Events and groups for community-based organisations — NGOs, churches, fellowships, alumni associations, professional bodies. Configurable labels, smart event cards, fallback images. Integrates with Leokoo Site Toolkit when present.
 * Version:           0.1.0-alpha
 * Author:            Leo Koo
 * Author URI:        https://leokoo.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       leokoo-communities
 * Requires at least: 6.0
 * Requires PHP:      8.0
 *
 * @package LK\Communities
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// Prevent the plugin running twice when WordPress loads two copies from
// different folder names (e.g. leokoo-communities-main/ alongside
// leokoo-communities/). The second copy returns immediately.
if ( defined( 'LKC_VERSION' ) ) { return; }

define( 'LKC_VERSION', '0.1.0-alpha' );
define( 'LKC_FILE', __FILE__ );
define( 'LKC_DIR', plugin_dir_path( __FILE__ ) );
define( 'LKC_URL', plugin_dir_url( __FILE__ ) );

// PSR-4 autoloader for the LK\Communities namespace.
spl_autoload_register( function ( $class ) {
    $prefix = 'LK\\Communities\\';
    if ( strncmp( $prefix, $class, strlen( $prefix ) ) !== 0 ) { return; }
    $relative = substr( $class, strlen( $prefix ) );
    $file     = LKC_DIR . 'src/' . str_replace( '\\', '/', $relative ) . '.php';
    if ( is_readable( $file ) ) { require_once $file; }
} );

add_action( 'plugins_loaded', [ \LK\Communities\Core\Plugin::class, 'instance' ], 5 );