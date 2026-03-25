<?php
/**
 * Unit tests for RestrictedHookParametersSniff.
 *
 * @package PluginCheck
 */

namespace PluginCheckCS\PluginCheck\Tests\CodeAnalysis;

use PHP_CodeSniffer\Sniffs\Sniff;
use PluginCheckCS\PluginCheck\Sniffs\CodeAnalysis\RestrictedHookParametersSniff;
use PluginCheckCS\PluginCheck\Tests\AbstractSniffUnitTest;

/**
 * Unit tests for RestrictedHookParametersSniff.
 */
final class RestrictedHookParametersUnitTest extends AbstractSniffUnitTest {

	/**
	 * Returns the lines where errors should occur.
	 *
	 * @return array <int line number> => <int number of errors>
	 */
	public function getErrorList() {
		return array(
			4  => 1, // add_filter( 'filesystem_method', ... )
			5  => 1, // add_filter( 'nonce_life', ... )
			6  => 1, // add_filter( 'upload_dir', ... )
			25 => 1, // activate_plugin()
			26 => 1, // activate_plugins()
			27 => 1, // delete_plugins()
			28 => 1, // uninstall_plugin()
			29 => 1, // switch_theme()
			30 => 1, // delete_theme()
		);
	}

	/**
	 * Returns the lines where warnings should occur.
	 *
	 * @return array <int line number> => <int number of warnings>
	 */
	public function getWarningList() {
		return array(
			9  => 1, // add_filter( 'upload_mimes', ... )
			12 => 1, // add_filter( 'plugins_list', ... )
			15 => 1, // add_filter( 'admin_footer_text', ... )
			16 => 1, // add_filter( 'update_footer', ... )
			19 => 1, // add_filter( 'sanitize_file_name', ... )
			20 => 1, // add_filter( 'esc_html', ... )
			21 => 1, // add_filter( 'clean_url', ... )
			22 => 1, // add_filter( 'pre_kses', ... )
		);
	}

	/**
	 * Returns the fully qualified class name (FQCN) of the sniff.
	 *
	 * @return string The fully qualified class name of the sniff.
	 */
	protected function get_sniff_fqcn() {
		return RestrictedHookParametersSniff::class;
	}

	/**
	 * Sets the parameters for the sniff.
	 *
	 * @throws \RuntimeException If unable to set the ruleset parameters required for the test.
	 *
	 * @param Sniff $sniff The sniff being tested.
	 */
	public function set_sniff_parameters( Sniff $sniff ) {
	}
}
