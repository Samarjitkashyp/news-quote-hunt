<?php
/**
 * News Block Theme functions and definitions.
 *
 * @package News_Block_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sets up theme defaults and registers support for WordPress features.
 */
function news_block_theme_setup() {
	// Make theme available for translation (multilingual support).
	load_theme_textdomain( 'news-block-theme', get_template_directory() . '/languages' );

	// Support core block styles, responsive embeds, and editor styling.
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'news_block_theme_setup' );

/**
 * Enqueue theme stylesheet.
 */
function news_block_theme_enqueue_styles() {
	wp_enqueue_style(
		'news-block-theme-style',
		get_stylesheet_uri(),
		array(),
		filemtime( get_stylesheet_directory() . '/style.css' )
	);

	$js_path = get_stylesheet_directory() . '/assets/js/live-search.js';
	if ( file_exists( $js_path ) ) {
		wp_enqueue_script(
			'news-block-theme-live-search',
			get_stylesheet_directory_uri() . '/assets/js/live-search.js',
			array(),
			filemtime( $js_path ),
			true
		);

		wp_localize_script(
			'news-block-theme-live-search',
			'newsLiveSearch',
			array(
				'restUrl'   => esc_url_raw( rest_url( 'wp/v2/posts' ) ),
				'noResults' => __( 'No matching articles found.', 'news-block-theme' ),
				'searching' => __( 'Searching...', 'news-block-theme' ),
			)
		);
	}

	$menu_js_path = get_stylesheet_directory() . '/assets/js/mobile-menu.js';
	if ( file_exists( $menu_js_path ) ) {
		wp_enqueue_script(
			'news-block-theme-mobile-menu',
			get_stylesheet_directory_uri() . '/assets/js/mobile-menu.js',
			array(),
			filemtime( $menu_js_path ),
			true
		);

		wp_localize_script(
			'news-block-theme-mobile-menu',
			'newsMobileMenu',
			array(
				'followUs'      => __( 'Follow Us', 'news-block-theme' ),
				'toggleSubmenu' => __( 'Toggle submenu', 'news-block-theme' ),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'news_block_theme_enqueue_styles' );

/**
 * Register custom block pattern categories for newsroom layouts.
 */
function news_block_theme_register_pattern_categories() {
	register_block_pattern_category(
		'news-block-theme',
		array(
			'label'       => __( 'Newsroom Sections', 'news-block-theme' ),
			'description' => __( 'Professional news, magazine, and editorial Gutenberg layouts.', 'news-block-theme' ),
		)
	);

	register_block_pattern_category(
		'news-block-theme-headers',
		array(
			'label'       => __( 'Newsroom Headers & Footers', 'news-block-theme' ),
			'description' => __( 'Editorial mastheads, breaking bars, and newsroom footers.', 'news-block-theme' ),
		)
	);
}
add_action( 'init', 'news_block_theme_register_pattern_categories' );
