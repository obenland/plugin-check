<?php
/**
 * Tests for the Known_Libraries_Check class.
 *
 * @package plugin-check
 */

use WordPress\Plugin_Check\Checker\Check_Categories;
use WordPress\Plugin_Check\Checker\Check_Context;
use WordPress\Plugin_Check\Checker\Check_Result;
use WordPress\Plugin_Check\Checker\Checks\Plugin_Repo\Known_Libraries_Check;

class Known_Libraries_Check_Tests extends WP_UnitTestCase {

	public function test_run_with_third_party_library_warnings() {
		$check_context = new Check_Context( UNIT_TESTS_PLUGIN_DIR . 'test-plugin-known-libraries-errors/load.php' );
		$check_result  = new Check_Result( $check_context );

		$check = new Known_Libraries_Check();
		$check->run( $check_result );

		$warnings = $check_result->get_warnings();

		// Verify Bootstrap warning is present.
		$this->assertArrayHasKey( 'js/bootstrap.min.js', $warnings );

		$found_bootstrap = false;
		foreach ( $warnings['js/bootstrap.min.js'] as $line => $columns ) {
			foreach ( $columns as $column => $column_warnings ) {
				foreach ( $column_warnings as $warning ) {
					if ( 'third_party_library_detected' === $warning['code'] ) {
						$found_bootstrap = true;
						$this->assertSame( 3, $warning['severity'] );
					}
				}
			}
		}
		$this->assertTrue( $found_bootstrap );
	}

	public function test_run_without_known_library_warnings() {
		$check_context = new Check_Context( UNIT_TESTS_PLUGIN_DIR . 'test-plugin-known-libraries-without-errors/load.php' );
		$check_result  = new Check_Result( $check_context );

		$check = new Known_Libraries_Check();
		$check->run( $check_result );

		$warnings = $check_result->get_warnings();

		$this->assertEmpty( $warnings );
		$this->assertSame( 0, $check_result->get_warning_count() );
	}

	public function test_get_categories() {
		$check      = new Known_Libraries_Check();
		$categories = $check->get_categories();

		$this->assertContains( Check_Categories::CATEGORY_PLUGIN_REPO, $categories );
	}
}
