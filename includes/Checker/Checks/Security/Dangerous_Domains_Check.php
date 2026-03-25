<?php
/**
 * Class Dangerous_Domains_Check.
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
 * Check to detect usage of known compromised or dangerous domains.
 *
 * @since 2.0.0
 */
class Dangerous_Domains_Check extends Abstract_File_Check {

	use Amend_Check_Result;
	use Stable_Check;

	/**
	 * Known dangerous domains with their descriptions.
	 *
	 * @since 2.0.0
	 * @var array
	 */
	const DANGEROUS_DOMAINS = array(
		'polyfill.io' => 'A supply chain attack using the polyfill.io domain was discovered. See https://sansec.io/research/polyfill-supply-chain-attack',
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
		$scannable_files = self::filter_files_by_extensions(
			$files,
			array( 'php', 'js', 'css', 'html', 'htm' )
		);

		$this->look_for_dangerous_domains( $result, $scannable_files );
	}

	/**
	 * Looks for references to known dangerous domains and amends the given result with an error if found.
	 *
	 * @since 2.0.0
	 *
	 * @param Check_Result $result The check result to amend, including the plugin context to check.
	 * @param array        $files  List of absolute file paths.
	 */
	protected function look_for_dangerous_domains( Check_Result $result, array $files ) {
		$domain_patterns = array_map(
			static function ( $domain ) {
				return preg_quote( $domain, '/' );
			},
			array_keys( self::DANGEROUS_DOMAINS )
		);

		$pattern = '/(' . implode( '|', $domain_patterns ) . ')/i';

		$matched_files = self::files_preg_match_all( $pattern, $files );

		if ( empty( $matched_files ) ) {
			return;
		}

		foreach ( $matched_files as $match ) {
			$this->add_result_error_for_file(
				$result,
				__( '<strong>Dangerous domain detected.</strong><br>A reference to a known compromised domain was found. This domain has been involved in supply chain attacks and must be removed.', 'plugin-check' ),
				'dangerous_domain_detected',
				$match['file'],
				$match['line'],
				$match['column'],
				'https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/',
				9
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
		return __( 'Detects usage of known compromised or dangerous domains that may indicate supply chain attacks.', 'plugin-check' );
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
