import Splide from '@splidejs/splide';

/** Starts every slider on the page with the settings render.php wrote into it. */
function emmaSliderMount() {
	document
		.querySelectorAll( '.wp-block-emma-slider[data-emma-slider]' )
		.forEach( ( slider ) => {
			if ( slider.classList.contains( 'is-initialized' ) ) {
				return;
			}
			let settings = {};
			try {
				settings = JSON.parse( slider.dataset.emmaSlider );
			} catch {}
			new Splide( slider, settings ).mount();
		} );
}

if ( 'loading' === document.readyState ) {
	document.addEventListener( 'DOMContentLoaded', emmaSliderMount );
} else {
	emmaSliderMount();
}
