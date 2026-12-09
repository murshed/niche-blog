( function () {
	'use strict';

	var probe = document.createElement( 'link' );

	if ( ! probe.relList || ! probe.relList.supports || ! probe.relList.supports( 'prefetch' ) ) {
		return;
	}

	if ( window.navigator.connection && window.navigator.connection.saveData ) {
		return;
	}

	var timer;

	document.addEventListener( 'pointerover', function ( event ) {
		var link = event.target && event.target.closest ? event.target.closest( 'a[href]' ) : null;

		if ( ! link || link.origin !== window.location.origin ) {
			return;
		}

		if ( /\.(pdf|zip|tar|gz|rar|exe|dmg)$/i.test( link.pathname ) ) {
			return;
		}

		window.clearTimeout( timer );
		timer = window.setTimeout( function () {
			var prefetch = document.createElement( 'link' );
			prefetch.rel = 'prefetch';
			prefetch.href = link.href;
			document.head.appendChild( prefetch );
		}, 100 );
	} );

	document.addEventListener( 'pointerout', function () {
		window.clearTimeout( timer );
	} );
} )();
