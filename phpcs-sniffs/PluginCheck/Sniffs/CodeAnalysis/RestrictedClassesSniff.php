<?php
/**
 * RestrictedClassesSniff
 *
 * @package PluginCheck
 */

namespace PluginCheckCS\PluginCheck\Sniffs\CodeAnalysis;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use PHPCSUtils\Utils\MessageHelper;

/**
 * Detect usage of restricted WordPress classes that require careful review.
 *
 * @since 2.0.0
 */
final class RestrictedClassesSniff implements Sniff {

	/**
	 * Restricted classes and their associated messages and severity.
	 *
	 * @var array
	 */
	private $restricted_classes = array(
		'WP_Application_Passwords' => array(
			'message'  => 'Usage of %s detected. Application password management requires careful security review.',
			'severity' => 7,
			'error'    => false,
		),
		'WP_Session_Tokens'        => array(
			'message'  => 'Usage of %s detected. Session token access can be a security risk if tokens are mishandled or sent externally.',
			'severity' => 7,
			'error'    => false,
		),
		'Plugin_Upgrader'          => array(
			'message'  => 'Usage of %s detected. Plugin upgrade/installation management is not permitted.',
			'severity' => 7,
			'error'    => false,
		),
		'Theme_Upgrader'           => array(
			'message'  => 'Usage of %s detected. Theme upgrade/installation management is not permitted.',
			'severity' => 7,
			'error'    => false,
		),
		'WP_Upgrader'              => array(
			'message'  => 'Usage of %s detected. Upgrade management is not permitted.',
			'severity' => 7,
			'error'    => false,
		),
		'ReflectionClass'          => array(
			'message'  => 'Usage of %s detected. Reflection can be used to bypass access controls and requires review.',
			'severity' => 5,
			'error'    => false,
		),
	);

	/**
	 * Returns an array of tokens this sniff wants to listen for.
	 *
	 * @since 2.0.0
	 *
	 * @return array
	 */
	public function register() {
		return array(
			\T_DOUBLE_COLON,
			\T_NEW,
		);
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
		$tokens = $phpcsFile->getTokens();

		if ( \T_NEW === $tokens[ $stackPtr ]['code'] ) {
			// Look at the next non-whitespace token for the class name.
			$next = $phpcsFile->findNext( \T_WHITESPACE, $stackPtr + 1, null, true );
			if ( false === $next || \T_STRING !== $tokens[ $next ]['code'] ) {
				return;
			}
			$class_name = $tokens[ $next ]['content'];
		} elseif ( \T_DOUBLE_COLON === $tokens[ $stackPtr ]['code'] ) {
			// Look at the previous non-whitespace token for the class name.
			$prev = $phpcsFile->findPrevious( \T_WHITESPACE, $stackPtr - 1, null, true );
			if ( false === $prev || \T_STRING !== $tokens[ $prev ]['code'] ) {
				return;
			}
			$class_name = $tokens[ $prev ]['content'];
		}

		if ( ! isset( $this->restricted_classes[ $class_name ] ) ) {
			return;
		}

		$config     = $this->restricted_classes[ $class_name ];
		$error_code = MessageHelper::stringToErrorCode( $class_name . 'Found' );

		MessageHelper::addMessage(
			$phpcsFile,
			$config['message'],
			$stackPtr,
			$config['error'],
			$error_code,
			array( $class_name ),
			$config['severity']
		);
	}
}
