/* global niche_blog_l10n */
/**
 * Navigation handlers (vanilla JavaScript, no jQuery).
 */
( function () {
	'use strict';

	function ready( fn ) {
		if ( 'loading' !== document.readyState ) {
			fn();
		} else {
			document.addEventListener( 'DOMContentLoaded', fn );
		}
	}

	ready( function () {
		var masthead = document.getElementById( 'masthead' );
		var container = document.querySelector( '.main-navigation' );
		var l10n = window.niche_blog_l10n || { icon: '', expand: '', collapse: '' };

		if ( ! masthead || ! container ) {
			return;
		}

		// Dropdown toggles for child menus.
		container.querySelectorAll( '.menu-item-has-children > a, .page_item_has_children > a' ).forEach( function ( link ) {
			var button = document.createElement( 'button' );
			var label = document.createElement( 'span' );

			button.type = 'button';
			button.className = 'dropdown-toggle';
			button.setAttribute( 'aria-expanded', 'false' );
			button.innerHTML = l10n.icon;
			label.className = 'screen-reader-text';
			label.textContent = l10n.expand;
			button.appendChild( label );
			link.insertAdjacentElement( 'afterend', button );

			if ( link.parentNode.classList.contains( 'current-menu-ancestor' ) ) {
				button.classList.add( 'toggled' );
				button.setAttribute( 'aria-expanded', 'true' );
				label.textContent = l10n.collapse;
				var current = button.nextElementSibling;
				if ( current && current.matches( '.children, .sub-menu' ) ) {
					current.classList.add( 'toggled' );
				}
			}

			button.addEventListener( 'click', function ( event ) {
				var submenu = button.nextElementSibling;
				var open = 'true' === button.getAttribute( 'aria-expanded' );

				event.preventDefault();
				button.classList.toggle( 'toggled', ! open );
				button.setAttribute( 'aria-expanded', open ? 'false' : 'true' );
				label.textContent = open ? l10n.expand : l10n.collapse;

				if ( submenu && submenu.matches( '.children, .sub-menu' ) ) {
					submenu.classList.toggle( 'toggled', ! open );
				}
			} );
		} );

		// Mobile menu toggle.
		var menuToggle = masthead.querySelector( '.primary-menu-toggle' );

		if ( menuToggle ) {
			container.classList.remove( 'toggled' );
			menuToggle.setAttribute( 'aria-expanded', 'false' );
			menuToggle.addEventListener( 'click', function () {
				var open = container.classList.toggle( 'toggled' );
				menuToggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			} );
		}

		// Submenu access on touch devices and for keyboard focus.
		var menu = masthead.querySelector( '.main-navigation > div > ul' );

		if ( ! menu || ! menu.children.length ) {
			return;
		}

		menu.querySelectorAll( 'a' ).forEach( function ( anchor ) {
			function toggleFocus() {
				var item = anchor.closest( '.menu-item, .page_item' );
				while ( item && menu.contains( item ) ) {
					item.classList.toggle( 'focus' );
					item = item.parentElement ? item.parentElement.closest( '.menu-item, .page_item' ) : null;
				}
			}
			anchor.addEventListener( 'focus', toggleFocus );
			anchor.addEventListener( 'blur', toggleFocus );
		} );

		if ( 'ontouchstart' in window ) {
			document.body.addEventListener( 'touchstart', function ( event ) {
				if ( ! event.target.closest( '.main-navigation li' ) ) {
					menu.querySelectorAll( 'li.focus' ).forEach( function ( li ) {
						li.classList.remove( 'focus' );
					} );
				}
			}, { passive: true } );

			menu.querySelectorAll( '.menu-item-has-children > a, .page_item_has_children > a' ).forEach( function ( anchor ) {
				anchor.addEventListener( 'touchstart', function ( event ) {
					var item = anchor.parentElement;

					if ( 'none' !== window.getComputedStyle( menuToggle || document.body ).display && menuToggle ) {
						return;
					}

					if ( ! item.classList.contains( 'focus' ) ) {
						event.preventDefault();
						Array.prototype.forEach.call( item.parentElement.children, function ( sibling ) {
							if ( sibling !== item ) {
								sibling.classList.remove( 'focus' );
							}
						} );
						item.classList.add( 'focus' );
					}
				} );
			} );
		}
	} );
}() );

;
( function () {
	'use strict';

	var scrollup = document.querySelector( '.to-top' );

	if ( ! scrollup ) {
		return;
	}

	var ticking = false;

	function update() {
		scrollup.classList.toggle( 'is-visible', ( window.pageYOffset || document.documentElement.scrollTop ) > 1 );
		ticking = false;
	}

	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( update );
		}
	}, { passive: true } );

	scrollup.addEventListener( 'click', function ( event ) {
		var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		event.preventDefault();
		window.scrollTo( { top: 0, behavior: reduce ? 'auto' : 'smooth' } );
	} );

	update();
}() );

;
/* Niche Blog professional interactions. */
( function () {
	'use strict';

	var l10n        = window.nicheBlogData || {};
	var themeKey    = 'nicheBlogTheme';
	var skinKey     = 'nicheBlogThemeSkin';
	var currentSkin = l10n.skin || 'light';
	var allowToggle = undefined === l10n.allowToggle || '1' === String( l10n.allowToggle );
	var profileDark = '1' === String( l10n.profileDark );

	function one( selector, context ) {
		return ( context || document ).querySelector( selector );
	}

	function all( selector, context ) {
		return Array.prototype.slice.call( ( context || document ).querySelectorAll( selector ) );
	}

	function ready( callback ) {
		if ( 'loading' === document.readyState ) {
			document.addEventListener( 'DOMContentLoaded', callback );
		} else {
			callback();
		}
	}

	function isDark() {
		return 'dark' === document.documentElement.getAttribute( 'data-theme' );
	}

	function updateThemeLabel() {
		var toggle = one( '.nb-theme-toggle' );

		if ( ! toggle ) {
			return;
		}

		toggle.setAttribute( 'aria-label', isDark() ? l10n.darkModeOff : l10n.darkModeOn );
	}

	function setTheme( dark ) {
		if ( dark ) {
			document.documentElement.setAttribute( 'data-theme', 'dark' );
		} else {
			document.documentElement.removeAttribute( 'data-theme' );
		}

		updateThemeLabel();
	}

	function clearStoredTheme() {
		try {
			localStorage.removeItem( themeKey );
			localStorage.removeItem( skinKey );
		} catch ( e ) {}
	}

	function preferredDark( skin, useStored ) {
		var dark = profileDark || 'dark' === skin || ( 'auto' === skin && ! profileDark && window.matchMedia && window.matchMedia( '(prefers-color-scheme: dark)' ).matches );

		if ( useStored && allowToggle ) {
			try {
				var storedSkin = localStorage.getItem( skinKey );

				if ( storedSkin && storedSkin !== skin ) {
					clearStoredTheme();
				} else {
					var stored = localStorage.getItem( themeKey );

					if ( 'light' === stored && ! profileDark ) {
						dark = false;
					}

					if ( 'dark' === stored ) {
						dark = true;
					}
				}
			} catch ( e ) {}
		}

		return dark;
	}

	function applySkin( skin, useStored ) {
		currentSkin = skin || currentSkin;
		setTheme( preferredDark( currentSkin, useStored ) );
	}

	function initThemeToggle() {
		var toggle = one( '.nb-theme-toggle' );

		if ( ! toggle || ! allowToggle ) {
			return;
		}

		applySkin( currentSkin, true );

		toggle.addEventListener( 'click', function () {
			var nextDark = ! isDark();
			setTheme( nextDark );

			try {
				localStorage.setItem( themeKey, nextDark ? 'dark' : 'light' );
				localStorage.setItem( skinKey, currentSkin );
			} catch ( e ) {}
		} );
	}

	function initCustomizerPreview() {
		if ( ! window.wp || ! wp.customize ) {
			return;
		}

		wp.customize( 'color_profile', function ( setting ) {
			setting.bind( function ( to, from ) {
				if ( undefined === from ) {
					return;
				}

				profileDark = 'dark' === to;
				clearStoredTheme();
				applySkin( currentSkin, false );
			} );
		} );

		wp.customize( 'design_skin', function ( setting ) {
			setting.bind( function ( to, from ) {
				if ( undefined === from ) {
					return;
				}

				clearStoredTheme();
				document.body.classList.toggle( 'nb-skin-auto', 'auto' === to );
				applySkin( to, false );
			} );
		} );

		wp.customize( 'dark_mode_toggle', function ( setting ) {
			setting.bind( function ( to, from ) {
				if ( undefined === from ) {
					return;
				}

				allowToggle = true === to || '1' === String( to );

				var button = one( '.nb-theme-toggle' );

				if ( button ) {
					button.hidden = ! allowToggle;
				}

				if ( ! allowToggle ) {
					clearStoredTheme();
					applySkin( currentSkin, false );
				}
			} );
		} );
	}

	function watchSystemTheme() {
		if ( ! window.matchMedia ) {
			return;
		}

		var query = window.matchMedia( '(prefers-color-scheme: dark)' );
		var onChange = function () {
			if ( 'auto' === currentSkin ) {
				applySkin( currentSkin, true );
			}
		};

		if ( query.addEventListener ) {
			query.addEventListener( 'change', onChange );
		} else if ( query.addListener ) {
			query.addListener( onChange );
		}
	}

	window.nicheBlogTheme = {
		apply: function ( skin ) {
			applySkin( skin, false );
		},
		isDark: isDark
	};

	function initSearch() {
		var panel  = one( '#nb-search-panel' );
		var toggle = one( '.nb-search-toggle' );
		var close  = one( '.nb-search-close' );

		if ( ! panel || ! toggle ) {
			return;
		}

		function setOpen( open ) {
			panel.classList.toggle( 'is-open', open );
			document.body.classList.toggle( 'nb-search-open', open );
			panel.setAttribute( 'aria-hidden', open ? 'false' : 'true' );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			toggle.setAttribute( 'aria-label', open ? l10n.closeSearch : l10n.openSearch );

			if ( open ) {
				var field = one( '.nb-search-field', panel );

				if ( field ) {
					// Defer until the panel is visible so focus is accepted.
					window.requestAnimationFrame( function () {
						field.focus();
					} );
				}
			}
		}

		toggle.addEventListener( 'click', function () {
			setOpen( ! panel.classList.contains( 'is-open' ) );
		} );

		if ( close ) {
			close.addEventListener( 'click', function () {
				setOpen( false );
				toggle.focus();
			} );
		}

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && panel.classList.contains( 'is-open' ) ) {
				setOpen( false );
				toggle.focus();
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( panel.classList.contains( 'is-open' ) && ( event.target === panel || ! panel.contains( event.target ) ) && ! toggle.contains( event.target ) ) {
				setOpen( false );
			}
		} );
	}

	function initMenuBackdrop() {
		var toggle   = one( '.primary-menu-toggle' );
		var nav      = one( '.main-navigation' );
		var backdrop = one( '.nb-menu-backdrop' );

		if ( ! toggle || ! nav || ! backdrop ) {
			return;
		}

		function sync() {
			document.body.classList.toggle( 'menu-open', nav.classList.contains( 'toggled' ) );
		}

		toggle.addEventListener( 'click', function () {
			window.setTimeout( sync, 0 );
		} );

		backdrop.addEventListener( 'click', function () {
			if ( nav.classList.contains( 'toggled' ) ) {
				toggle.click();
				toggle.focus();
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && nav.classList.contains( 'toggled' ) ) {
				toggle.click();
				toggle.focus();
			}
		} );
	}

	function initCopyButtons() {
		all( '[data-share-copy]' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				var url   = button.getAttribute( 'data-share-copy' );
				var label = one( 'span', button );
				var old   = label ? label.textContent : '';

				function result( ok ) {
					if ( label ) {
						label.textContent = ok ? l10n.copied : l10n.copyFailed;

						window.setTimeout( function () {
							label.textContent = old;
						}, 1800 );
					}
				}

				function fallback() {
					var field = document.createElement( 'textarea' );
					field.value = url;
					field.setAttribute( 'readonly', '' );
					field.style.position = 'fixed';
					field.style.opacity = '0';
					document.body.appendChild( field );
					field.select();

					try {
						document.execCommand( 'copy' );
						result( true );
					} catch ( e ) {
						result( false );
					}

					document.body.removeChild( field );
				}

				if ( navigator.clipboard && navigator.clipboard.writeText ) {
					navigator.clipboard.writeText( url ).then( function () {
						result( true );
					}, fallback );
				} else {
					fallback();
				}
			} );
		} );
	}

	function initReveal() {
		if ( ! document.body.classList.contains( 'nb-has-reveal' ) ) {
			return;
		}

		if ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			return;
		}

		if ( ! ( 'IntersectionObserver' in window ) ) {
			return;
		}

		var items = all( '.blog-archive article, .widget, .nb-related-card, .nb-author-box' );

		if ( ! items.length ) {
			return;
		}

		document.body.classList.add( 'js-reveal' );

		var observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-visible' );
					observer.unobserve( entry.target );
				}
			} );
		}, { threshold: 0.08 } );

		items.forEach( function ( item ) {
			// Anything already on screen stays put, so nothing blinks on load.
			if ( item.getBoundingClientRect().top < window.innerHeight ) {
				return;
			}

			item.classList.add( 'nb-reveal' );
			observer.observe( item );
		} );
	}

	/**
	 * Pause pointer events while the page scrolls so cards under the cursor
	 * do not flash their hover state.
	 */
	function initScrollGuard() {
		var root = document.documentElement;
		var timer = null;
		var active = false;

		window.addEventListener( 'scroll', function () {
			if ( ! active ) {
				active = true;
				root.classList.add( 'nb-is-scrolling' );
			}

			window.clearTimeout( timer );
			timer = window.setTimeout( function () {
				active = false;
				root.classList.remove( 'nb-is-scrolling' );
			}, 120 );
		}, { passive: true } );
	}

	ready( function () {
		initScrollGuard();
		initCustomizerPreview();
		watchSystemTheme();
		initThemeToggle();
		initSearch();
		initMenuBackdrop();
		initCopyButtons();
		initReveal();
	} );
}() );

;
( function () {
	'use strict';

	var body = document.body;
	var header = document.getElementById( 'masthead' );

	if ( ! body ) {
		return;
	}

	// Shrink the sticky header once the visitor scrolls down (with a gap so it does not flicker).
	if ( header && body.classList.contains( 'nb-header-shrink' ) && body.classList.contains( 'nb-sticky-header' ) ) {
		var shrinkTicking = false;

		var shrinkUpdate = function () {
			var y = window.pageYOffset || document.documentElement.scrollTop;

			if ( y > 120 ) {
				body.classList.add( 'nb-header-shrunk' );
			} else if ( y < 20 ) {
				body.classList.remove( 'nb-header-shrunk' );
			}

			shrinkTicking = false;
		};

		window.addEventListener( 'scroll', function () {
			if ( ! shrinkTicking ) {
				shrinkTicking = true;
				window.requestAnimationFrame( shrinkUpdate );
			}
		}, { passive: true } );

		shrinkUpdate();
	}

	// Scroll to ID: smooth anchor scrolling that stops below the sticky header.
	if ( body.classList.contains( 'nb-scroll-id' ) ) {
		var root = document.documentElement;
		var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		var setOffset = function () {
			var offset = 0;

			if ( header && body.classList.contains( 'nb-sticky-header' ) ) {
				offset = Math.round( header.getBoundingClientRect().height );
				var bar = document.getElementById( 'wpadminbar' );

				if ( bar && 'fixed' === window.getComputedStyle( bar ).position ) {
					offset += bar.offsetHeight;
				}
			}

			root.style.scrollPaddingTop = ( offset + 12 ) + 'px';
		};

		if ( ! reduce ) {
			root.style.scrollBehavior = 'smooth';
		}

		setOffset();
		window.addEventListener( 'resize', setOffset, { passive: true } );
	}
}() );
