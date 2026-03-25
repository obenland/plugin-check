<?php
/**
 * Class External_Services_Check.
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
 * Check to detect hardcoded references to known CDN and offloading services.
 *
 * @since 2.0.0
 */
class External_Services_Check extends Abstract_File_Check {

	use Amend_Check_Result;
	use Stable_Check;

	/**
	 * Known CDN/offloading service patterns.
	 *
	 * @since 2.0.0
	 * @var array
	 */
	const CDN_PATTERNS = array(
		'code.jquery.com',
		'cdn.jsdelivr.net',
		'cdnjs.cloudflare.com',
		'cdn.rawgit.com',
		'unpkg.com',
		'ajax.googleapis.com',
		'cdn.datatables.net',
		'stackpath.bootstrapcdn.com',
		'maxcdn.bootstrapcdn.com',
		'cdn.tiny.cloud',
		'rawgit.com',
		'raw.githubusercontent.com',
	);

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
		$scannable_files = self::filter_files_by_extensions(
			$files,
			array( 'php', 'js', 'css', 'html', 'htm' )
		);

		$this->look_for_cdn_references( $result, $scannable_files );
	}

	/**
	 * Looks for hardcoded CDN/offloading service references.
	 *
	 * @since 2.0.0
	 *
	 * @param Check_Result $result The check result to amend, including the plugin context to check.
	 * @param array        $files  List of absolute file paths.
	 */
	protected function look_for_cdn_references( Check_Result $result, array $files ) {
		$escaped_patterns = array_map(
			static function ( $domain ) {
				return preg_quote( $domain, '/' );
			},
			self::CDN_PATTERNS
		);

		$pattern = '/(' . implode( '|', $escaped_patterns ) . ')/i';

		$matched_files = self::files_preg_match_all( $pattern, $files );

		if ( empty( $matched_files ) ) {
			return;
		}

		foreach ( $matched_files as $match ) {
			$this->add_result_warning_for_file(
				$result,
				__( '<strong>External CDN reference detected.</strong><br>Loading resources from external CDN services is discouraged. Plugin assets should be bundled with the plugin and enqueued locally.', 'plugin-check' ),
				'cdn_reference_detected',
				$match['file'],
				$match['line'],
				$match['column'],
				'https://developer.wordpress.org/plugins/wordpress-org/common-issues/#serving-resources-from-external-servers-cdn',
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
		return __( 'Detects hardcoded references to external CDN and offloading services.', 'plugin-check' );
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
