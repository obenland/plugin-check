<?php
/**
 * InsecureInputUsageSniff
 *
 * @package PluginCheck
 */

namespace PluginCheckCS\PluginCheck\Sniffs\Security;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use PHPCSUtils\Utils\MessageHelper;
use PHPCSUtils\Utils\PassedParameters;

/**
 * Detect superglobal variables used directly as arguments to sensitive WordPress functions.
 *
 * Flags cases like get_option( $_POST['key'] ) or do_action( $_GET['action'] ).
 *
 * @since 2.0.0
 */
final class InsecureInputUsageSniff implements Sniff {

	/**
	 * Superglobal variable names to check for.
	 *
	 * @var array
	 */
	private $superglobals = array(
		'$_POST',
		'$_GET',
		'$_REQUEST',
		'$_SERVER',
	);

	/**
	 * Sensitive functions where the first parameter should not be user input.
	 *
	 * @var array
	 */
	private $sensitive_functions = array(
		'get_option'            => 1,
		'add_option'            => 1,
		'update_option'         => 1,
		'delete_option'         => 1,
		'get_site_option'       => 1,
		'add_site_option'       => 1,
		'update_site_option'    => 1,
		'delete_site_option'    => 1,
		'set_transient'         => 1,
		'get_transient'         => 1,
		'delete_transient'      => 1,
		'set_site_transient'    => 1,
		'get_site_transient'    => 1,
		'delete_site_transient' => 1,
		'do_action'             => 1,
		'add_action'            => 1,
		'add_filter'            => 1,
		'remove_action'         => 1,
		'remove_filter'         => 1,
		'add_shortcode'         => 1,
		'activate_plugin'       => 1,
		'wp_set_current_user'   => 1,
		'wp_set_auth_cookie'    => 1,
	);

	/**
	 * Returns an array of tokens this sniff wants to listen for.
	 *
	 * @since 2.0.0
	 *
	 * @return array
	 */
	public function register() {
		return array( \T_STRING );
	}

	/**
	 * Processes this sniff when one of its tokens is encountered.
	 *
	 * @since 2.0.0
	 *
	 * @param File $phpcsFile The file being scanned.
	 * @param int  $stackPtr  The position of the current token in the stack.
	 *
	 * @return void
	 */
	public function process( File $phpcsFile, $stackPtr ) {
		$tokens        = $phpcsFile->getTokens();
		$function_name = strtolower( $tokens[ $stackPtr ]['content'] );

		if ( ! isset( $this->sensitive_functions[ $function_name ] ) ) {
			return;
		}

		// Check that this is actually a function call, not a function definition.
		$next = $phpcsFile->findNext( \T_WHITESPACE, $stackPtr + 1, null, true );
		if ( false === $next || \T_OPEN_PARENTHESIS !== $tokens[ $next ]['code'] ) {
			return;
		}

		// Get the parameter at the target position.
		$param_position = $this->sensitive_functions[ $function_name ];
		$parameters     = PassedParameters::getParameters( $phpcsFile, $stackPtr );

		if ( empty( $parameters ) ) {
			return;
		}

		$target_param = PassedParameters::getParameterFromStack( $parameters, $param_position, '' );

		if ( false === $target_param || empty( $target_param['clean'] ) ) {
			return;
		}

		// Check if the parameter contains a superglobal reference.
		foreach ( $this->superglobals as $superglobal ) {
			if ( false !== strpos( $target_param['clean'], $superglobal ) ) {
				MessageHelper::addMessage(
					$phpcsFile,
					'User input from %s should not be used directly as a parameter to %s(). This can lead to security vulnerabilities.',
					$stackPtr,
					true,
					'InsecureInputFound',
					array( $superglobal, $tokens[ $stackPtr ]['content'] ),
					7
				);

				return;
			}
		}
	}
}
