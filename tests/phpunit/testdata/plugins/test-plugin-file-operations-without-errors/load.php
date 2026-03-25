<?php
/**
 * Plugin Name: Test Plugin File Operations Without Errors
 * Plugin URI: https://github.com/WordPress/plugin-check
 * Description: Some plugin description.
 * Author: WordPress Performance Team
 * Author URI: https://make.wordpress.org/performance/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: test-plugin-file-operations-without-errors
 *
 * @package test-plugin-file-operations-without-errors
 */

// Safe local file reading.
$data = file_get_contents( __DIR__ . '/data.json' );

// Using WP HTTP API for remote requests.
$response = wp_remote_get( 'https://example.com/api/data' );
