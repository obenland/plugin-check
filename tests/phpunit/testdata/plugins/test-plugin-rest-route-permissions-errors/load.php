<?php
/**
 * Plugin Name: Test Plugin REST Route Permissions errors
 * Plugin URI: https://github.com/WordPress/plugin-check
 * Description: Test plugin for the REST Route Permissions check.
 * Requires at least: 6.0
 * Requires PHP: 5.6
 * Version: 1.0.0
 * Author: WordPress Performance Team
 * Author URI: https://make.wordpress.org/performance/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: test-plugin-rest-route-permissions-errors
 *
 * @package test-plugin-rest-route-permissions-errors
 */

// REST route without permission_callback.
register_rest_route( 'myplugin/v1', '/items', array( 'methods' => 'GET', 'callback' => 'my_callback' ) ); // Error.
