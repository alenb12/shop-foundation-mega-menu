<?php
/**
 * Plugin Name:       Shop Foundation Mega Menu
 * Description:       A Navigation block item that opens a wide panel. Each panel is a template part in the Menu area.
 * Version:           0.1.0
 * Requires at least: 7.1
 * Requires PHP:      7.4
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       shop-foundation-mega-menu
 * Update URI:        false
 *
 * @package shop-foundation-mega-menu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Registers the block from build/ (block.json, scripts and styles).
 */
function shop_foundation_mega_menu_block_init() {
	wp_register_block_types_from_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
}
add_action( 'init', 'shop_foundation_mega_menu_block_init' );

/**
 * Adds a "Menu" area for template parts. Mega menu panels live there, and
 * the block's Panel setting lists the template parts in this area.
 *
 * A theme adds its panels in theme.json: "templateParts" with "area": "menu".
 *
 * @param array $areas Template part areas.
 * @return array Template part areas.
 */
function shop_foundation_mega_menu_template_part_area( $areas ) {
	$areas[] = array(
		'area'        => 'menu',
		'area_tag'    => 'div',
		'label'       => __( 'Menu', 'shop-foundation-mega-menu' ),
		'description' => __( 'Panels for the Mega Menu block.', 'shop-foundation-mega-menu' ),
		'icon'        => 'layout',
	);
	return $areas;
}
add_filter( 'default_wp_template_part_areas', 'shop_foundation_mega_menu_template_part_area' );
