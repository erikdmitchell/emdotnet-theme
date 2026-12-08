import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit';
import './style.scss';

registerBlockType( metadata.name, {
	edit: Edit,
	// Rendered in PHP (render.php) so icon updates never invalidate content.
	save: () => null,
	__experimentalLabel: ( { icon, label } ) => label || icon,
} );
