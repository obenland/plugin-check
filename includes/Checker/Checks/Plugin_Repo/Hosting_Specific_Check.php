<?php
/**
 * Class Hosting_Specific_Check.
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
 * Check to detect hosting-provider-specific code.
 *
 * @since 2.0.0
 */
class Hosting_Specific_Check extends Abstract_File_Check {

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

		$this->look_for_hosting_constants( $result, $php_files );
	}

	/**
	 * Looks for hosting-provider-specific constants and functions.
	 *
	 * @since 2.0.0
	 *
	 * @param Check_Result $result    The check result to amend, including the plugin context to check.
	 * @param array        $php_files List of absolute PHP file paths.
	 */
	protected function look_for_hosting_constants( Check_Result $result, array $php_files ) {
		$patterns = array(
			'/\bdefined\s*\(\s*[\'"]IS_WPCOM[\'"]\s*\)/'   => 'WordPress.com (IS_WPCOM)',
			'/\bdefined\s*\(\s*[\'"]WPE_APIKEY[\'"]\s*\)/' => 'WP Engine (WPE_APIKEY)',
			'/\bdefined\s*\(\s*[\'"]WPE_ISP[\'"]\s*\)/'    => 'WP Engine (WPE_ISP)',
			'/\bclass_exists\s*\(\s*[\'"]WPE_API[\'"]\s*\)/' => 'WP Engine (WPE_API)',
			'/\bfunction_exists\s*\(\s*[\'"]is_wpe[\'"]\s*\)/' => 'WP Engine (is_wpe)',
			'/\bis_wpe\s*\(/'                              => 'WP Engine (is_wpe())',
		);

		foreach ( $patterns as $pattern => $provider ) {
			$matched_files = self::files_preg_match_all( $pattern, $php_files );

			if ( empty( $matched_files ) ) {
				continue;
			}

			foreach ( $matched_files as $match ) {
				$this->add_result_warning_for_file(
					$result,
					sprintf(
						/* translators: %s: hosting provider identifier */
						__( '<strong>Hosting-specific code detected.</strong><br>Code targeting a specific hosting environment was found: %s. This is acceptable if there are technical reasons to distinguish hosting environments.', 'plugin-check' ),
						$provider
					),
					'hosting_specific_code_detected',
					$match['file'],
					$match['line'],
					$match['column'],
					'https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/',
					3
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
		return __( 'Detects code targeting specific hosting environments.', 'plugin-check' );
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
