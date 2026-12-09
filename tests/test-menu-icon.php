<?php
/**
 * Focused compatibility check for the admin menu icon fallback.
 */

define( 'ABSPATH', dirname( __DIR__ ) . '/' );

function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
	return true;
}

function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
	return true;
}

function do_action( $hook ) {
	return true;
}

require_once dirname( __DIR__ ) . '/wp-spider-cache.php';

$ui = WP_Spider_Cache_UI::init();

if ( 'dashicons-editor-code' !== $ui->get_menu_icon() ) {
	throw new RuntimeException( 'The legacy admin menu icon fallback changed unexpectedly.' );
}

$icon_file = dirname( __DIR__ ) . '/wp-spider-cache/assets/icons/spider-cache.svg';
if ( ! is_readable( $icon_file ) ) {
	throw new RuntimeException( 'The Spider Cache SVG icon is not readable.' );
}

echo "Menu icon compatibility checks passed.\n";
