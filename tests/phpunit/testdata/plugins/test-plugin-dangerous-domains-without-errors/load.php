<?php
/**
 * Plugin Name: Test Plugin Dangerous Domains Without Errors
 * Plugin URI: https://github.com/WordPress/plugin-check
 * Description: Some plugin description.
 * Author: WordPress Performance Team
 * Author URI: https://make.wordpress.org/performance/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: test-plugin-dangerous-domains-without-errors
 *
 * @package test-plugin-dangerous-domains-without-errors
 */

// This plugin does not reference any dangerous domains.
wp_enqueue_script( 'safe-script', plugins_url( 'js/safe-script.js', __FILE__ ), array(), '1.0', true );
