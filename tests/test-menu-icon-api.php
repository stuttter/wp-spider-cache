<?php
/**
 * Focused registration check for the WordPress Icons API path.
 */

define( 'ABSPATH', dirname( __DIR__ ) . '/' );

$GLOBALS['wpsp_test'] = array();

function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
	return true;
}

function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
	return true;
}

function do_action( $hook ) {
	return true;
}

function __( $text, $domain = 'default' ) {
	return $text;
}

function plugin_dir_path( $file ) {
	return trailingslashit( dirname( $file ) );
}

function trailingslashit( $value ) {
	return rtrim( $value, '/\\' ) . '/';
}

function wp_is_valid_icon_name( $name ) {
	return true;
}

function wp_register_icon_collection( $slug, $args ) {
	$GLOBALS['wpsp_test']['collection'] = array( $slug, $args );
	return true;
}

function wp_register_icon( $name, $args ) {
	$GLOBALS['wpsp_test']['icon'] = array( $name, $args );
	return true;
}

function wp_get_icon( $name ) {
	return $GLOBALS['wpsp_test']['rendered_icon'] ?? '';
}

require_once dirname( __DIR__ ) . '/wp-spider-cache.php';

$ui = WP_Spider_Cache_UI::init();
$ui->register_icons();

if ( 'wp-spider-cache' !== $GLOBALS['wpsp_test']['collection'][0] ) {
	throw new RuntimeException( 'The icon collection name is incorrect.' );
}

if ( 'wp-spider-cache/spider-cache' !== $GLOBALS['wpsp_test']['icon'][0] ) {
	throw new RuntimeException( 'The icon name is incorrect.' );
}

$icon_file = $GLOBALS['wpsp_test']['icon'][1]['file_path'];
$xml       = simplexml_load_file( $icon_file );
if ( false === $xml || 'svg' !== $xml->getName() || '0 0 24 24' !== (string) $xml['viewBox'] ) {
	throw new RuntimeException( 'The registered icon is not a valid 24 by 24 SVG.' );
}

if ( 'dashicons-editor-code' !== $ui->get_menu_icon() ) {
	throw new RuntimeException( 'An unreadable registered icon did not fall back to the Dashicon.' );
}

$GLOBALS['wpsp_test']['rendered_icon'] = '<svg></svg>';
if ( 'wp-spider-cache/spider-cache' !== $ui->get_menu_icon() ) {
	throw new RuntimeException( 'The registered SVG icon was not selected.' );
}

echo "Menu icon API checks passed.\n";
