<?php

// Restricted class usage via `new` (warnings).
$passwords = new WP_Application_Passwords(); // Warning.
$tokens    = new WP_Session_Tokens( 1 ); // Warning.
$upgrader  = new Plugin_Upgrader(); // Warning.
$upgrader  = new Theme_Upgrader(); // Warning.
$upgrader  = new WP_Upgrader(); // Warning.
$ref       = new ReflectionClass( 'Foo' ); // Warning.

// Restricted class usage via static call (warnings).
WP_Application_Passwords::get_user_application_passwords( 1 ); // Warning.
WP_Session_Tokens::get_instance( 1 ); // Warning.
Plugin_Upgrader::some_method(); // Warning.
Theme_Upgrader::some_method(); // Warning.
WP_Upgrader::some_method(); // Warning.
ReflectionClass::export( 'Foo' ); // Warning.

// Restricted class usage via static call with assignment (warnings).
$result = WP_Application_Passwords::create_new_application_password( 1, array() ); // Warning.
$result = ReflectionClass::export( 'Foo' ); // Warning.

// Allowed: unrestricted classes.
$obj  = new stdClass(); // Good.
$obj  = new WP_Query( array() ); // Good.
$obj  = new WP_Error(); // Good.
WP_Query::get_posts(); // Good.

// Allowed: class name in a string.
$class_name = 'WP_Application_Passwords'; // Good.

// Allowed: method call, not class instantiation.
$obj->WP_Application_Passwords(); // Good.
