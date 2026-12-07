/**
 * Opens and closes the mega menu panels.
 *
 * Only one panel is open at a time: state.openId holds the id of the open
 * panel. Mouse users open a panel by hovering; anyone can open it by
 * clicking (or pressing Enter on) the toggle button.
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

// Wait a moment before closing on mouse leave, so moving the mouse
// from the menu item down to the panel doesn't close it.
const CLOSE_DELAY = 250;
let closeTimer;

const { state } = store( 'shop-foundation/mega-menu', {
	state: {
		openId: null,
		// "hover" or "click". A panel opened by click stays open on mouse leave.
		openedBy: null,
		get isOpen() {
			return state.openId === getContext().id;
		},
	},
	actions: {
		toggle() {
			clearTimeout( closeTimer );
			if ( state.isOpen && state.openedBy === 'click' ) {
				state.openId = null;
				return;
			}
			// Clicking a panel that hover opened keeps it open.
			state.openId = getContext().id;
			state.openedBy = 'click';
		},
		openOnHover( event ) {
			if ( event.pointerType !== 'mouse' ) {
				return;
			}
			clearTimeout( closeTimer );
			if ( ! state.isOpen ) {
				state.openId = getContext().id;
				state.openedBy = 'hover';
			}
		},
		closeOnHover( event ) {
			if (
				event.pointerType !== 'mouse' ||
				! state.isOpen ||
				state.openedBy !== 'hover'
			) {
				return;
			}
			closeTimer = setTimeout( () => {
				state.openId = null;
			}, CLOSE_DELAY );
		},
		closeOnFocusOut( event ) {
			const { ref } = getElement();
			// relatedTarget is where focus went; null when it left the page.
			if (
				state.isOpen &&
				event.relatedTarget &&
				! ref.contains( event.relatedTarget )
			) {
				state.openId = null;
			}
		},
	},
	callbacks: {
		closeOnEscape( event ) {
			if ( event.key !== 'Escape' || ! state.isOpen ) {
				return;
			}
			const { ref } = getElement();
			state.openId = null;
			// Send keyboard users back to the button that opened the panel.
			if ( ref.contains( ref.ownerDocument.activeElement ) ) {
				ref.querySelector( '[aria-expanded]' ).focus();
			}
		},
		closeOnClickOutside( event ) {
			const { ref } = getElement();
			if ( state.isOpen && ! ref.contains( event.target ) ) {
				state.openId = null;
			}
		},
	},
} );
