<?php
/**
 * Class Freemius_Config_Check.
 *
 * @package plugin-check
 */

namespace WordPress\Plugin_Check\Checker\Checks\Plugin_Repo;

use Exception;
use WordPress\Plugin_Check\Checker\Check_Categories;
use WordPress\Plugin_Check\Checker\Check_Result;
use WordPress\Plugin_Check\Checker\Checks\Abstract_File_Check;
use WordPress\Plugin_Check\Traits\Amend_Check_Result;
use WordPress\Plugin_Check\Traits\Stable_Check;

/**
 * Check to detect Freemius configuration issues for WordPress.org plugins.
 *
 * @since 2.0.0
 */
class Freemius_Config_Check extends Abstract_File_Check {

	use Amend_Check_Result;
	use Stable_Check;

	/**
	 * Gets the categories for the check.
	 *
	 * Every check must have at least one category.
	 *
	 * @since 2.0.0
	 *
	 * @return array The categories for the check.
	 */
	public function get_categories() {
		return array( Check_Categories::CATEGORY_PLUGIN_REPO );
	}

	/**
	 * Amends the given result by running the check on the given list of files.
	 *
	 * @since 2.0.0
	 *
	 * @param Check_Result $result The check result to amend, including the plugin context to check.
	 * @param array        $files  List of absolute file paths.
	 *
	 * @throws Exception Thrown when the check fails with a critical error (unrelated to any errors detected as part of
	 *                   the check).
	 */
	protected function check_files( Check_Result $result, array $files ) {
		$php_files = self::filter_files_by_extension( $files, 'php' );

		$this->look_for_freemius_issues( $result, $php_files );
	}

	/**
	 * Looks for Freemius configuration issues and amends the given result with warnings if found.
	 *
	 * @since 2.0.0
	 *
	 * @param Check_Result $result    The check result to amend, including the plugin context to check.
	 * @param array        $php_files List of absolute PHP file paths.
	 */
	protected function look_for_freemius_issues( Check_Result $result, array $php_files ) {
		// Find files containing fs_dynamic_init().
		$init_files = self::files_preg_match_all( '/fs_dynamic_init\s*\(/', $php_files );

		if ( empty( $init_files ) ) {
			return;
		}

		// Get unique file paths from matches.
		$freemius_files = array_unique( array_column( $init_files, 'file' ) );

		// Check for is_premium => true.
		$premium_matches = self::files_preg_match_all( "/'is_premium'\s*=>\s*true/", $freemius_files );

		if ( ! empty( $premium_matches ) ) {
			foreach ( $premium_matches as $match ) {
				$this->add_result_warning_for_file(
					$result,
					__( "Freemius configuration: 'is_premium' should be set to false for WordPress.org plugins.", 'plugin-check' ),
					'freemius_premium_not_false',
					$match['file'],
					$match['line'],
					$match['column'],
					'',
					5
				);
			}
		}

		// Check for is_org_compliant => false.
		$compliant_matches = self::files_preg_match_all( "/'is_org_compliant'\s*=>\s*false/", $freemius_files );

		if ( ! empty( $compliant_matches ) ) {
			foreach ( $compliant_matches as $match ) {
				$this->add_result_warning_for_file(
					$result,
					__( "Freemius configuration: 'is_org_compliant' should be set to true for WordPress.org plugins.", 'plugin-check' ),
					'freemius_org_compliant_not_true',
					$match['file'],
					$match['line'],
					$match['column'],
					'',
					5
				);
			}
		}
	}

	/**
	 * Gets the description for the check.
	 *
	 * Every check must have a short description explaining what the check does.
	 *
	 * @since 2.0.0
	 *
	 * @return string Description.
	 */
	public function get_description(): string {
		return __( 'Detects Freemius configuration issues for WordPress.org plugins.', 'plugin-check' );
	}

	/**
	 * Gets the documentation URL for the check.
	 *
	 * Every check must have a URL with further information about the check.
	 *
	 * @since 2.0.0
	 *
	 * @return string The documentation URL.
	 */
	public function get_documentation_url(): string {
		return __( 'https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/', 'plugin-check' );
	}
}
