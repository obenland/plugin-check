<?php
/**
 * Plugin Name: Test Plugin External Services Without Errors
 * Plugin URI: https://github.com/WordPress/plugin-check
 * Description: Some plugin description.
 * Author: WordPress Performance Team
 * Author URI: https://make.wordpress.org/performance/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: test-plugin-external-services-without-errors
 *
 * @package test-plugin-external-services-without-errors
 */

wp_enqueue_script( 'my-script', plugins_url( 'js/my-script.js', __FILE__ ), array(), '1.0', true );
