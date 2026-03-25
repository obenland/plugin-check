<?php
/**
 * Tests for the Freemius_Config_Check class.
 *
 * @package plugin-check
 */

use WordPress\Plugin_Check\Checker\Check_Categories;
use WordPress\Plugin_Check\Checker\Check_Context;
use WordPress\Plugin_Check\Checker\Check_Result;
use WordPress\Plugin_Check\Checker\Checks\Plugin_Repo\Freemius_Config_Check;

class Freemius_Config_Check_Tests extends WP_UnitTestCase {

	public function test_run_with_freemius_config_warnings() {
		$check_context = new Check_Context( UNIT_TESTS_PLUGIN_DIR . 'test-plugin-freemius-config-errors/load.php' );
		$check_result  = new Check_Result( $check_context );

		$check = new Freemius_Config_Check();
		$check->run( $check_result );

		$warnings = $check_result->get_warnings();

		$this->assertNotEmpty( $warnings );
		$this->assertArrayHasKey( 'load.php', $warnings );

		// Should have warnings for both is_premium and is_org_compliant.
		$found_premium   = false;
		$found_compliant = false;
		foreach ( $warnings['load.php'] as $line => $columns ) {
			foreach ( $columns as $column => $column_warnings ) {
				foreach ( $column_warnings as $warning ) {
					if ( 'freemius_premium_not_false' === $warning['code'] ) {
						$found_premium = true;
						$this->assertSame( 5, $warning['severity'] );
					}
					if ( 'freemius_org_compliant_not_true' === $warning['code'] ) {
						$found_compliant = true;
						$this->assertSame( 5, $warning['severity'] );
					}
				}
			}
		}
		$this->assertTrue( $found_premium );
		$this->assertTrue( $found_compliant );
	}

	public function test_run_without_freemius_config_warnings() {
		$check_context = new Check_Context( UNIT_TESTS_PLUGIN_DIR . 'test-plugin-freemius-config-without-errors/load.php' );
		$check_result  = new Check_Result( $check_context );

		$check = new Freemius_Config_Check();
		$check->run( $check_result );

		$warnings = $check_result->get_warnings();

		$this->assertEmpty( $warnings );
		$this->assertSame( 0, $check_result->get_warning_count() );
	}

	public function test_get_categories() {
		$check      = new Freemius_Config_Check();
		$categories = $check->get_categories();

		$this->assertContains( Check_Categories::CATEGORY_PLUGIN_REPO, $categories );
	}
}
