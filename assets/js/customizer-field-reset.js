/* global wp, nicheBlogFieldReset */
/**
 * Adds a small Reset link under every Niche Blog and PRO option.
 * It appears only while the value differs from the default.
 */
( function ( api ) {
	'use strict';

	if ( ! api ) {
		return;
	}

	var strings = window.nicheBlogFieldReset || {};
	var skip = /^(blogname|blogdescription|site_icon|custom_logo|custom_css|header_image|header_image_data|background_|show_on_front|page_on_front|page_for_posts|nav_menu|sidebars_widgets|widget_|nav_menus_created_posts|external_header_video|header_video)/;
	var skipTypes = { button: 1, nb_reset: 1, hidden: 1, nav_menu: 1, nav_menu_name: 1, nav_menu_locations: 1, nav_menu_auto_add: 1, widget_form: 1, sidebar_widgets: 1 };

	function isOn( value ) {
		return true === value || 1 === value || '1' === value || 'true' === value || 'on' === value;
	}

	function same( value, base ) {
		if ( 'boolean' === typeof base ) {
			return isOn( value ) === base;
		}

		if ( null === base || undefined === base ) {
			base = '';
		}

		if ( null === value || undefined === value || false === value ) {
			value = '';
		}

		if ( 'object' === typeof base || 'object' === typeof value ) {
			return JSON.stringify( value ) === JSON.stringify( base );
		}

		return String( value ).toLowerCase() === String( base ).toLowerCase();
	}

	function attach( control ) {
		var params = control.params || {};
		var setting = control.setting;
		var meta;
		var button;

		if ( ! setting || ! setting.id || skip.test( setting.id ) || skipTypes[ params.type ] || control.container.find( '.nb-field-reset' ).length ) {
			return;
		}

		if ( ! strings.defaults || ! Object.prototype.hasOwnProperty.call( strings.defaults, setting.id ) ) {
			return;
		}

		meta = { 'default': strings.defaults[ setting.id ] };

		button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'nb-field-reset';
		button.hidden = true;
		button.setAttribute( 'title', strings.title || 'Reset to the default value' );
		button.setAttribute( 'aria-label', strings.title || 'Reset to the default value' );

		var title = control.container.find( '.customize-control-title' ).first();

		if ( title.length ) {
			// A small undo icon in the title row, on the right.
			button.className += ' nb-field-reset-icon';
			button.innerHTML = '<span class="dashicons dashicons-undo" aria-hidden="true"></span>';
			title.addClass( 'has-reset' ).append( button );
		} else {
			button.innerHTML = '<span class="dashicons dashicons-undo" aria-hidden="true"></span>' + ( strings.label || 'Reset' );
			control.container.append( button );
		}

		function update() {
			button.hidden = same( setting.get(), meta.default );
		}

		button.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			setting.set( meta.default );
			update();
		} );

		setting.bind( update );
		update();
	}

	api.bind( 'ready', function () {
		api.control.each( function ( control ) {
			control.deferred.embedded.done( function () {
				attach( control );
			} );
		} );

		api.control.bind( 'add', function ( control ) {
			control.deferred.embedded.done( function () {
				attach( control );
			} );
		} );
	} );
}( window.wp && window.wp.customize ) );
