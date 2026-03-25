<?php
/**
 * Tests for the Dangerous_Domains_Check class.
 *
 * @package plugin-check
 */

use WordPress\Plugin_Check\Checker\Check_Categories;
use WordPress\Plugin_Check\Checker\Check_Context;
use WordPress\Plugin_Check\Checker\Check_Result;
use WordPress\Plugin_Check\Checker\Checks\Security\Dangerous_Domains_Check;

class Dangerous_Domains_Check_Tests extends WP_UnitTestCase {

	public function test_run_with_dangerous_domain_errors() {
		$check_context = new Check_Context( UNIT_TESTS_PLUGIN_DIR . 'test-plugin-dangerous-domains-errors/load.php' );
		$check_result  = new Check_Result( $check_context );

		$check = new Dangerous_Domains_Check();
		$check->run( $check_result );

		$errors = $check_result->get_errors();

		$this->assertNotEmpty( $errors );
		$this->assertArrayHasKey( 'load.php', $errors );
		$this->assertSame( 1, $check_result->get_error_count() );

		// Verify the error is on line 16 where the polyfill.io reference is.
		$this->assertTrue( isset( $errors['load.php'][16] ) );

		// Find the error code in the line's errors.
		$found_code = false;
		foreach ( $errors['load.php'][16] as $column => $column_errors ) {
			foreach ( $column_errors as $error ) {
				if ( 'dangerous_domain_detected' === $error['code'] ) {
					$found_code = true;
					$this->assertSame( 9, $error['severity'] );
				}
			}
		}
		$this->assertTrue( $found_code );
	}

	public function test_run_without_dangerous_domain_errors() {
		$check_context = new Check_Context( UNIT_TESTS_PLUGIN_DIR . 'test-plugin-dangerous-domains-without-errors/load.php' );
		$check_result  = new Check_Result( $check_context );

		$check = new Dangerous_Domains_Check();
		$check->run( $check_result );

		$errors = $check_result->get_errors();

		$this->assertEmpty( $errors );
		$this->assertSame( 0, $check_result->get_error_count() );
	}

	public function test_get_categories() {
		$check      = new Dangerous_Domains_Check();
		$categories = $check->get_categories();

		$this->assertContains( Check_Categories::CATEGORY_SECURITY, $categories );
		$this->assertContains( Check_Categories::CATEGORY_PLUGIN_REPO, $categories );
	}
}
