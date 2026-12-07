import { registerBlockType } from '@wordpress/blocks';
import { addFilter } from '@wordpress/hooks';

import './style.scss';
import Edit from './edit';
import metadata from './block.json';

registerBlockType( metadata.name, {
	icon: 'columns',
	edit: Edit,
} );

/**
 * The Navigation block only accepts the blocks in its allowedBlocks list.
 * Add this block to that list. The editor registers the core blocks after
 * plugin scripts have loaded, so this filter runs in time.
 */
addFilter(
	'blocks.registerBlockType',
	'shop-foundation/mega-menu/allow-in-navigation',
	( settings, name ) => {
		if ( name !== 'core/navigation' ) {
			return settings;
		}
		return {
			...settings,
			allowedBlocks: [
				...( settings.allowedBlocks ?? [] ),
				metadata.name,
			],
		};
	}
);
