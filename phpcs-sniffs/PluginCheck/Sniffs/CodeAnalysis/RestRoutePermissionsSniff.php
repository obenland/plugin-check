<?php
/**
 * RestRoutePermissionsSniff
 *
 * @package PluginCheck
 */

namespace PluginCheckCS\PluginCheck\Sniffs\CodeAnalysis;

use PHPCSUtils\Utils\PassedParameters;
use WordPressCS\WordPress\AbstractFunctionParameterSniff;

/**
 * Detect missing permission_callback in register_rest_route().
 *
 * @since 2.0.0
 */
final class RestRoutePermissionsSniff extends AbstractFunctionParameterSniff {

	/**
	 * The group name for this group of functions.
	 *
	 * @since 2.0.0
	 *
	 * @var string
	 */
	protected $group_name = 'register_rest_route';

	/**
	 * List of functions to examine.
	 *
	 * @since 2.0.0
	 *
	 * @var array<string, true> Key is function name, value irrelevant.
	 */
	protected $target_functions = array(
		'register_rest_route' => true,
	);

	/**
	 * Process the parameters of a matched function.
	 *
	 * @since 2.0.0
	 *
	 * @param int    $stackPtr        The position of the current token in the stack.
	 * @param string $group_name      The name of the group which was matched.
	 * @param string $matched_content The token content (function name) which was matched in lowercase.
	 * @param array  $parameters      Array with information about the parameters.
	 *
	 * @return void
	 */
	public function process_parameters( $stackPtr, $group_name, $matched_content, $parameters ) {
		$third_param = PassedParameters::getParameterFromStack( $parameters, 3, 'args' );

		if ( false !== $third_param && false !== strpos( $third_param['clean'], 'permission_callback' ) ) {
			return;
		}

		$this->phpcsFile->addError(
			'The REST route registered with %s() is missing a permission_callback. All REST routes should have explicit permission checks.',
			$stackPtr,
			'Missing',
			array( $matched_content )
		);
	}
}
