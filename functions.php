<?php
/**
 * PrixWeb Theme Functions
 *
 * @package PrixWeb
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PRIXWEB_VERSION', '1.0.0' );
define( 'PRIXWEB_DIR', get_template_directory() );
define( 'PRIXWEB_URI', get_template_directory_uri() );

function prixweb_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	add_editor_style( 'assets/css/editor.css' );

	load_theme_textdomain( 'prixweb', PRIXWEB_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'prixweb_setup' );

function prixweb_enqueue_styles() {
	wp_enqueue_style(
		'prixweb-style',
		get_stylesheet_uri(),
		array(),
		PRIXWEB_VERSION
	);

	if ( file_exists( PRIXWEB_DIR . '/assets/css/custom.css' ) ) {
		wp_enqueue_style(
			'prixweb-custom',
			PRIXWEB_URI . '/assets/css/custom.css',
			array( 'prixweb-style' ),
			PRIXWEB_VERSION
		);
	}
}
add_action( 'wp_enqueue_scripts', 'prixweb_enqueue_styles' );

function prixweb_block_pattern_categories() {
	register_block_pattern_category( 'prixweb', array(
		'label' => __( 'PrixWeb', 'prixweb' ),
	) );
}
add_action( 'init', 'prixweb_block_pattern_categories' );
