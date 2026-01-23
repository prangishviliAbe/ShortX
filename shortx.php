<?php
/**
 * Plugin Name: ShortX Elementor Addon
 * Description: Custom Elementor Post Content widget with truncation controls.
 * Version: 1.0.1
 * Author: Abe Prangishvili
 * Text Domain: shortx
 * Elementor tested up to: 3.25.0
 * Elementor Pro tested up to: 3.25.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Register ShortX Widget.
 *
 * Include widget file and register widget class.
 *
 * @since 1.0.0
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 * @return void
 */
function register_shortx_widget( $widgets_manager ) {

	require_once( __DIR__ . '/widgets/class-shortx-post-content.php' );

	$widgets_manager->register( new \ShortX_Post_Content() );

}
add_action( 'elementor/widgets/register', 'register_shortx_widget' );
