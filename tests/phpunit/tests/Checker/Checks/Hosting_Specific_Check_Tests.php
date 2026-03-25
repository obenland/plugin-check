<?php
/**
 * Tests for the Hosting_Specific_Check class.
 *
 * @package plugin-check
 */

use WordPress\Plugin_Check\Checker\Check_Categories;
use WordPress\Plugin_Check\Checker\Check_Context;
use WordPress\Plugin_Check\Checker\Check_Result;
use WordPress\Plugin_Check\Checker\Checks\Plugin_Repo\Hosting_Specific_Check;

class Hosting_Specific_Check_Tests extends WP_UnitTestCase {

	public function test_run_with_hosting_specific_errors() {
		$check_context = new Check_Context( UNIT_TESTS_PLUGIN_DIR . 'test-plugin-hosting-specific-errors/load.php' );
		$check_result  = new Check_Result( $check_context );

		$check = new Hosting_Specific_Check();
		$check->run( $check_result );

		$warnings = $check_result->get_warnings();

		$this->assertNotEmpty( $warnings );
		$this->assertArrayHasKey( 'load.php', $warnings );

		$found_hosting = false;
		foreach ( $warnings['load.php'] as $line => $columns ) {
			foreach ( $columns as $column => $column_warnings ) {
				foreach ( $column_warnings as $warning ) {
					if ( 'hosting_specific_code_detected' === $warning['code'] ) {
						$found_hosting = true;
					}
				}
			}
		}
		$this->assertTrue( $found_hosting );
	}

	public function test_run_without_hosting_specific_errors() {
		$check_context = new Check_Context( UNIT_TESTS_PLUGIN_DIR . 'test-plugin-hosting-specific-without-errors/load.php' );
		$check_result  = new Check_Result( $check_context );

		$check = new Hosting_Specific_Check();
		$check->run( $check_result );

		$warnings = $check_result->get_warnings();

		$found_hosting = false;
		if ( ! empty( $warnings['load.php'] ) ) {
			foreach ( $warnings['load.php'] as $line => $columns ) {
				foreach ( $columns as $column => $column_warnings ) {
					foreach ( $column_warnings as $warning ) {
						if ( 'hosting_specific_code_detected' === $warning['code'] ) {
							$found_hosting = true;
						}
					}
				}
			}
		}
		$this->assertFalse( $found_hosting );
	}

	public function test_get_categories() {
		$check      = new Hosting_Specific_Check();
		$categories = $check->get_categories();

		$this->assertContains( Check_Categories::CATEGORY_PLUGIN_REPO, $categories );
	}
}
