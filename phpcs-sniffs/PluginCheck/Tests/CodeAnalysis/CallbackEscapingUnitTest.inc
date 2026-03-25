<?php

// Shortcode callbacks (warnings).
add_shortcode( 'my_shortcode', 'my_shortcode_callback' ); // Warning.
add_shortcode( 'another', array( $obj, 'render' ) ); // Warning.

// Content filter callbacks (warnings).
add_filter( 'the_content', 'my_content_filter' ); // Warning.
add_filter( 'the_title', 'my_title_filter' ); // Warning.
add_filter( 'render_block', 'my_render_block_filter' ); // Warning.
add_filter( 'wp_nav_menu', 'my_nav_menu_filter' ); // Warning.
add_filter( 'the_excerpt', 'my_excerpt_filter' ); // Warning.
add_filter( 'comment_text', 'my_comment_text_filter' ); // Warning.
add_filter( 'widget_text', 'my_widget_text_filter' ); // Warning.

// Allowed: unrelated hooks.
add_filter( 'some_other_hook', 'my_callback' ); // Good.
add_filter( 'init', 'my_init_callback' ); // Good.
add_filter( 'body_class', 'my_body_class' ); // Good.
add_filter( 'the_posts', 'my_posts_filter' ); // Good.

// Allowed: not a function call (method call).
$obj->add_shortcode( 'my_shortcode', 'my_callback' ); // Good.
$obj->add_filter( 'the_content', 'my_callback' ); // Good.
