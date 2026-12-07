<?php
/**
 * Front end of the Mega Menu block: a menu item and its panel.
 *
 * The Navigation block lists any inner block whose markup starts with <li>,
 * so this file prints one <li> with the label and the panel inside it.
 *
 * Variables: $attributes (block attributes), $content, $block (WP_Block).
 *
 * @package shop-foundation-mega-menu
 */

$label     = $attributes['label'] ?? '';
$url       = $attributes['url'] ?? '';
$menu_slug = $attributes['menuSlug'] ?? '';

if ( '' === trim( wp_strip_all_tags( $label ) ) ) {
	return;
}

// The panel content: the chosen template part from the "Menu" area. The
// Template Part block finds the Site Editor copy first, then the theme file.
$panel = '';
if ( $menu_slug ) {
	$panel = do_blocks( '<!-- wp:template-part ' . wp_json_encode( array( 'slug' => sanitize_key( $menu_slug ) ) ) . ' /-->' );
}

$label_html = '<span class="wp-block-navigation-item__label">' . wp_kses_post( $label ) . '</span>';

// No panel chosen yet: show a plain menu item.
if ( '' === trim( $panel ) ) {
	printf(
		'<li %1$s>%2$s</li>',
		get_block_wrapper_attributes( array( 'class' => 'wp-block-navigation-item' ) ),
		$url
			? '<a class="wp-block-navigation-item__content" href="' . esc_url( $url ) . '">' . $label_html . '</a>'
			: '<span class="wp-block-navigation-item__content">' . $label_html . '</span>'
	);
	return;
}

$panel_id = wp_unique_id( 'mega-menu-' );

// Every panel starts closed. view.js works out isOpen in the browser.
wp_interactivity_state( 'shop-foundation/mega-menu', array( 'isOpen' => false ) );

$chevron  = '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true" focusable="false"><path d="M1.50002 4L6.00002 8L10.5 4" stroke-width="1.5"></path></svg>';

// Attributes shared by the toggle button in both layouts below.
$toggle_attributes = sprintf(
	'type="button" aria-expanded="false" aria-controls="%s" data-wp-bind--aria-expanded="state.isOpen" data-wp-on--click="actions.toggle"',
	esc_attr( $panel_id )
);
?>
<li
	<?php echo get_block_wrapper_attributes( array( 'class' => 'wp-block-navigation-item' ) ); ?>
	data-wp-interactive="shop-foundation/mega-menu"
	<?php echo wp_interactivity_data_wp_context( array( 'id' => $panel_id ) ); ?>
	data-wp-class--is-open="state.isOpen"
	data-wp-on--pointerenter="actions.openOnHover"
	data-wp-on--pointerleave="actions.closeOnHover"
	data-wp-on--focusout="actions.closeOnFocusOut"
	data-wp-on-document--keydown="callbacks.closeOnEscape"
	data-wp-on-document--click="callbacks.closeOnClickOutside"
>
	<?php if ( $url ) : ?>
		<a class="wp-block-navigation-item__content" href="<?php echo esc_url( $url ); ?>"><?php echo $label_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></a>
		<button
			class="wp-block-shop-foundation-mega-menu__toggle wp-block-navigation__submenu-icon"
			aria-label="<?php echo esc_attr( sprintf( /* translators: %s: menu item label. */ __( '%s submenu', 'shop-foundation-mega-menu' ), wp_strip_all_tags( $label ) ) ); ?>"
			<?php echo $toggle_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>
		><?php echo $chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></button>
	<?php else : ?>
		<button
			class="wp-block-shop-foundation-mega-menu__toggle wp-block-navigation-item__content"
			<?php echo $toggle_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>
		><?php echo $label_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?><span class="wp-block-navigation__submenu-icon"><?php echo $chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></span></button>
	<?php endif; ?>

	<div id="<?php echo esc_attr( $panel_id ); ?>" class="wp-block-shop-foundation-mega-menu__panel">
		<?php echo $panel; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered blocks. ?>
	</div>
</li>
