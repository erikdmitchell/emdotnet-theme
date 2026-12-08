import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';

const ALLOWED_BLOCKS = [ 'emdotnet/skill' ];

const TEMPLATE = [
	[ 'emdotnet/skill', { icon: 'wordpress' } ],
	[ 'emdotnet/skill', { icon: 'php' } ],
	[ 'emdotnet/skill', { icon: 'javascript' } ],
	[ 'emdotnet/skill', { icon: 'typescript' } ],
];

export default function Edit( { attributes, setAttributes } ) {
	const { showLabels } = attributes;

	const blockProps = useBlockProps( { role: 'list' } );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		allowedBlocks: ALLOWED_BLOCKS,
		template: TEMPLATE,
		orientation: 'horizontal',
		templateInsertUpdatesSelection: false,
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'emdotnet' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Show labels', 'emdotnet' ) }
						help={ __(
							'When off, labels are still read by screen readers.',
							'emdotnet'
						) }
						checked={ showLabels }
						onChange={ ( value ) =>
							setAttributes( { showLabels: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...innerBlocksProps } />
		</>
	);
}
