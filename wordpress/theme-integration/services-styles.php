<?php
/**
 * Include once from the approved Sydney child theme's functions.php.
 * Place the repository stylesheet at css/services.css inside that theme.
 */
defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! is_page( 556 ) ) {
			return;
		}

		$asset = '/css/services.css';
		$path  = get_stylesheet_directory() . $asset;
		if ( is_readable( $path ) ) {
			wp_enqueue_style(
				'baa-services',
				get_stylesheet_directory_uri() . $asset,
				array(),
				(string) filemtime( $path )
			);
		}
	},
	20
);
