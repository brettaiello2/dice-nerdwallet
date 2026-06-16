( function () {
	var btn = document.querySelector( '.dice-loop__load-more' );
	var grid = document.querySelector( '.dice-loop__grid' );

	if ( ! btn || ! grid || typeof diceLoop === 'undefined' ) {
		return;
	}

	btn.addEventListener( 'click', function () {
		var current  = parseInt( btn.dataset.page, 10 ) || 1;
		var maxPages = parseInt( btn.dataset.maxPages, 10 ) || 1;
		var perPage  = parseInt( btn.dataset.perPage, 10 ) || 6;
		var next     = current + 1;

		if ( next > maxPages ) {
			btn.remove();
			return;
		}

		var label = btn.textContent;
		btn.disabled = true;
		btn.classList.add( 'is-loading' );
		btn.textContent = 'Loading…';

		var body = new URLSearchParams();
		body.append( 'action', 'dice_load_more' );
		body.append( 'nonce', diceLoop.nonce );
		body.append( 'page', next );
		body.append( 'per_page', perPage );

		function reset() {
			btn.disabled = false;
			btn.classList.remove( 'is-loading' );
			btn.textContent = label;
		}

		fetch( diceLoop.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
			body: body.toString()
		} )
			.then( function ( res ) {
				return res.json();
			} )
			.then( function ( data ) {
				if ( ! data || ! data.success || ! data.data || ! data.data.html ) {
					reset();
					return;
				}

				// Mark where the new cards start, for focus management.
				var firstNew = grid.children.length;
				grid.insertAdjacentHTML( 'beforeend', data.data.html );

				btn.dataset.page = next;

				var totalPages = data.data.max_pages || maxPages;
				if ( next >= totalPages ) {
					btn.remove();
				} else {
					reset();
				}

				// Move focus to the first newly loaded card for keyboard/screen-reader users.
				var newCard = grid.children[ firstNew ];
				if ( newCard ) {
					var link = newCard.querySelector( '.dice-card__title a' );
					if ( link ) {
						link.setAttribute( 'tabindex', '-1' );
						link.focus();
					}
				}
			} )
			.catch( function () {
				reset();
			} );
	} );
} )();
