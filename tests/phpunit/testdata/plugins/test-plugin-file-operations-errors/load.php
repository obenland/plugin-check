<?php
/**
 * Plugin Name: Test Plugin File Operations Errors
 * Plugin URI: https://github.com/WordPress/plugin-check
 * Description: Some plugin description.
 * Author: WordPress Performance Team
 * Author URI: https://make.wordpress.org/performance/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: test-plugin-file-operations-errors
 *
 * @package test-plugin-file-operations-errors
 */

// File writing.
file_put_contents( '/tmp/test.txt', 'data' );

// Remote file reading.
$data = file_get_contents( 'https://example.com/api/data' );
