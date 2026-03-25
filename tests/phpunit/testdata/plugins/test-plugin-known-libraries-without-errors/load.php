<?php
/**
 * Plugin Name: Test Plugin Known Libraries Without Errors
 * Plugin URI: https://github.com/WordPress/plugin-check
 * Description: Some plugin description.
 * Author: WordPress Performance Team
 * Author URI: https://make.wordpress.org/performance/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: test-plugin-known-libraries-without-errors
 *
 * @package test-plugin-known-libraries-without-errors
 */

wp_enqueue_script( 'my-custom-script', plugins_url( 'js/custom.js', __FILE__ ), array( 'jquery' ), '1.0', true );
