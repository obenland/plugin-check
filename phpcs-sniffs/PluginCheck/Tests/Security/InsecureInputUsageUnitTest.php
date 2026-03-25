<?php
/**
 * Unit tests for InsecureInputUsageSniff.
 *
 * @package PluginCheck
 */

namespace PluginCheckCS\PluginCheck\Tests\Security;

use PHP_CodeSniffer\Sniffs\Sniff;
use PluginCheckCS\PluginCheck\Sniffs\Security\InsecureInputUsageSniff;
use PluginCheckCS\PluginCheck\Tests\AbstractSniffUnitTest;

/**
 * Unit tests for InsecureInputUsageSniff.
 */
final class InsecureInputUsageUnitTest extends AbstractSniffUnitTest {

	/**
	 * Returns the lines where errors should occur.
	 *
	 * @return array <int line number> => <int number of errors>
	 */
	public function getErrorList() {
		return array(
			4  => 1, // get_option( $_POST['key'] )
			5  => 1, // update_option( $_GET['name'], 'value' )
			6  => 1, // do_action( $_REQUEST['action'] )
			7  => 1, // add_action( $_SERVER['hook'], 'callback' )
			8  => 1, // delete_option( $_POST['opt'] )
			9  => 1, // set_transient( $_GET['key'], 'value', 3600 )
			10 => 1, // get_transient( $_REQUEST['key'] )
			11 => 1, // add_filter( $_POST['hook'], 'callback' )
			12 => 1, // add_shortcode( $_GET['tag'], 'callback' )
			13 => 1, // activate_plugin( $_POST['plugin'] )
			14 => 1, // wp_set_current_user( $_GET['user_id'] )
			15 => 1, // wp_set_auth_cookie( $_REQUEST['user_id'] )
			16 => 1, // get_site_option( $_POST['key'] )
			17 => 1, // delete_site_option( $_GET['key'] )
		);
	}

	/**
	 * Returns the lines where warnings should occur.
	 *
	 * @return array <int line number> => <int number of warnings>
	 */
	public function getWarningList() {
		return array();
	}

	/**
	 * Returns the fully qualified class name (FQCN) of the sniff.
	 *
	 * @return string The fully qualified class name of the sniff.
	 */
	protected function get_sniff_fqcn() {
		return InsecureInputUsageSniff::class;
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
