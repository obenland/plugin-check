<?php
/**
 * CallbackEscapingSniff
 *
 * @package PluginCheck
 */

namespace PluginCheckCS\PluginCheck\Sniffs\CodeAnalysis;

use PHPCSUtils\Utils\MessageHelper;
use PHPCSUtils\Utils\PassedParameters;
use PHPCSUtils\Utils\TextStrings;
use WordPressCS\WordPress\AbstractFunctionParameterSniff;

/**
 * Detect callbacks registered for shortcodes and content filters that need to escape their output.
 *
 * @since 2.0.0
 */
final class CallbackEscapingSniff extends AbstractFunctionParameterSniff {

	/**
	 * The group name for this group of functions.
	 *
	 * @since 2.0.0
	 *
	 * @var string
	 */
	protected $group_name = 'callback_escaping';

	/**
	 * List of functions to examine.
	 *
	 * @since 2.0.0
	 *
	 * @var array<string, true>
	 */
	protected $target_functions = array(
		'add_shortcode' => true,
		'add_filter'    => true,
	);

	/**
	 * Filter hooks whose callbacks return content that must be escaped.
	 *
	 * @since 2.0.0
	 *
	 * @var array
	 */
	private $content_filters = array(
		'the_content',
		'the_title',
		'render_block',
		'wp_nav_menu',
		'the_excerpt',
		'comment_text',
		'widget_text',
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
		if ( 'add_shortcode' === $matched_content ) {
			MessageHelper::addMessage(
				$this->phpcsFile,
				'Shortcode callback registered via %s() must return escaped output. Ensure all dynamic content in the return value is properly escaped.',
				$stackPtr,
				false,
				'ShortcodeCallbackFound',
				array( $matched_content ),
				5
			);
			return;
		}

		// For add_filter, check the first parameter.
		$first_param = PassedParameters::getParameterFromStack( $parameters, 1, 'hook_name' );

		if ( false === $first_param ) {
			return;
		}

		$hook_name = TextStrings::stripQuotes( $first_param['clean'] );

		if ( in_array( $hook_name, $this->content_filters, true ) ) {
			MessageHelper::addMessage(
				$this->phpcsFile,
				'Callback registered for the \'%s\' filter must return escaped output. Ensure all dynamic content is properly escaped.',
				$stackPtr,
				false,
				'ContentFilterCallbackFound',
				array( $hook_name ),
				5
			);
		}
	}
}
