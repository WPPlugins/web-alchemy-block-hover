<?php
/**
 * Plugin Name: Web Alchemy Block Hover
 * Description: Add a gentle, opt-in hover zoom through the native block Styles panel.
 * Version: 1.0.1
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: Web Alchemy
 * Author URI: https://www.webalchemy.online/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: web-alchemy-block-hover
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/pro-comparison.php';

/**
 * Register one non-default preset on the supported core blocks.
 */
function wabh_register_block_styles() {
	foreach ( array( 'core/group', 'core/cover', 'core/image', 'core/media-text' ) as $block ) {
		register_block_style(
			$block,
			array(
				'name'  => 'wabh-hover-zoom',
				'label' => __( 'Hover Zoom', 'web-alchemy-block-hover' ),
			)
		);
	}
}
add_action( 'init', 'wabh_register_block_styles' );

/**
 * Use the shared block assets hook for both the editor canvas and the frontend.
 */
function wabh_enqueue_style() {
	wp_enqueue_style(
		'web-alchemy-block-hover',
		plugins_url( 'assets/hover.css', __FILE__ ),
		array(),
		'1.0.1'
	);
}
add_action( 'enqueue_block_assets', 'wabh_enqueue_style' );
