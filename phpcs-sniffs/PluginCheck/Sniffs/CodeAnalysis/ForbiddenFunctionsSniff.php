<?php
/**
 * ForbiddenFunctionsSniff
 *
 * @package PluginCheck
 */

namespace PluginCheckCS\PluginCheck\Sniffs\CodeAnalysis;

use PHPCSUtils\Utils\MessageHelper;
use WordPressCS\WordPress\AbstractFunctionRestrictionsSniff;

/**
 * Detect dangerous/suspicious function calls.
 *
 * @link https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/
 *
 * @since 2.0.0
 */
final class ForbiddenFunctionsSniff extends AbstractFunctionRestrictionsSniff {

	/**
	 * Groups of functions to restrict.
	 *
	 * @since 2.0.0
	 *
	 * @return array
	 */
	public function getGroups() {
		return array(
			'session_usage'           => array(
				'functions' => array(
					'session_start',
					'session_destroy',
					'session_regenerate_id',
				),
			),
			'user_management'         => array(
				'functions' => array(
					'wp_insert_user',
					'wp_create_user',
					'wp_set_current_user',
					'wp_set_auth_cookie',
					'wp_signon',
					'wp_delete_user',
					'wp_set_password',
					'wp_authenticate',
					'wp_generate_auth_cookie',
					'wp_update_user',
					'register_new_user',
				),
			),
			'dangerous_php_functions' => array(
				'functions' => array(
					'shell_exec',
					'exec',
					'system',
					'popen',
					'pcntl_exec',
					'proc_close',
					'proc_terminate',
					'escapeshellcmd',
					'symlink',
					'highlight_file',
					'show_source',
					'fpassthru',
					'virtual',
					'getmyuid',
					'posix_ctermid',
					'posix_getcwd',
					'posix_getegid',
					'posix_geteuid',
					'posix_getgid',
					'posix_getgrgid',
					'posix_getgrnam',
					'posix_getlogin',
					'posix_getpgid',
					'posix_getpgrp',
					'posix_getpid',
					'posix_getppid',
					'posix_getpwuid',
					'posix_getrlimit',
					'posix_getsid',
					'posix_getuid',
					'posix_isatty',
					'posix_kill',
					'posix_mkfifo',
					'posix_setegid',
					'posix_seteuid',
					'posix_setgid',
					'posix_setpgid',
					'posix_setsid',
					'posix_setuid',
					'posix_times',
					'posix_ttyname',
					'posix_uname',
					'socket_accept',
					'socket_bind',
					'socket_close',
					'socket_connect',
					'socket_create_pair',
					'socket_read',
					'stream_socket_server',
				),
			),
			'dubious_php_functions'   => array(
				'functions' => array(
					'base64_decode',
					'bin2hex',
					'hex2bin',
					'rmdir',
					'unlink',
					'umask',
					'putenv',
				),
			),
			'error_reporting_config'  => array(
				'functions' => array(
					'error_reporting',
				),
			),
			'setlocale_usage'         => array(
				'functions' => array(
					'setlocale',
				),
			),
			'header_exposure'         => array(
				'functions' => array(
					'getallheaders',
				),
			),
		);
	}

	/**
	 * Process a matched token.
	 *
	 * @since 2.0.0
	 *
	 * @param int    $stackPtr        The position of the current token in the stack.
	 * @param string $group_name      The name of the group which was matched.
	 * @param string $matched_content The token content (function name) which was matched in lowercase.
	 *
	 * @return void
	 */
	public function process_matched_token( $stackPtr, $group_name, $matched_content ) {
		$groups = array(
			'session_usage'           => array(
				'message'  => 'Usage of %s() is discouraged. WordPress does not use PHP sessions.',
				'severity' => 5,
				'error'    => false,
			),
			'user_management'         => array(
				'message'  => 'Usage of %s() detected. User creation and authentication functions require careful review.',
				'severity' => 7,
				'error'    => false,
			),
			'dangerous_php_functions' => array(
				'message'  => 'Usage of %s() is prohibited. This function can be used for malicious purposes.',
				'severity' => 7,
				'error'    => true,
			),
			'dubious_php_functions'   => array(
				'message'  => 'Usage of %s() detected. This function may indicate suspicious code patterns.',
				'severity' => 5,
				'error'    => false,
			),
			'error_reporting_config'  => array(
				'message'  => 'Usage of %s() is not permitted. Plugins must not modify PHP error reporting configuration.',
				'severity' => 7,
				'error'    => true,
			),
			'setlocale_usage'         => array(
				'message'  => 'Usage of %s() detected. If used, the locale must be reset to \'C\' afterwards.',
				'severity' => 5,
				'error'    => false,
			),
			'header_exposure'         => array(
				'message'  => 'Usage of %s() detected. This may expose sensitive information like session cookies.',
				'severity' => 5,
				'error'    => false,
			),
		);

		$config = $groups[ $group_name ];

		MessageHelper::addMessage(
			$this->phpcsFile,
			$config['message'],
			$stackPtr,
			$config['error'],
			MessageHelper::stringToErrorcode( $matched_content . 'Found' ),
			array( $this->tokens[ $stackPtr ]['content'] ),
			$config['severity']
		);
	}
}
