<?php

// wordpress_settings group (severity 7, error).
add_filter( 'filesystem_method', '__return_true' ); // Error.
add_filter( 'nonce_life', '__return_true' ); // Error.
add_filter( 'upload_dir', '__return_true' ); // Error.

// upload_mimes group (severity 5, warning).
add_filter( 'upload_mimes', 'my_custom_mimes' ); // Warning.

// plugins_list group (severity 5, warning).
add_filter( 'plugins_list', 'my_custom_list' ); // Warning.

// admin_footer group (severity 3, warning).
add_filter( 'admin_footer_text', 'my_footer_text' ); // Warning.
add_filter( 'update_footer', 'my_update_footer' ); // Warning.

// escaping_filters group (severity 5, warning).
add_filter( 'sanitize_file_name', 'my_sanitize_file_name' ); // Warning.
add_filter( 'esc_html', 'my_esc_html' ); // Warning.
add_filter( 'clean_url', 'my_clean_url' ); // Warning.
add_filter( 'pre_kses', 'my_pre_kses' ); // Warning.

// plugin_management group (severity 7, error).
activate_plugin( 'some-plugin/some-plugin.php' ); // Error.
activate_plugins( array( 'some-plugin/some-plugin.php' ) ); // Error.
delete_plugins( array( 'some-plugin/some-plugin.php' ) ); // Error.
uninstall_plugin( 'some-plugin/some-plugin.php' ); // Error.
switch_theme( 'twentytwentyfive' ); // Error.
delete_theme( 'twentytwentyfive' ); // Error.

// Allowed: unrelated hooks.
add_filter( 'the_content', 'my_content_filter' ); // Good.
add_filter( 'body_class', 'my_body_class' ); // Good.
add_filter( 'the_title', 'my_title_filter' ); // Good.

// Allowed: not a function call (method call).
$obj->add_filter( 'filesystem_method', '__return_true' ); // Good.
