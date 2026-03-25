<?php
/**
 * Tests for the External_Services_Check class.
 *
 * @package plugin-check
 */

use WordPress\Plugin_Check\Checker\Check_Categories;
use WordPress\Plugin_Check\Checker\Check_Context;
use WordPress\Plugin_Check\Checker\Check_Result;
use WordPress\Plugin_Check\Checker\Checks\Plugin_Repo\External_Services_Check;

class External_Services_Check_Tests extends WP_UnitTestCase {

	public function test_run_with_external_services_errors() {
		$check_context = new Check_Context( UNIT_TESTS_PLUGIN_DIR . 'test-plugin-external-services-errors/load.php' );
		$check_result  = new Check_Result( $check_context );

		$check = new External_Services_Check();
		$check->run( $check_result );

		$warnings = $check_result->get_warnings();

		$this->assertNotEmpty( $warnings );
		$this->assertArrayHasKey( 'load.php', $warnings );

		$found_cdn = false;
		foreach ( $warnings['load.php'] as $line => $columns ) {
			foreach ( $columns as $column => $column_warnings ) {
				foreach ( $column_warnings as $warning ) {
					if ( 'cdn_reference_detected' === $warning['code'] ) {
						$found_cdn = true;
					}
				}
			}
		}
		$this->assertTrue( $found_cdn );
	}

	public function test_run_without_external_services_errors() {
		$check_context = new Check_Context( UNIT_TESTS_PLUGIN_DIR . 'test-plugin-external-services-without-errors/load.php' );
		$check_result  = new Check_Result( $check_context );

		$check = new External_Services_Check();
		$check->run( $check_result );

		$warnings = $check_result->get_warnings();

		$found_cdn = false;
		if ( ! empty( $warnings['load.php'] ) ) {
			foreach ( $warnings['load.php'] as $line => $columns ) {
				foreach ( $columns as $column => $column_warnings ) {
					foreach ( $column_warnings as $warning ) {
						if ( 'cdn_reference_detected' === $warning['code'] ) {
							$found_cdn = true;
						}
					}
				}
			}
		}
		$this->assertFalse( $found_cdn );
	}

	public function test_get_categories() {
		$check      = new External_Services_Check();
		$categories = $check->get_categories();

		$this->assertContains( Check_Categories::CATEGORY_PLUGIN_REPO, $categories );
	}
}
