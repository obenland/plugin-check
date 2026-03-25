<?php
/**
 * RestrictedHookParametersSniff
 *
 * Based on code from {@link https://github.com/WordPress/WordPress-Coding-Standards}
 * which is licensed under {@link https://opensource.org/licenses/MIT}.
 *
 * @package PluginCheck
 */

namespace PluginCheckCS\PluginCheck\Sniffs\CodeAnalysis;

use PHPCSUtils\Utils\MessageHelper;
use PHPCSUtils\Utils\PassedParameters;
use PHPCSUtils\Utils\TextStrings;
use WordPressCS\WordPress\AbstractFunctionParameterSniff;

/**
 * Detect WordPress hooks/functions called with specific parameter values that indicate policy violations.
 *
 * @since 2.0.0
 */
final class RestrictedHookParametersSniff extends AbstractFunctionParameterSniff {

	/**
	 * The group name for this group of functions.
	 *
	 * @since 2.0.0
	 *
	 * @var string
	 */
	protected $group_name = 'restricted_hook_parameters';

	/**
	 * List of functions to examine.
	 *
	 * @since 2.0.0
	 *
	 * @var array<string, true> Key is function name, value irrelevant.
	 */
	protected $target_functions = array(
		'add_filter'       => true,
		'activate_plugin'  => true,
		'activate_plugins' => true,
		'delete_plugins'   => true,
		'uninstall_plugin' => true,
		'switch_theme'     => true,
		'delete_theme'     => true,
	);

	/**
	 * Plugin/theme management functions that should be flagged regardless of parameters.
	 *
	 * @since 2.0.0
	 *
	 * @var array<string, true>
	 */
	private $plugin_management_functions = array(
		'activate_plugin'  => true,
		'activate_plugins' => true,
		'delete_plugins'   => true,
		'uninstall_plugin' => true,
		'switch_theme'     => true,
		'delete_theme'     => true,
	);

	/**
	 * Restricted hook names grouped by policy.
	 *
	 * @since 2.0.0
	 *
	 * @var array<string, array<string, mixed>>
	 */
	private $restricted_hooks = array(
		'wordpress_settings' => array(
			'hooks'    => array(
				'filesystem_method' => true,
				'nonce_life'        => true,
				'upload_dir'        => true,
			),
			'severity' => 7,
			'type'     => 'error',
			'message'  => "Modifying the '%s' filter is not permitted. Plugins must not change core WordPress settings.",
		),
		'upload_mimes'       => array(
			'hooks'    => array(
				'upload_mimes' => true,
			),
			'severity' => 5,
			'type'     => 'warning',
			'message'  => "Modifying the 'upload_mimes' filter detected. Adding potentially dangerous MIME types requires review.",
		),
		'plugins_list'       => array(
			'hooks'    => array(
				'plugins_list' => true,
			),
			'severity' => 5,
			'type'     => 'warning',
			'message'  => "Modifying the 'plugins_list' filter detected. Altering the visible list of plugins requires review.",
		),
		'admin_footer'       => array(
			'hooks'    => array(
				'admin_footer_text' => true,
				'update_footer'     => true,
			),
			'severity' => 3,
			'type'     => 'warning',
			'message'  => "Modifying the '%s' filter detected. Altering admin footer text should be limited to the plugin's own pages.",
		),
		'escaping_filters'   => array(
			'hooks'    => array(
				'sanitize_file_name'      => true,
				'sanitize_user'           => true,
				'sanitize_key'            => true,
				'sanitize_title'          => true,
				'sanitize_html_class'     => true,
				'sanitize_email'          => true,
				'clean_url'               => true,
				'esc_html'                => true,
				'js_escape'               => true,
				'attribute_escape'        => true,
				'esc_textarea'            => true,
				'esc_xml'                 => true,
				'tag_escape'              => true,
				'pre_kses'                => true,
				'sanitize_text_field'     => true,
				'sanitize_textarea_field' => true,
				'sanitize_mime_type'      => true,
			),
			'severity' => 5,
			'type'     => 'warning',
			'message'  => "Modifying the '%s' escaping/sanitizing filter detected. Altering core escaping behavior can introduce security vulnerabilities.",
		),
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
		// Handle plugin/theme management functions — flag regardless of parameters.
		if ( isset( $this->plugin_management_functions[ $matched_content ] ) ) {
			$error_code = MessageHelper::stringToErrorCode( $matched_content, true );

			$this->phpcsFile->addError(
				'Usage of %s() is not permitted. Plugins must not programmatically manage other plugins or themes.',
				$stackPtr,
				'PluginManagement' . $error_code,
				array( $matched_content )
			);

			return;
		}

		// For add_filter(), check the first parameter against restricted hook lists.
		$first_param = PassedParameters::getParameterFromStack( $parameters, 1, 'hook_name' );

		if ( false === $first_param ) {
			return;
		}

		$hook_name = TextStrings::stripQuotes( $first_param['clean'] );

		foreach ( $this->restricted_hooks as $restriction_group => $config ) {
			if ( ! isset( $config['hooks'][ $hook_name ] ) ) {
				continue;
			}

			MessageHelper::addMessage(
				$this->phpcsFile,
				$config['message'],
				$stackPtr,
				'error' === $config['type'],
				MessageHelper::stringToErrorCode( $restriction_group . '_' . $hook_name, true ),
				array( $hook_name ),
				$config['severity']
			);

			return;
		}
	}
}
