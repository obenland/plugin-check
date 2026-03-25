<?php
/**
 * Class File_Operations_Check.
 *
 * @package plugin-check
 */

namespace WordPress\Plugin_Check\Checker\Checks\Security;

use Exception;
use WordPress\Plugin_Check\Checker\Check_Categories;
use WordPress\Plugin_Check\Checker\Check_Result;
use WordPress\Plugin_Check\Checker\Checks\Abstract_File_Check;
use WordPress\Plugin_Check\Traits\Amend_Check_Result;
use WordPress\Plugin_Check\Traits\Stable_Check;

/**
 * Check to detect potentially dangerous file operations.
 *
 * @since 2.0.0
 */
class File_Operations_Check extends Abstract_File_Check {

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
		return array(
			Check_Categories::CATEGORY_SECURITY,
			Check_Categories::CATEGORY_PLUGIN_REPO,
		);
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

		$this->look_for_file_writing( $result, $php_files );
		$this->look_for_remote_file_reading( $result, $php_files );
	}

	/**
	 * Looks for file writing function usage and amends the given result with a warning if found.
	 *
	 * @since 2.0.0
	 *
	 * @param Check_Result $result    The check result to amend, including the plugin context to check.
	 * @param array        $php_files List of absolute PHP file paths.
	 */
	protected function look_for_file_writing( Check_Result $result, array $php_files ) {
		$pattern = '/\b(fwrite|fputs|file_put_contents|touch)\s*\(/';

		$matched_files = self::files_preg_match_all( $pattern, $php_files );

		if ( empty( $matched_files ) ) {
			return;
		}

		foreach ( $matched_files as $match ) {
			$this->add_result_warning_for_file(
				$result,
				__( '<strong>File writing function detected.</strong><br>Plugins should only write files to the uploads directory. Direct file writing outside of the uploads directory is not permitted.', 'plugin-check' ),
				'file_writing_detected',
				$match['file'],
				$match['line'],
				$match['column'],
				'https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/',
				5
			);
		}
	}

	/**
	 * Looks for remote file reading and amends the given result with a warning if found.
	 *
	 * Detects file_get_contents(), fopen(), readfile() with URL arguments.
	 *
	 * @since 2.0.0
	 *
	 * @param Check_Result $result    The check result to amend, including the plugin context to check.
	 * @param array        $php_files List of absolute PHP file paths.
	 */
	protected function look_for_remote_file_reading( Check_Result $result, array $php_files ) {
		// Match file_get_contents/fopen/readfile with a URL-like string argument.
		$pattern = '/\b(file_get_contents|fopen|readfile)\s*\(\s*[\'"]https?:\/\//';

		$matched_files = self::files_preg_match_all( $pattern, $php_files );

		if ( empty( $matched_files ) ) {
			return;
		}

		foreach ( $matched_files as $match ) {
			$this->add_result_warning_for_file(
				$result,
				__( '<strong>Remote file reading detected.</strong><br>Using PHP file functions to access remote URLs is discouraged. Use the WordPress HTTP API (wp_remote_get, wp_remote_post) instead.', 'plugin-check' ),
				'remote_file_reading_detected',
				$match['file'],
				$match['line'],
				$match['column'],
				'https://developer.wordpress.org/plugins/http-api/',
				5
			);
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
		return __( 'Detects potentially dangerous file operations such as direct file writing and remote file reading using PHP functions.', 'plugin-check' );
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
