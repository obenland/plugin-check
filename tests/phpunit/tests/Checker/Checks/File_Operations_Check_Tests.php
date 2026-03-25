<?php
/**
 * Tests for the File_Operations_Check class.
 *
 * @package plugin-check
 */

use WordPress\Plugin_Check\Checker\Check_Categories;
use WordPress\Plugin_Check\Checker\Check_Context;
use WordPress\Plugin_Check\Checker\Check_Result;
use WordPress\Plugin_Check\Checker\Checks\Security\File_Operations_Check;

class File_Operations_Check_Tests extends WP_UnitTestCase {

	public function test_run_with_file_operations_errors() {
		$check_context = new Check_Context( UNIT_TESTS_PLUGIN_DIR . 'test-plugin-file-operations-errors/load.php' );
		$check_result  = new Check_Result( $check_context );

		$check = new File_Operations_Check();
		$check->run( $check_result );

		$warnings = $check_result->get_warnings();

		$this->assertNotEmpty( $warnings );
		$this->assertArrayHasKey( 'load.php', $warnings );

		// Should detect file_put_contents on line 16.
		$found_writing = false;
		foreach ( $warnings['load.php'] as $line => $columns ) {
			foreach ( $columns as $column => $column_warnings ) {
				foreach ( $column_warnings as $warning ) {
					if ( 'file_writing_detected' === $warning['code'] ) {
						$found_writing = true;
					}
				}
			}
		}
		$this->assertTrue( $found_writing );

		// Should detect remote file_get_contents on line 19.
		$found_remote = false;
		foreach ( $warnings['load.php'] as $line => $columns ) {
			foreach ( $columns as $column => $column_warnings ) {
				foreach ( $column_warnings as $warning ) {
					if ( 'remote_file_reading_detected' === $warning['code'] ) {
						$found_remote = true;
					}
				}
			}
		}
		$this->assertTrue( $found_remote );
	}

	public function test_run_without_file_operations_errors() {
		$check_context = new Check_Context( UNIT_TESTS_PLUGIN_DIR . 'test-plugin-file-operations-without-errors/load.php' );
		$check_result  = new Check_Result( $check_context );

		$check = new File_Operations_Check();
		$check->run( $check_result );

		$warnings = $check_result->get_warnings();

		// Should not flag local file_get_contents or wp_remote_get.
		$found_writing = false;
		$found_remote  = false;
		if ( ! empty( $warnings['load.php'] ) ) {
			foreach ( $warnings['load.php'] as $line => $columns ) {
				foreach ( $columns as $column => $column_warnings ) {
					foreach ( $column_warnings as $warning ) {
						if ( 'file_writing_detected' === $warning['code'] ) {
							$found_writing = true;
						}
						if ( 'remote_file_reading_detected' === $warning['code'] ) {
							$found_remote = true;
						}
					}
				}
			}
		}
		$this->assertFalse( $found_writing );
		$this->assertFalse( $found_remote );
	}

	public function test_get_categories() {
		$check      = new File_Operations_Check();
		$categories = $check->get_categories();

		$this->assertContains( Check_Categories::CATEGORY_SECURITY, $categories );
		$this->assertContains( Check_Categories::CATEGORY_PLUGIN_REPO, $categories );
	}
}
