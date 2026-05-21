<?php
/**
 * Contract every Leokoo Communities module implements.
 *
 * @package LK\Communities\Core
 */

namespace LK\Communities\Core;

if ( ! defined( 'ABSPATH' ) ) { exit; }

interface ModuleInterface {

    /**
     * Static registration: called once during plugin boot to declare the module
     * to the Plugin registry. Should not hook actions/filters; that's init()'s job.
     */
    public static function register(): void;

    /**
     * Per-request initialisation: register hooks, shortcodes, REST routes, etc.
     */
    public function init(): void;
}