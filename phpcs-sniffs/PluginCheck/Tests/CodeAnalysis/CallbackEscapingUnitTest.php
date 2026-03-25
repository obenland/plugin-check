<?php
/**
 * Unit tests for CallbackEscapingSniff.
 *
 * @package PluginCheck
 */

namespace PluginCheckCS\PluginCheck\Tests\CodeAnalysis;

use PHP_CodeSniffer\Sniffs\Sniff;
use PluginCheckCS\PluginCheck\Sniffs\CodeAnalysis\CallbackEscapingSniff;
use PluginCheckCS\PluginCheck\Tests\AbstractSniffUnitTest;

/**
 * Unit tests for CallbackEscapingSniff.
 */
final class CallbackEscapingUnitTest extends AbstractSniffUnitTest {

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
			4  => 1, // add_shortcode( 'my_shortcode', ... )
			5  => 1, // add_shortcode( 'another', ... )
			8  => 1, // add_filter( 'the_content', ... )
			9  => 1, // add_filter( 'the_title', ... )
			10 => 1, // add_filter( 'render_block', ... )
			11 => 1, // add_filter( 'wp_nav_menu', ... )
			12 => 1, // add_filter( 'the_excerpt', ... )
			13 => 1, // add_filter( 'comment_text', ... )
			14 => 1, // add_filter( 'widget_text', ... )
		);
	}

	/**
	 * Returns the fully qualified class name (FQCN) of the sniff.
	 *
	 * @return string The fully qualified class name of the sniff.
	 */
	protected function get_sniff_fqcn() {
		return CallbackEscapingSniff::class;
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
