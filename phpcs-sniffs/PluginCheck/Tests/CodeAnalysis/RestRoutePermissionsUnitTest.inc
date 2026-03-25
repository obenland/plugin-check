<?php
register_rest_route( 'myplugin/v1', '/items', array( 'methods' => 'GET', 'callback' => 'my_callback' ) ); // Error - missing permission_callback.
register_rest_route( 'myplugin/v1', '/items' ); // Error - missing args entirely.
register_rest_route( 'myplugin/v1', '/items', array( 'methods' => 'GET', 'callback' => 'my_callback', 'permission_callback' => '__return_true' ) ); // Good.
register_rest_route( 'myplugin/v1', '/items', array(
	'methods'             => 'GET',
	'callback'            => 'my_callback',
	'permission_callback' => function() { return current_user_can( 'edit_posts' ); },
) ); // Good.

class TestClass {
	public function register_rest_route() {
	}
}

$obj = new TestClass();
$obj->register_rest_route(); // Good - method call, not function call.
