<?php
/**
 * Plugin Name: Test Plugin Freemius Config Errors
 * Plugin URI: https://github.com/WordPress/plugin-check
 * Description: Some plugin description.
 * Author: WordPress Performance Team
 * Author URI: https://make.wordpress.org/performance/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: test-plugin-freemius-config-errors
 *
 * @package test-plugin-freemius-config-errors
 */

// Simulated Freemius init with bad configuration.
fs_dynamic_init( array(
	'id'               => '1234',
	'slug'             => 'my-plugin',
	'type'             => 'plugin',
	'public_key'       => 'pk_abc123',
	'is_premium'       => true,
	'is_org_compliant' => false,
) );
