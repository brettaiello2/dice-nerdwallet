( function () {
	function initTable( wrap ) {
		var table = wrap.querySelector( '.comparison-table' );
		if ( ! table ) {
			return;
		}

		var addBtn = wrap.querySelector( '.label-add-btn' );
		var inner = wrap.querySelector( '.label-th-inner' );
		var menu = null;

		function cells( id ) {
			return table.querySelectorAll(
				'[data-platform="' + id + '"], col[data-platform-col="' + id + '"]'
			);
		}

		function setHidden( id, hidden ) {
			cells( id ).forEach( function ( el ) {
				el.classList.toggle( 'is-hidden', hidden );
			} );
		}

		function hiddenHeaders() {
			return table.querySelectorAll( 'thead th.is-hidden[data-platform]' );
		}

		function closeMenu() {
			if ( menu ) {
				menu.classList.remove( 'is-open' );
			}
			if ( addBtn ) {
				addBtn.setAttribute( 'aria-expanded', 'false' );
			}
		}

		function buildMenu() {
			if ( ! menu ) {
				menu = document.createElement( 'div' );
				menu.className = 'label-add-menu';
				inner.appendChild( menu );
			}
			menu.innerHTML = '';

			var headers = hiddenHeaders();
			if ( ! headers.length ) {
				var empty = document.createElement( 'div' );
				empty.className = 'label-add-menu-empty';
				empty.textContent = 'All firms shown';
				menu.appendChild( empty );
				return;
			}

			headers.forEach( function ( th ) {
				var id = th.getAttribute( 'data-platform' );
				var sub = th.querySelector( '.ph-sublabel' );
				var logo = th.querySelector( '.ph-logo' );
				var name = sub ? sub.textContent : 'Firm';
				var color = logo ? logo.style.background : '#ccc';

				var item = document.createElement( 'button' );
				item.type = 'button';
				item.className = 'label-add-menu-item';

				var dot = document.createElement( 'span' );
				dot.className = 'dot';
				dot.style.background = color;
				item.appendChild( dot );
				item.appendChild( document.createTextNode( name ) );

				item.addEventListener( 'click', function () {
					setHidden( id, false );
					buildMenu();
					if ( ! hiddenHeaders().length ) {
						closeMenu();
					}
				} );

				menu.appendChild( item );
			} );
		}

		var colgroup = table.querySelector( 'colgroup' );
		var originalOrder = Array.prototype.map.call(
			colgroup ? colgroup.querySelectorAll( 'col[data-platform-col]' ) : [],
			function ( col ) {
				return col.getAttribute( 'data-platform-col' );
			}
		);
		var pinnedOrder = [];

		function reorder() {
			var rest = originalOrder.filter( function ( id ) {
				return pinnedOrder.indexOf( id ) === -1;
			} );
			var desired = pinnedOrder.concat( rest );

			if ( colgroup ) {
				desired.forEach( function ( id ) {
					var col = colgroup.querySelector( 'col[data-platform-col="' + id + '"]' );
					if ( col ) {
						colgroup.appendChild( col );
					}
				} );
			}
			table.querySelectorAll( 'thead tr, tbody tr' ).forEach( function ( tr ) {
				desired.forEach( function ( id ) {
					var cell = tr.querySelector( '[data-platform="' + id + '"]' );
					if ( cell ) {
						tr.appendChild( cell );
					}
				} );
			} );
		}

		table.addEventListener( 'click', function ( event ) {
			var rm = event.target.closest( '.ph-remove-btn' );
			if ( rm ) {
				setHidden( rm.getAttribute( 'data-remove' ), true );
			}
		} );

		table.addEventListener( 'change', function ( event ) {
			var cb = event.target.closest( '.pin-cb' );
			if ( ! cb ) {
				return;
			}
			var id = cb.getAttribute( 'data-platform' );
			var idx = pinnedOrder.indexOf( id );

			if ( cb.checked ) {
				if ( idx !== -1 ) {
					pinnedOrder.splice( idx, 1 );
				}
				pinnedOrder.unshift( id );
			} else if ( idx !== -1 ) {
				pinnedOrder.splice( idx, 1 );
			}

			table
				.querySelectorAll( 'td[data-platform="' + id + '"], th[data-platform="' + id + '"]' )
				.forEach( function ( el ) {
					el.classList.toggle( 'is-pinned', cb.checked );
				} );

			reorder();
		} );

		if ( addBtn && inner ) {
			addBtn.addEventListener( 'click', function ( event ) {
				event.stopPropagation();
				if ( menu && menu.classList.contains( 'is-open' ) ) {
					closeMenu();
					return;
				}
				buildMenu();
				menu.classList.add( 'is-open' );
				addBtn.setAttribute( 'aria-expanded', 'true' );
			} );

			document.addEventListener( 'click', function ( event ) {
				if ( menu && menu.classList.contains( 'is-open' ) && ! inner.contains( event.target ) ) {
					closeMenu();
				}
			} );

			document.addEventListener( 'keydown', function ( event ) {
				if ( event.key === 'Escape' ) {
					closeMenu();
				}
			} );
		}

		setupTooltips( wrap );
	}

	function setupTooltips( wrap ) {
		wrap.querySelectorAll( '.c-tooltip' ).forEach( function ( tip ) {
			var bubble = tip.querySelector( '.c-tooltip__bubble' );
			if ( ! bubble ) {
				return;
			}

			function place() {
				var rect = tip.getBoundingClientRect();
				bubble.style.position = 'fixed';
				bubble.style.left = rect.left + rect.width / 2 + 'px';
				bubble.style.bottom = window.innerHeight - rect.top + 10 + 'px';
				bubble.style.transform = 'translateX(-50%)';
			}

			tip.addEventListener( 'mouseenter', place );
			tip.addEventListener( 'focusin', place );
		} );
	}

	document.querySelectorAll( '.promo-compare-wrap' ).forEach( initTable );
} )();
