<?php
/**
 * Main plugin bootstrap. Singleton.
 *
 * @package LK\Communities\Core
 */

namespace LK\Communities\Core;

if ( ! defined( 'ABSPATH' ) ) { exit; }

final class Plugin {

    private static ?Plugin $instance = null;

    /** @var array<string, ModuleInterface> Registered modules, keyed by id. */
    private array $modules = [];

    public static function instance(): self {
        if ( ! self::$instance ) {
            self::$instance = new self();
            self::$instance->boot();
        }
        return self::$instance;
    }

    private function __construct() {}

    private function boot(): void {
        add_action( 'admin_menu', [ $this, 'register_admin_menu' ], 30 );
        add_filter( 'plugin_action_links_' . plugin_basename( LKC_FILE ), [ $this, 'plugin_action_links' ] );
    }

    /**
     * Register the plugin's top-level admin menu. Communities is its own product,
     * so it always owns its top-level entry regardless of whether other Leokoo
     * plugins (Site Toolkit, etc.) are present. Cross-plugin integration happens
     * at the data layer (shared brand colors, filters) — not menu placement.
     */
    public function register_admin_menu(): void {
        add_menu_page(
            __( 'Leokoo Communities', 'leokoo-communities' ),
            __( 'Communities', 'leokoo-communities' ),
            'manage_options',
            'leokoo-communities',
            [ $this, 'render_placeholder_page' ],
            'dashicons-groups',
            58
        );
    }

    public function render_placeholder_page(): void {
        echo '<div class="wrap">';
        echo '<h1>' . esc_html__( 'Leokoo Communities', 'leokoo-communities' ) . '</h1>';
        echo '<p>' . esc_html__( 'Plugin scaffold active. Settings UI, CPTs and shortcodes will appear in upcoming builds.', 'leokoo-communities' ) . '</p>';
        echo '<p><code>' . esc_html( 'v' . LKC_VERSION ) . '</code>';
        if ( $this->has_lkst() ) {
            echo ' — ' . esc_html__( 'Leokoo Site Toolkit detected (shared brand colors will be picked up automatically).', 'leokoo-communities' );
        }
        echo '</p>';
        echo '</div>';
    }

    public function plugin_action_links( array $links ): array {
        $settings_link = '<a href="' . esc_url( admin_url( 'admin.php?page=leokoo-communities' ) ) . '">' . esc_html__( 'Settings', 'leokoo-communities' ) . '</a>';
        array_unshift( $links, $settings_link );
        return $links;
    }

    /**
     * Detect Leokoo Site Toolkit presence. Used to decide whether to attach under
     * the Leokoo top-level menu or spawn our own.
     */
    public function has_lkst(): bool {
        return class_exists( '\\LK\\SiteToolkit\\Core\\Plugin' );
    }

    public function version(): string {
        return LKC_VERSION;
    }
}