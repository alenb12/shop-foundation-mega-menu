import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	ExternalLink,
	PanelBody,
	SelectControl,
	TextControl,
} from '@wordpress/components';
import { useEntityRecords } from '@wordpress/core-data';
import { addQueryArgs } from '@wordpress/url';

import './editor.scss';

/**
 * The block in the editor: the menu label, plus settings in the sidebar.
 * The panel itself is a template part, edited in the Site Editor.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes
 * @param {Function} props.setAttributes
 */
export default function Edit( { attributes, setAttributes } ) {
	const { label, url, menuSlug } = attributes;

	// All template parts; keep the ones in the "Menu" area.
	const { records, isResolving } = useEntityRecords(
		'postType',
		'wp_template_part',
		{ per_page: -1 }
	);
	const menus = ( records ?? [] ).filter( ( part ) => part.area === 'menu' );
	const selected = menus.find( ( part ) => part.slug === menuSlug );

	const menuOptions = [
		{
			label: isResolving
				? __( 'Loading…', 'shop-foundation-mega-menu' )
				: __( 'Choose a panel', 'shop-foundation-mega-menu' ),
			value: '',
		},
		...menus.map( ( part ) => ( {
			label: part.title?.rendered || part.slug,
			value: part.slug,
		} ) ),
	];

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __( 'Settings', 'shop-foundation-mega-menu' ) }
				>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Panel', 'shop-foundation-mega-menu' ) }
						help={ __(
							'Template parts in the Menu area.',
							'shop-foundation-mega-menu'
						) }
						value={ menuSlug ?? '' }
						options={ menuOptions }
						onChange={ ( value ) =>
							setAttributes( { menuSlug: value } )
						}
					/>
					{ selected && (
						<p>
							<ExternalLink
								href={ addQueryArgs( 'site-editor.php', {
									p: `/wp_template_part/${ selected.id }`,
									canvas: 'edit',
								} ) }
							>
								{ __(
									'Edit the panel',
									'shop-foundation-mega-menu'
								) }
							</ExternalLink>
						</p>
					) }
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						type="url"
						label={ __( 'Link', 'shop-foundation-mega-menu' ) }
						help={ __(
							'Optional. With a link, the label opens the page and the arrow opens the panel.',
							'shop-foundation-mega-menu'
						) }
						value={ url ?? '' }
						onChange={ ( value ) =>
							setAttributes( { url: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<li
				{ ...useBlockProps( {
					className: 'wp-block-navigation-item',
				} ) }
			>
				<span className="wp-block-navigation-item__content">
					<RichText
						tagName="span"
						className="wp-block-navigation-item__label"
						aria-label={ __(
							'Menu label',
							'shop-foundation-mega-menu'
						) }
						placeholder={ __(
							'Add text…',
							'shop-foundation-mega-menu'
						) }
						value={ label }
						onChange={ ( value ) =>
							setAttributes( { label: value } )
						}
						allowedFormats={ [] }
						withoutInteractiveFormatting
					/>
				</span>
				<span className="wp-block-navigation__submenu-icon">
					<svg
						xmlns="http://www.w3.org/2000/svg"
						width="12"
						height="12"
						viewBox="0 0 12 12"
						fill="none"
						aria-hidden="true"
						focusable="false"
					>
						<path
							d="M1.50002 4L6.00002 8L10.5 4"
							strokeWidth="1.5"
						></path>
					</svg>
				</span>
			</li>
		</>
	);
}
