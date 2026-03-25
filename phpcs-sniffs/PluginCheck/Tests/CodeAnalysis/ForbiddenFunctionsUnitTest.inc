<?php
/*
 * Session usage (warnings).
 */
session_start(); // Warning.
session_destroy(); // Warning.
session_regenerate_id(); // Warning.

/*
 * User management (warnings).
 */
wp_insert_user( array() ); // Warning.
wp_create_user( 'user', 'pass' ); // Warning.
wp_set_current_user( 1 ); // Warning.
wp_set_auth_cookie( 1 ); // Warning.
wp_signon( array() ); // Warning.
wp_delete_user( 1 ); // Warning.
wp_set_password( 'pass', 1 ); // Warning.
wp_authenticate( 'user', 'pass' ); // Warning.
wp_generate_auth_cookie( 1, 0 ); // Warning.
wp_update_user( array() ); // Warning.
register_new_user( 'user', 'user@example.com' ); // Warning.

/*
 * Dangerous PHP functions (errors).
 */
shell_exec( 'ls' ); // Error.
exec( 'ls' ); // Error.
system( 'ls' ); // Error.
popen( 'ls', 'r' ); // Error.
pcntl_exec( '/bin/ls' ); // Error.
proc_close( $proc ); // Error.
proc_terminate( $proc ); // Error.
escapeshellcmd( 'ls' ); // Error.
symlink( '/tmp/a', '/tmp/b' ); // Error.
highlight_file( __FILE__ ); // Error.
show_source( __FILE__ ); // Error.
fpassthru( $handle ); // Error.
virtual( '/index.html' ); // Error.
getmyuid(); // Error.
posix_ctermid(); // Error.
posix_getcwd(); // Error.
posix_getegid(); // Error.
posix_geteuid(); // Error.
posix_getgid(); // Error.
posix_getgrgid( 0 ); // Error.
posix_getgrnam( 'root' ); // Error.
posix_getlogin(); // Error.
posix_getpgid( 0 ); // Error.
posix_getpgrp(); // Error.
posix_getpid(); // Error.
posix_getppid(); // Error.
posix_getpwuid( 0 ); // Error.
posix_getrlimit(); // Error.
posix_getsid( 0 ); // Error.
posix_getuid(); // Error.
posix_isatty( STDOUT ); // Error.
posix_kill( 0, 9 ); // Error.
posix_mkfifo( '/tmp/fifo', 0644 ); // Error.
posix_setegid( 0 ); // Error.
posix_seteuid( 0 ); // Error.
posix_setgid( 0 ); // Error.
posix_setpgid( 0, 0 ); // Error.
posix_setsid(); // Error.
posix_setuid( 0 ); // Error.
posix_times(); // Error.
posix_ttyname( STDOUT ); // Error.
posix_uname(); // Error.
socket_accept( $socket ); // Error.
socket_bind( $socket, '127.0.0.1' ); // Error.
socket_close( $socket ); // Error.
socket_connect( $socket, '127.0.0.1', 80 ); // Error.
socket_create_pair( AF_UNIX, SOCK_STREAM, 0, $sockets ); // Error.
socket_read( $socket, 1024 ); // Error.
stream_socket_server( 'tcp://127.0.0.1:8080' ); // Error.

/*
 * Dubious PHP functions (warnings).
 */
base64_decode( 'dGVzdA==' ); // Warning.
bin2hex( 'test' ); // Warning.
hex2bin( '74657374' ); // Warning.
rmdir( '/tmp/test' ); // Warning.
unlink( '/tmp/test' ); // Warning.
umask( 0022 ); // Warning.
putenv( 'FOO=bar' ); // Warning.

/*
 * Error reporting config (errors).
 */
error_reporting( E_ALL ); // Error.

/*
 * Setlocale usage (warnings).
 */
setlocale( LC_ALL, 'en_US' ); // Warning.

/*
 * Header exposure (warnings).
 */
getallheaders(); // Warning.
