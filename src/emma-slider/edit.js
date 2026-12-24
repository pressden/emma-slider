import { __ } from '@wordpress/i18n';
import {
	InnerBlocks,
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';

import './editor.scss';

const TEMPLATE = [ [ 'emma/slide' ], [ 'emma/slide' ] ];

/**
 * A whole number of slides, or undefined when the field is cleared.
 *
 * @param {string} value The field's value.
 * @return {number|undefined} The count.
 */
const toCount = ( value ) => parseInt( value, 10 ) || undefined;

export default function Edit( { attributes, setAttributes } ) {
	const {
		type,
		autoplay,
		showArrows,
		arrowPosition,
		showDots,
		perPage,
		perPageTablet,
		perPageMobile,
		label,
	} = attributes;

	// The editor lists the slides one above the other so each one can be edited.
	const blockProps = useBlockProps( { className: 'emma-slider-editor' } );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		allowedBlocks: [ 'emma/slide' ],
		template: TEMPLATE,
		defaultBlock: { name: 'emma/slide' },
		directInsert: true,
		renderAppender: InnerBlocks.ButtonBlockAppender,
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Slides', 'emma-slider' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Movement', 'emma-slider' ) }
						value={ type }
						options={ [
							{
								label: __(
									'Slide, stop at the ends',
									'emma-slider'
								),
								value: 'slide',
							},
							{
								label: __(
									'Slide, loop around',
									'emma-slider'
								),
								value: 'loop',
							},
							{
								label: __( 'Fade', 'emma-slider' ),
								value: 'fade',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { type: value } )
						}
					/>
					{ 'fade' === type ? (
						<p>
							{ __(
								'Fade shows one slide at a time.',
								'emma-slider'
							) }
						</p>
					) : (
						<>
							<TextControl
								__nextHasNoMarginBottom
								type="number"
								__next40pxDefaultSize
								label={ __(
									'Slides at a time',
									'emma-slider'
								) }
								min={ 1 }
								max={ 6 }
								value={ perPage }
								onChange={ ( value ) =>
									setAttributes( {
										perPage: toCount( value ) || 1,
									} )
								}
							/>
							<TextControl
								__nextHasNoMarginBottom
								type="number"
								__next40pxDefaultSize
								label={ __( 'On tablets', 'emma-slider' ) }
								min={ 1 }
								max={ 6 }
								placeholder={ __(
									'Same as above',
									'emma-slider'
								) }
								value={ perPageTablet ?? '' }
								onChange={ ( value ) =>
									setAttributes( {
										perPageTablet: toCount( value ),
									} )
								}
							/>
							<TextControl
								__nextHasNoMarginBottom
								type="number"
								__next40pxDefaultSize
								label={ __( 'On phones', 'emma-slider' ) }
								min={ 1 }
								max={ 6 }
								placeholder={ __(
									'Same as tablets',
									'emma-slider'
								) }
								value={ perPageMobile ?? '' }
								onChange={ ( value ) =>
									setAttributes( {
										perPageMobile: toCount( value ),
									} )
								}
							/>
						</>
					) }
				</PanelBody>
				<PanelBody title={ __( 'Autoplay', 'emma-slider' ) }>
					<TextControl
						__nextHasNoMarginBottom
						type="number"
						__next40pxDefaultSize
						label={ __( 'Seconds per slide', 'emma-slider' ) }
						help={ __(
							'0 turns autoplay off. Visitors get a pause button, and autoplay waits for people who prefer reduced motion.',
							'emma-slider'
						) }
						min={ 0 }
						step={ 0.5 }
						value={ autoplay }
						onChange={ ( value ) =>
							setAttributes( {
								autoplay: Math.max(
									0,
									parseFloat( value ) || 0
								),
							} )
						}
					/>
				</PanelBody>
				<PanelBody title={ __( 'Navigation', 'emma-slider' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Arrows', 'emma-slider' ) }
						checked={ showArrows }
						onChange={ ( value ) =>
							setAttributes( { showArrows: value } )
						}
					/>
					{ showArrows && (
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Arrow position', 'emma-slider' ) }
							help={ __(
								'Beside and below keep the arrows off the slides, for logos and text. Full-width sliders and phones show beside arrows on the slides.',
								'emma-slider'
							) }
							value={ arrowPosition }
							options={ [
								{
									label: __( 'On the slides', 'emma-slider' ),
									value: 'inside',
								},
								{
									label: __(
										'Beside the slides',
										'emma-slider'
									),
									value: 'beside',
								},
								{
									label: __(
										'Below the slides',
										'emma-slider'
									),
									value: 'below',
								},
							] }
							onChange={ ( value ) =>
								setAttributes( { arrowPosition: value } )
							}
						/>
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Dots', 'emma-slider' ) }
						checked={ showDots }
						onChange={ ( value ) =>
							setAttributes( { showDots: value } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Accessibility', 'emma-slider' ) }
					initialOpen={ false }
				>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Slider name', 'emma-slider' ) }
						help={ __(
							'Read out by screen readers, for example "Featured events". Defaults to "Slideshow".',
							'emma-slider'
						) }
						value={ label }
						onChange={ ( value ) =>
							setAttributes( { label: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...innerBlocksProps } />
		</>
	);
}
