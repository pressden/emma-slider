<?php
/**
 * Plugin Name:       Emma Slider
 * Plugin URI:        https://github.com/pressden/emma-slider
 * Description:       A slider block for the Emma theme: slides of any blocks, with autoplay, arrows, dots and slides per page.
 * Version:           3.0.0
 * Requires at least: 7.2
 * Requires PHP:      8.4
 * Author:            D.S. Webster | Eric Michel
 * Author URI:        https://github.com/pressden
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       emma-slider
 * Update URI:        https://github.com/pressden/emma-slider
 *
 * @package EmmaSlider
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the Slider and Slide blocks from their built block.json files.
 */
function emma_slider_register_blocks() {
	register_block_type( __DIR__ . '/build/emma-slider' );
	register_block_type( __DIR__ . '/build/emma-slide' );
}
add_action( 'init', 'emma_slider_register_blocks' );
