/* global wp, nbDashboard */
( function () {
	'use strict';

	var root = document.querySelector( '.nb-admin-dashboard' );
	var strings = window.nbDashboard || {};

	if ( ! root ) {
		return;
	}

	var toastNode = null;
	var toastTimer = null;
	var scrollTimer = null;

	/* Pause hover effects while scrolling so cards do not flash. */
	window.addEventListener( 'scroll', function () {
		root.classList.add( 'is-scrolling' );
		window.clearTimeout( scrollTimer );
		scrollTimer = window.setTimeout( function () {
			root.classList.remove( 'is-scrolling' );
		}, 120 );
	}, { passive: true } );

	function toast( message, type ) {
		if ( ! toastNode ) {
			toastNode = document.createElement( 'div' );
			toastNode.setAttribute( 'role', 'status' );
			toastNode.setAttribute( 'aria-live', 'polite' );
			document.body.appendChild( toastNode );
		}

		toastNode.textContent = message;
		toastNode.className = 'nb-admin-toast is-visible is-' + ( type || 'success' );

		window.clearTimeout( toastTimer );
		toastTimer = window.setTimeout( function () {
			toastNode.classList.remove( 'is-visible' );
		}, 3600 );
	}

	/* Media picker for the default share image. */
	root.querySelectorAll( '[data-nb-media]' ).forEach( function ( field ) {
		var input = field.querySelector( 'input[type="hidden"]' );
		var preview = field.querySelector( '.nb-media-preview' );
		var select = field.querySelector( '[data-nb-media-select]' );
		var remove = field.querySelector( '[data-nb-media-remove]' );
		var label = field.querySelector( '.nb-media-url' );
		var frame = null;

		function render( url ) {
			input.value = url || '';
			field.classList.toggle( 'has-image', !! url );
			preview.innerHTML = '';

			if ( url ) {
				var img = document.createElement( 'img' );

				img.src = url;
				img.alt = '';
				preview.appendChild( img );
			} else {
				var icon = document.createElement( 'span' );

				icon.className = 'dashicons dashicons-format-image';
				icon.setAttribute( 'aria-hidden', 'true' );
				preview.appendChild( icon );
			}

			if ( label ) {
				label.textContent = url ? url.split( '/' ).pop() : ( strings.noImage || 'No image selected' );
			}

			select.textContent = url ? ( strings.replace || 'Replace image' ) : ( strings.choose || 'Select image' );
			remove.hidden = ! url;
		}

		select.addEventListener( 'click', function () {
			if ( ! window.wp || ! wp.media ) {
				return;
			}

			if ( ! frame ) {
				frame = wp.media( {
					title: strings.title || 'Choose a share image',
					button: { text: strings.use || 'Use this image' },
					library: { type: 'image' },
					multiple: false
				} );

				frame.on( 'select', function () {
					var attachment = frame.state().get( 'selection' ).first().toJSON();

					render( attachment.url );
					input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
				} );
			}

			frame.open();
		} );

		remove.addEventListener( 'click', function () {
			render( '' );
			input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
		} );

		render( input.value );
	} );

	/* Keep the handle clean as the user types. */
	var handle = root.querySelector( '#seo_twitter_handle' );

	if ( handle ) {
		handle.addEventListener( 'input', function () {
			var clean = handle.value.replace( /^@+/, '' ).replace( /[^A-Za-z0-9_]/g, '' );

			if ( clean !== handle.value ) {
				handle.value = clean;
			}
		} );
	}

	/* Save in the background. */
	var form = root.querySelector( 'form[data-nb-ajax]' );

	if ( ! form || ! window.fetch || ! window.FormData ) {
		return;
	}

	var button = form.querySelector( 'button[type="submit"]' );
	var bar = form.querySelector( '.nb-admin-save' );
	var dirty = false;
	var snapshot = '';

	function serialize() {
		return new window.URLSearchParams( new window.FormData( form ) ).toString();
	}

	/* The save bar shows only while something differs from what is saved. */
	function refresh() {
		dirty = serialize() !== snapshot;

		if ( bar ) {
			bar.classList.toggle( 'is-dirty', dirty );
		}
	}

	snapshot = serialize();
	root.classList.add( 'is-js' );
	form.addEventListener( 'change', refresh );
	form.addEventListener( 'input', refresh );

	window.addEventListener( 'beforeunload', function ( event ) {
		if ( dirty ) {
			event.preventDefault();
			event.returnValue = '';
		}
	} );

	form.addEventListener( 'submit', function ( event ) {
		var label = button ? button.textContent : '';

		event.preventDefault();

		if ( button ) {
			button.disabled = true;
			button.textContent = strings.saving || 'Saving…';
		}

		window.fetch( strings.ajaxUrl, { method: 'POST', body: new window.FormData( form ), credentials: 'same-origin' } )
			.then( function ( response ) {
				return response.text().then( function ( text ) {
					var start = text.indexOf( '{' );
					var result = null;

					try {
						result = JSON.parse( start > -1 ? text.slice( start ) : text );
					} catch ( e ) {
						result = null;
					}

					if ( ! response.ok || ! result || ! result.success ) {
						window.console.error( 'Niche Blog: save failed (' + response.status + ')', text.slice( 0, 300 ) );
						throw new Error( 'Save failed' );
					}

					return result;
				} );
			} )
			.then( function ( result ) {

				snapshot = serialize();
				refresh();
				toast( strings.saved || 'Settings saved.', 'success' );

				var count = root.querySelector( '[data-nb-on-count]' );

				if ( count && result.data && result.data.count ) {
					count.textContent = result.data.count;
				}
			} )
			.catch( function () {
				/* Background save failed: save with a normal form post instead. */
				toast( strings.saving || 'Saving…', 'success' );
				dirty = false;
				window.setTimeout( function () {
					HTMLFormElement.prototype.submit.call( form );
				}, 250 );
			} )
			.then( function () {
				if ( button ) {
					button.disabled = false;
					button.textContent = label;
				}
			} );
	} );
}() );
