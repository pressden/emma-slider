import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import {
	InnerBlocks,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';

import metadata from './block.json';

const TEMPLATE = [
	[
		'core/paragraph',
		{ placeholder: __( 'Add slide content…', 'emma-slider' ) },
	],
];

function Edit() {
	const innerBlocksProps = useInnerBlocksProps( useBlockProps(), {
		template: TEMPLATE,
	} );
	return <div { ...innerBlocksProps } />;
}

registerBlockType( metadata.name, {
	edit: Edit,
	// Rendered on the server (render.php): only the slide's blocks are saved.
	save: () => <InnerBlocks.Content />,
} );
