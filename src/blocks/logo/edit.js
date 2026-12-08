import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { useEntityProp } from '@wordpress/core-data';

import LogoMark from './mark';

const SIZES = [
	{ label: __( 'Small', 'emdotnet' ), value: '1.1rem' },
	{ label: __( 'Medium', 'emdotnet' ), value: '1.5rem' },
	{ label: __( 'Large', 'emdotnet' ), value: '2rem' },
	{ label: __( 'Extra large', 'emdotnet' ), value: '2.75rem' },
];

export default function Edit( { attributes, setAttributes } ) {
	const { showWordmark, wordmark, markHeight } = attributes;
	const [ siteTitle ] = useEntityProp( 'root', 'site', 'title' );

	const blockProps = useBlockProps( {
		style: { '--em-logo-height': markHeight },
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Logo', 'emdotnet' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Mark size', 'emdotnet' ) }
						value={ markHeight }
						options={ SIZES }
						onChange={ ( value ) =>
							setAttributes( { markHeight: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Show wordmark', 'emdotnet' ) }
						checked={ showWordmark }
						onChange={ ( value ) =>
							setAttributes( { showWordmark: value } )
						}
					/>
					{ showWordmark && (
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Wordmark', 'emdotnet' ) }
							help={ __(
								'Leave empty to use the site title.',
								'emdotnet'
							) }
							value={ wordmark }
							placeholder={ siteTitle }
							onChange={ ( value ) =>
								setAttributes( { wordmark: value } )
							}
						/>
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<span className="wp-block-emdotnet-logo__link">
					<LogoMark />
					{ showWordmark && (
						<span className="wp-block-emdotnet-logo__wordmark">
							{ wordmark || siteTitle }
						</span>
					) }
				</span>
			</div>
		</>
	);
}
