<?php
/**
 * Frosty Fleet theme functions.
 *
 * @package frosty-fleet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup: load the theme stylesheet in the editor too, so posts look the
 * same while writing as they do on the site.
 */
function frosty_fleet_setup() {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'frosty_fleet_setup' );

/**
 * Front-end stylesheet.
 */
function frosty_fleet_enqueue() {
	wp_enqueue_style(
		'frosty-fleet',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'frosty_fleet_enqueue' );

/**
 * "Notice" style for Group and Paragraph blocks: a highlighted box for
 * race-day updates, cancellations and the like.
 */
function frosty_fleet_block_styles() {
	foreach ( array( 'core/group', 'core/paragraph' ) as $block ) {
		register_block_style(
			$block,
			array(
				'name'  => 'ff-notice',
				'label' => __( 'Notice', 'frosty-fleet' ),
			)
		);
	}
}
add_action( 'init', 'frosty_fleet_block_styles' );

/**
 * Pattern category for the theme's patterns.
 */
function frosty_fleet_pattern_categories() {
	register_block_pattern_category(
		'frosty-fleet',
		array( 'label' => __( 'Frosty Fleet', 'frosty-fleet' ) )
	);
}
add_action( 'init', 'frosty_fleet_pattern_categories' );

/**
 * Don't label posts "Uncategorized" on the public site. It adds noise above
 * every title and tells readers nothing. Real categories still show.
 */
function frosty_fleet_hide_default_category( $terms, $post_id, $taxonomy ) {
	if ( 'category' !== $taxonomy || is_admin() || ! is_array( $terms ) ) {
		return $terms;
	}
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return $terms;
	}
	$default = (int) get_option( 'default_category' );
	return array_values(
		array_filter(
			$terms,
			function ( $term ) use ( $default ) {
				return (int) $term->term_id !== $default;
			}
		)
	);
}
add_filter( 'get_the_terms', 'frosty_fleet_hide_default_category', 10, 3 );
