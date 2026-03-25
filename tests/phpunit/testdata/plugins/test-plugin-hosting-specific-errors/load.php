<?php
/**
 * Plugin Name: Test Plugin Hosting Specific Errors
 * Plugin URI: https://github.com/WordPress/plugin-check
 * Description: Some plugin description.
 * Author: WordPress Performance Team
 * Author URI: https://make.wordpress.org/performance/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: test-plugin-hosting-specific-errors
 *
 * @package test-plugin-hosting-specific-errors
 */

if ( defined( 'IS_WPCOM' ) && IS_WPCOM ) {
	// WordPress.com specific code.
	$is_wpcom = true;
}
