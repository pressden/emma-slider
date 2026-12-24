<?php
/**
 * Front end of the Slide block: one Splide slide holding the slide's blocks.
 *
 * @package EmmaSlider
 *
 * @var string $content The slide's rendered blocks.
 */

defined( 'ABSPATH' ) || exit;
?>
<li <?php echo get_block_wrapper_attributes( array( 'class' => 'splide__slide' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by get_block_wrapper_attributes(). ?>><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered blocks. ?></li>
