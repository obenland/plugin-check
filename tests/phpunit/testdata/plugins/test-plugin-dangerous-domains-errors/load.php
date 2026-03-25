<?php
/**
 * Plugin Name: Test Plugin Dangerous Domains Errors
 * Plugin URI: https://github.com/WordPress/plugin-check
 * Description: Some plugin description.
 * Author: WordPress Performance Team
 * Author URI: https://make.wordpress.org/performance/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: test-plugin-dangerous-domains-errors
 *
 * @package test-plugin-dangerous-domains-errors
 */

// This plugin references a known compromised domain.
wp_enqueue_script( 'polyfill', 'https://cdn.polyfill.io/v3/polyfill.min.js', array(), '3.0', true );
