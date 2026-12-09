( function () {
	'use strict';

	function ready( fn ) {
		if ( 'loading' !== document.readyState ) {
			fn();
		} else {
			document.addEventListener( 'DOMContentLoaded', fn );
		}
	}

	function initAnnouncement() {
		var bar = document.querySelector( '.nb-announcement' );
		var close = bar && bar.querySelector( '.nb-announcement-close' );

		if ( ! close ) {
			return;
		}

		close.addEventListener( 'click', function () {
			try {
				window.localStorage.setItem( 'nicheBlogAnnouncement', bar.getAttribute( 'data-id' ) );
			} catch ( e ) {}

			bar.hidden = true;
			document.documentElement.classList.add( 'nb-ab-dismissed' );
		} );
	}

	ready( function () {
		initAnnouncement();
	} );
}() );
