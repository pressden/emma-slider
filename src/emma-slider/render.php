<?php
/**
 * Front end of the Slider block: Splide markup, with its settings built from the block's attributes.
 *
 * Rendered on the server so the markup can change without invalidating saved blocks.
 *
 * @package EmmaSlider
 *
 * @var array  $attributes Block attributes.
 * @var string $content    The rendered slides.
 */

defined( 'ABSPATH' ) || exit;

if ( '' === trim( $content ) ) {
	return;
}

$emma_slider_type = in_array( $attributes['type'] ?? 'slide', array( 'slide', 'loop', 'fade' ), true ) ? $attributes['type'] : 'slide';

// Fade shows one slide at a time. Smaller screens fall back to the next larger setting.
$emma_slider_per_page = max( 1, (int) ( $attributes['perPage'] ?? 1 ) );
$emma_slider_tablet   = empty( $attributes['perPageTablet'] ) ? $emma_slider_per_page : max( 1, (int) $attributes['perPageTablet'] );
$emma_slider_mobile   = empty( $attributes['perPageMobile'] ) ? $emma_slider_tablet : max( 1, (int) $attributes['perPageMobile'] );
if ( 'fade' === $emma_slider_type ) {
	$emma_slider_per_page = 1;
	$emma_slider_tablet   = 1;
	$emma_slider_mobile   = 1;
}

// The gap between slides comes from the block spacing control: a preset or a CSS length.
$emma_slider_gap = $attributes['style']['spacing']['blockGap'] ?? '';
if ( is_array( $emma_slider_gap ) ) {
	$emma_slider_gap = $emma_slider_gap['left'] ?? '';
}
if ( is_string( $emma_slider_gap ) && str_starts_with( $emma_slider_gap, 'var:preset|spacing|' ) ) {
	$emma_slider_gap = 'var(--wp--preset--spacing--' . substr( $emma_slider_gap, strlen( 'var:preset|spacing|' ) ) . ')';
}
if ( ! is_string( $emma_slider_gap ) || ! preg_match( '/^[a-z0-9.%()\-, ]*$/i', $emma_slider_gap ) ) {
	$emma_slider_gap = '';
}

$emma_slider_autoplay = max( 0, (float) ( $attributes['autoplay'] ?? 0 ) );

$emma_slider_settings = array(
	'type'          => $emma_slider_type,
	'rewind'        => 'loop' !== $emma_slider_type,
	'perPage'       => $emma_slider_per_page,
	'perMove'       => 1,
	'gap'           => '' === $emma_slider_gap ? 0 : $emma_slider_gap,
	'arrows'        => ! empty( $attributes['showArrows'] ),
	'pagination'    => ! empty( $attributes['showDots'] ),
	'breakpoints'   => array(
		781 => array( 'perPage' => $emma_slider_tablet ),
		599 => array( 'perPage' => $emma_slider_mobile ),
	),
	'autoplay'      => $emma_slider_autoplay > 0,
	'interval'      => $emma_slider_autoplay > 0 ? (int) round( $emma_slider_autoplay * 1000 ) : 5000,
	'pauseOnHover'  => true,
	'pauseOnFocus'  => true,
	// People who prefer reduced motion get instant slide changes and no autoplay until they press play.
	'reducedMotion' => array(
		'speed'       => 0,
		'rewindSpeed' => 0,
		'autoplay'    => 'pause',
	),
	'i18n'          => array(
		'prev'       => __( 'Previous slide', 'emma-slider' ),
		'next'       => __( 'Next slide', 'emma-slider' ),
		'first'      => __( 'Go to first slide', 'emma-slider' ),
		'last'       => __( 'Go to last slide', 'emma-slider' ),
		/* translators: %s: slide number. */
		'slideX'     => __( 'Go to slide %s', 'emma-slider' ),
		/* translators: %s: page number. */
		'pageX'      => __( 'Go to page %s', 'emma-slider' ),
		'play'       => __( 'Start autoplay', 'emma-slider' ),
		'pause'      => __( 'Pause autoplay', 'emma-slider' ),
		'carousel'   => __( 'carousel', 'emma-slider' ),
		'select'     => __( 'Select a slide to show', 'emma-slider' ),
		'slide'      => __( 'slide', 'emma-slider' ),
		/* translators: 1: slide number, 2: number of slides. */
		'slideLabel' => __( '%1$s of %2$s', 'emma-slider' ),
	),
);

// Arrows on the slides need no class; beside and below change the layout around the slides.
$emma_slider_arrows_class = '';
if ( ! empty( $attributes['showArrows'] ) && in_array( $attributes['arrowPosition'] ?? '', array( 'beside', 'below' ), true ) ) {
	$emma_slider_arrows_class = ' is-arrows-' . $attributes['arrowPosition'];
}

$emma_slider_label = trim( (string) ( $attributes['label'] ?? '' ) );

$emma_slider_wrapper = get_block_wrapper_attributes(
	array(
		'class'            => 'splide' . $emma_slider_arrows_class,
		'aria-label'       => '' === $emma_slider_label ? __( 'Slideshow', 'emma-slider' ) : $emma_slider_label,
		'data-emma-slider' => wp_json_encode( $emma_slider_settings ),
	)
);
?>
<div <?php echo $emma_slider_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by get_block_wrapper_attributes(). ?>>
	<div class="splide__track">
		<ul class="splide__list">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered blocks. ?>
		</ul>
	</div>
	<?php if ( $emma_slider_autoplay > 0 ) : ?>
		<button class="splide__toggle emma-slider__toggle" type="button">
			<span class="splide__toggle__play"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5v14l11-7z"/></svg></span>
			<span class="splide__toggle__pause"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 5h4v14H7zm6 0h4v14h-4z"/></svg></span>
		</button>
	<?php endif; ?>
</div>
