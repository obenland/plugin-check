<?php

// Superglobals as first arg to sensitive functions (errors).
get_option( $_POST['key'] ); // Error.
update_option( $_GET['name'], 'value' ); // Error.
do_action( $_REQUEST['action'] ); // Error.
add_action( $_SERVER['hook'], 'callback' ); // Error.
delete_option( $_POST['opt'] ); // Error.
set_transient( $_GET['key'], 'value', 3600 ); // Error.
get_transient( $_REQUEST['key'] ); // Error.
add_filter( $_POST['hook'], 'callback' ); // Error.
add_shortcode( $_GET['tag'], 'callback' ); // Error.
activate_plugin( $_POST['plugin'] ); // Error.
wp_set_current_user( $_GET['user_id'] ); // Error.
wp_set_auth_cookie( $_REQUEST['user_id'] ); // Error.
get_site_option( $_POST['key'] ); // Error.
delete_site_option( $_GET['key'] ); // Error.

// Allowed: safe first argument.
get_option( 'my_option' ); // Good.
update_option( $option_name, 'value' ); // Good.
do_action( 'my_action' ); // Good.
add_action( 'init', 'my_callback' ); // Good.
set_transient( 'my_transient', 'value', 3600 ); // Good.
delete_option( 'my_option' ); // Good.
add_filter( 'the_content', 'my_filter' ); // Good.
add_shortcode( 'my_tag', 'my_callback' ); // Good.

// Allowed: superglobal used in non-sensitive function.
sanitize_text_field( $_POST['key'] ); // Good (not a sensitive function).
