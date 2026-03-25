<?php
/**
 * Unit tests for RestrictedClassesSniff.
 *
 * @package PluginCheck
 */

namespace PluginCheckCS\PluginCheck\Tests\CodeAnalysis;

use PHP_CodeSniffer\Sniffs\Sniff;
use PluginCheckCS\PluginCheck\Sniffs\CodeAnalysis\RestrictedClassesSniff;
use PluginCheckCS\PluginCheck\Tests\AbstractSniffUnitTest;

/**
 * Unit tests for RestrictedClassesSniff.
 */
final class RestrictedClassesUnitTest extends AbstractSniffUnitTest {

	/**
	 * Returns the lines where errors should occur.
	 *
	 * @return array <int line number> => <int number of errors>
	 */
	public function getErrorList() {
		return array();
	}

	/**
	 * Returns the lines where warnings should occur.
	 *
	 * @return array <int line number> => <int number of warnings>
	 */
	public function getWarningList() {
		return array(
			4  => 1, // new WP_Application_Passwords()
			5  => 1, // new WP_Session_Tokens()
			6  => 1, // new Plugin_Upgrader()
			7  => 1, // new Theme_Upgrader()
			8  => 1, // new WP_Upgrader()
			9  => 1, // new ReflectionClass()
			12 => 1, // WP_Application_Passwords::get_user_application_passwords()
			13 => 1, // WP_Session_Tokens::get_instance()
			14 => 1, // Plugin_Upgrader::some_method()
			15 => 1, // Theme_Upgrader::some_method()
			16 => 1, // WP_Upgrader::some_method()
			17 => 1, // ReflectionClass::export()
			20 => 1, // $result = WP_Application_Passwords::create_new_application_password()
			21 => 1, // $result = ReflectionClass::export()
		);
	}

	/**
	 * Returns the fully qualified class name (FQCN) of the sniff.
	 *
	 * @return string The fully qualified class name of the sniff.
	 */
	protected function get_sniff_fqcn() {
		return RestrictedClassesSniff::class;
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
