/* global wp, jQuery, nicheBlogColorProfiles */
/**
 * Slider controls: live value readout and reset.
 */
( function( $ ) {
	'use strict';

	function label( input ) {
		var value = parseInt( input.value, 10 ) || 0;
		return value ? value + ' px' : ( input.getAttribute( 'data-auto-label' ) || 'Auto' );
	}

	$( document ).on( 'input change', '.nb-slider-input', function() {
		$( this ).closest( '.nb-slider-row' ).find( '.nb-slider-value' ).text( label( this ) );
	} );

	$( document ).on( 'click', '.nb-slider-reset', function() {
		var $row   = $( this ).closest( '.nb-slider-row' );
		var $input = $row.find( '.nb-slider-input' );

		$input.val( $( this ).data( 'default' ) ).trigger( 'input' ).trigger( 'change' );
	} );
}( jQuery ) );

/**
 * Keep the Customizer color pickers in sync with the selected color profile.
 */
( function( $ ) {
	'use strict';

	if ( ! window.wp || ! wp.customize || ! window.nicheBlogColorProfiles ) {
		return;
	}

	var profiles = nicheBlogColorProfiles.profiles || {};
	var map      = nicheBlogColorProfiles.map || {};
	var applying = false;
	var resetSettings = nicheBlogColorProfiles.reset || {};
	var strings     = nicheBlogColorProfiles.strings || {};

	function updateAccent( color ) {
		if ( color ) {
			document.documentElement.style.setProperty( '--nb-admin-accent', color );
		}
	}

	function applyProfile( slug ) {
		var profile = profiles[ slug ];

		if ( ! profile || ! profile.light ) {
			return;
		}

		applying = true;

		$.each( map, function( key, settingId ) {
			if ( profile.light[ key ] && wp.customize( settingId ) ) {
				wp.customize( settingId ).set( profile.light[ key ] );
			}
		} );

		applying = false;
	}

	$( document ).on( 'click', '.nb-reset-button', function() {
		if ( ! window.confirm( strings.resetConfirm || 'Reset all Niche Blog options to their defaults?' ) ) {
			return;
		}

		var $button = $( this );
		var $status = $button.closest( '.customize-control' ).find( '.nb-reset-status' );
		var resetOrder = [];

		$.each( resetSettings, function( id ) {
				if ( 'color_profile' !== id ) {
					resetOrder.push( id );
				}
			} );

			// Set the profile last so preset color values win over individual pickers.
			if ( undefined !== resetSettings.color_profile ) {
				resetOrder.push( 'color_profile' );
			}

			$.each( resetOrder, function( index, id ) {
				var setting = wp.customize( id );

				if ( setting ) {
					setting.set( resetSettings[ id ] );
				}
			} );

			$status.text( strings.resetDone || 'Settings reset. Click Save & Publish to apply.' );
		} );

	wp.customize( 'design_accent', function( setting ) {
		updateAccent( setting() );
		setting.bind( updateAccent );
	} );

	wp.customize( 'color_profile', function( setting ) {
		setting.bind( function( to, from ) {
			// Ignore the initial bind call and custom-mode changes.
			if ( applying || from === undefined || 'custom' === to ) {
				return;
			}

			applyProfile( to );
		} );
	} );


	/* Drag the social URL fields themselves to reorder the header icons. */
	function initSocialOrder() {
		var section = wp.customize && wp.customize.section ? wp.customize.section( 'social' ) : null;
		var $container;
		var map = {
			facebook: '#customize-control-social_facebook',
			twitter: '#customize-control-social_twitter',
			instagram: '#customize-control-social_instagram',
			github: '#customize-control-social_github',
			linkedin: '#customize-control-social_linkedin',
			youtube: '#customize-control-social_youtube',
			tiktok: '#customize-control-social_tiktok',
			custom: '#customize-control-custom_social_icons'
		};

		if ( ! section || ! wp.customize( 'social_order' ) ) {
			return;
		}

		$container = section.contentContainer;

		if ( ! $container || ! $container.length || $container.attr( 'data-nb-sortable' ) ) {
			return;
		}

		$container.attr( 'data-nb-sortable', '1' );

		var setting = wp.customize( 'social_order' );
		var $anchor = $container.find( '#customize-control-social_order' );

		function items() {
			return $container.children( '.nb-social-sortable' );
		}

		function currentSlugs() {
			return items().map( function() {
				return $( this ).attr( 'data-slug' );
			} ).get();
		}

		function refresh() {
			var $all = items();

			$all.find( '.nb-drag-up, .nb-drag-down' ).prop( 'disabled', false );
			$all.first().find( '.nb-drag-up' ).prop( 'disabled', true );
			$all.last().find( '.nb-drag-down' ).prop( 'disabled', true );
		}

		function save() {
			setting.set( currentSlugs().join( ',' ) );
			refresh();
		}

		Object.keys( map ).forEach( function( slug ) {
			var $li = $container.find( map[ slug ] );

			if ( ! $li.length ) {
				return;
			}

			$li.addClass( 'nb-social-sortable' ).attr( 'data-slug', slug );
			$li.prepend(
				'<span class="nb-drag-tools">' +
					'<button type="button" class="nb-drag-up" aria-label="Move up"><span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span></button>' +
					'<button type="button" class="nb-drag-down" aria-label="Move down"><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span></button>' +
					'<span class="nb-drag-handle dashicons dashicons-move" title="Drag to reorder" aria-hidden="true"></span>' +
				'</span>'
			);
		} );

		/* Put the fields in the saved order. */
		String( setting.get() || '' ).split( ',' ).forEach( function( slug ) {
			var $li = $container.find( '.nb-social-sortable[data-slug="' + slug + '"]' );

			if ( $li.length && $anchor.length ) {
				$anchor.before( $li );
			}
		} );

		if ( $.fn.sortable ) {
			$container.sortable( {
				items: '> .nb-social-sortable',
				handle: '.nb-drag-handle',
				axis: 'y',
				tolerance: 'pointer',
				placeholder: 'nb-drag-placeholder',
				forcePlaceholderSize: true,
				update: save,
				stop: save
			} );
		}

		$container.on( 'click', '.nb-drag-up, .nb-drag-down', function() {
			var $li = $( this ).closest( '.nb-social-sortable' );
			var up  = $( this ).hasClass( 'nb-drag-up' );

			if ( up ) {
				$li.prevAll( '.nb-social-sortable' ).first().before( $li );
			} else {
				$li.nextAll( '.nb-social-sortable' ).first().after( $li );
			}

			save();
			$li.find( up ? '.nb-drag-up' : '.nb-drag-down' ).filter( ':not(:disabled)' ).trigger( 'focus' );
		} );

		refresh();
	}

	if ( wp.customize && wp.customize.bind ) {
		wp.customize.bind( 'ready', function() {
			wp.customize.section( 'social', function( section ) {
				section.deferred.embedded.done( initSocialOrder );
			} );
		} );
	}

	/* Show a live numeric value for every range control. */
	function initRangeOutputs() {
		$( '#customize-theme-controls .customize-control-range' ).each( function() {
			var $control = $( this );
			var $input   = $control.find( 'input[type="range"]' );

			if ( ! $input.length || $control.find( '.nb-range-value' ).length ) {
				return;
			}

			var $output = $( '<span class="nb-range-value" aria-live="polite"></span>' );
			$input.after( $output );

			var settingId = $input.attr( 'data-customize-setting-link' ) || '';
			var update = function( value ) {
				if ( typeof value !== 'number' && typeof value !== 'string' ) {
					value = String( $input.val() );
				} else {
					value = String( value );
				}

				var unit = '';

				if ( settingId === 'design_radius' || settingId === 'design_container_width' || /radius|width/i.test( settingId ) ) {
					unit = 'px';
				}

				$output.text( value + ( unit ? ' ' + unit : '' ) );
			};

			update();
			$input.on( 'input change', update );

			if ( settingId && wp.customize( settingId ) ) {
				wp.customize( settingId ).bind( update );
			}
		} );
	}

	$( document ).ready( initRangeOutputs );

	// Re-scan after Customizer renders sections.
	if ( wp.customize && wp.customize.bind ) {
		wp.customize.bind( 'ready', initRangeOutputs );
	}

	$.each( map, function( key, settingId ) {
		wp.customize( settingId, function( setting ) {
			setting.bind( function( to, from ) {
				// Ignore the initial bind call and preset-driven updates.
				if ( applying || from === undefined ) {
					return;
				}

				wp.customize( 'color_profile' ).set( 'custom' );
			} );
		} );
	} );
} )( jQuery );
