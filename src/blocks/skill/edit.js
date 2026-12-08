import { __ } from '@wordpress/i18n';
import {
	BlockControls,
	InspectorControls,
	MediaReplaceFlow,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	ComboboxControl,
	PanelBody,
	Placeholder,
} from '@wordpress/components';

import { icons, iconOptions, SkillIcon } from './icons';

function IconPicker( { value, onChange, hideLabel = false } ) {
	return (
		<ComboboxControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ __( 'Logo', 'emdotnet' ) }
			hideLabelFromVision={ hideLabel }
			placeholder={ __( 'Search: PHP, TypeScript, React…', 'emdotnet' ) }
			value={ value }
			options={ iconOptions }
			onChange={ ( next ) => onChange( next || '' ) }
		/>
	);
}

export default function Edit( { attributes, setAttributes, context } ) {
	const { icon, label, customIconId, customIconUrl } = attributes;
	const showLabels = context[ 'emdotnet/showLabels' ] ?? true;
	const brand = icons[ icon ];
	const hasIcon = !! brand || !! customIconUrl;

	const blockProps = useBlockProps( {
		role: 'listitem',
		className: brand?.dark ? 'is-dark-brand' : undefined,
		style: brand ? { '--em-skill-brand': `#${ brand.hex }` } : undefined,
	} );

	const onSelectMedia = ( media ) =>
		setAttributes( {
			customIconId: media?.id,
			customIconUrl: media?.url || '',
		} );

	const clearMedia = () =>
		setAttributes( { customIconId: undefined, customIconUrl: '' } );

	const inspector = (
		<InspectorControls>
			<PanelBody title={ __( 'Skill', 'emdotnet' ) }>
				<IconPicker
					value={ icon }
					onChange={ ( next ) => setAttributes( { icon: next } ) }
				/>
				<p className="components-base-control__help">
					{ __(
						'Missing a logo? Upload your own with “Custom logo” in the toolbar, or add it to bin/build-skill-icons.mjs.',
						'emdotnet'
					) }
				</p>
				{ customIconUrl && (
					<Button
						__next40pxDefaultSize
						variant="secondary"
						isDestructive
						onClick={ clearMedia }
					>
						{ __( 'Remove custom logo', 'emdotnet' ) }
					</Button>
				) }
			</PanelBody>
		</InspectorControls>
	);

	const toolbar = (
		<BlockControls group="other">
			<MediaReplaceFlow
				mediaId={ customIconId }
				mediaURL={ customIconUrl }
				allowedTypes={ [ 'image' ] }
				accept="image/*"
				name={
					customIconUrl
						? __( 'Replace custom logo', 'emdotnet' )
						: __( 'Custom logo', 'emdotnet' )
				}
				onSelect={ onSelectMedia }
				onReset={ customIconUrl ? clearMedia : undefined }
			/>
		</BlockControls>
	);

	if ( ! hasIcon ) {
		return (
			<div { ...blockProps }>
				{ inspector }
				{ toolbar }
				<Placeholder
					className="wp-block-emdotnet-skill__placeholder"
					label={ __( 'Skill', 'emdotnet' ) }
				>
					<IconPicker
						hideLabel
						value={ icon }
						onChange={ ( next ) => setAttributes( { icon: next } ) }
					/>
				</Placeholder>
			</div>
		);
	}

	return (
		<div { ...blockProps }>
			{ inspector }
			{ toolbar }
			<span className="wp-block-emdotnet-skill__icon">
				<SkillIcon slug={ icon } customIconUrl={ customIconUrl } />
			</span>
			<RichText
				tagName="span"
				className={
					'wp-block-emdotnet-skill__label' +
					( showLabels ? '' : ' is-hidden-in-editor' )
				}
				value={ label }
				placeholder={ brand?.title || __( 'Label', 'emdotnet' ) }
				allowedFormats={ [] }
				withoutInteractiveFormatting
				disableLineBreaks
				onChange={ ( next ) => setAttributes( { label: next } ) }
			/>
		</div>
	);
}
