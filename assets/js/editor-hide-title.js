( function ( wp ) {
	'use strict';
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var Panel = ( wp.editor && wp.editor.PluginDocumentSettingPanel ) || ( wp.editPost && wp.editPost.PluginDocumentSettingPanel );
	var KEY = 'niche_blog_hide_title';

	function postType() {
		return wp.data.select( 'core/editor' ).getCurrentPostType();
	}
	function isHidden() {
		var meta = wp.data.select( 'core/editor' ).getEditedPostAttribute( 'meta' ) || {};
		return !! meta[ KEY ];
	}
	function setHidden( value ) {
		var meta = {};
		meta[ KEY ] = value;
		wp.data.dispatch( 'core/editor' ).editPost( { meta: meta } );
	}
	function supported() {
		var t = postType();
		return 'page' === t || 'post' === t;
	}

	/* Sidebar switch. */
	if ( Panel ) {
		wp.plugins.registerPlugin( 'niche-blog-hide-title', {
			render: function HideTitle() {
				var type = wp.data.useSelect( function ( s ) { return s( 'core/editor' ).getCurrentPostType(); }, [] );
				var hidden = wp.data.useSelect( function ( s ) {
					var m = s( 'core/editor' ).getEditedPostAttribute( 'meta' ) || {};
					return !! m[ KEY ];
				}, [] );
				if ( 'page' !== type && 'post' !== type ) { return null; }
				return el( Panel, { name: 'niche-blog-title', title: __( 'Title display', 'niche-blog' ) },
					el( wp.components.ToggleControl, {
						label: 'page' === type ? __( 'Hide page title', 'niche-blog' ) : __( 'Hide post title', 'niche-blog' ),
						help: __( 'Removes the title above the content. You can also use the eye icon next to the title.', 'niche-blog' ),
						checked: hidden,
						onChange: setHidden
					} )
				);
			}
		} );
	}

	/* Eye icon beside the title in the editor canvas. */
	var SVG_OPEN = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1.5 12S5.5 5 12 5s10.5 7 10.5 7-4 7-10.5 7S1.5 12 1.5 12z"/><circle cx="12" cy="12" r="3"/></svg>';
	var SVG_SHUT = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1.5 12S5.5 5 12 5s10.5 7 10.5 7-4 7-10.5 7S1.5 12 1.5 12z"/><circle cx="12" cy="12" r="3"/><path d="M3 3l18 18"/></svg>';
	var CSS = '.nb-title-eye{position:absolute;top:50%;right:-48px;transform:translateY(-50%);display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;padding:0;border:1px solid #c3c4c7;border-radius:50%;background:#fff;color:#1d2327;cursor:pointer;box-shadow:0 1px 2px rgba(0,0,0,.08)}.nb-title-eye:hover{border-color:#1d6ae0;color:#1d6ae0}.nb-title-eye.is-hidden{background:#1d2327;border-color:#1d2327;color:#fff}.nb-title-hidden{opacity:.4}';

	function canvasDoc() {
		var frame = document.querySelector( 'iframe[name="editor-canvas"]' );
		return ( frame && frame.contentDocument ) || document;
	}

	function mount() {
		if ( ! supported() ) { return; }
		var doc = canvasDoc();
		var title = doc.querySelector( '.editor-post-title, .wp-block-post-title' );
		if ( ! title ) { return; }
		var hidden = isHidden();
		// Never put the button inside the editable title itself: it would end up in the saved title.
		var host = title.parentElement;
		if ( ! host ) { return; }
		var btn = host.querySelector( '.nb-title-eye' );

		if ( ! doc.getElementById( 'nb-title-eye-css' ) ) {
			var style = doc.createElement( 'style' );
			style.id = 'nb-title-eye-css';
			style.textContent = CSS;
			doc.head.appendChild( style );
		}
		if ( ! btn ) {
			if ( 'static' === doc.defaultView.getComputedStyle( host ).position ) { host.style.position = 'relative'; }
			btn = doc.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'nb-title-eye';
			btn.contentEditable = 'false';
			btn.addEventListener( 'mousedown', function ( e ) { e.preventDefault(); } );
			btn.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				e.stopPropagation();
				setHidden( ! isHidden() );
			} );
			host.appendChild( btn );
		}
		if ( btn.getAttribute( 'data-state' ) === String( hidden ) ) { return; }
		btn.setAttribute( 'data-state', String( hidden ) );
		var label = hidden ? __( 'Title is hidden on the site. Click to show it.', 'niche-blog' ) : __( 'Title is visible on the site. Click to hide it.', 'niche-blog' );
		btn.setAttribute( 'aria-label', label );
		btn.title = label;
		btn.setAttribute( 'aria-pressed', hidden ? 'true' : 'false' );
		btn.classList.toggle( 'is-hidden', hidden );
		btn.innerHTML = hidden ? SVG_SHUT : SVG_OPEN;
		title.classList.toggle( 'nb-title-hidden', hidden );
	}

	( wp.domReady || function ( fn ) { fn(); } )( function () {
		wp.data.subscribe( mount );
		setInterval( mount, 1000 );
	} );
}( window.wp ) );
