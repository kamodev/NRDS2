/**
 * [amelia_team_grid] filters (inc/integrations/amelia-team-grid.php).
 *
 * Location and service buttons toggle on and off. A card shows when it
 * matches any selected location and any selected service; "All" clears the
 * selection.
 */
( function() {
	function readList( card, attr ) {
		try {
			return JSON.parse( card.getAttribute( attr ) || '[]' );
		} catch {
			return [];
		}
	}

	function setUp( root ) {
		const allBtn = root.querySelector( '.amelia-filter-btn[data-filter-type="all"]' );
		if ( ! allBtn ) {
			return; // No filter bar on this grid.
		}
		const filterBtns = root.querySelectorAll( '.amelia-filter-btn:not([data-filter-type="all"])' );
		const cards = root.querySelectorAll( '.amelia-team-card' );
		const emptyMsg = root.querySelector( '.amelia-team-empty' );
		const selected = { location: new Set(), service: new Set() };

		function matches( list, chosen ) {
			return chosen.size === 0 || list.some( ( item ) => chosen.has( item ) );
		}

		function sync() {
			const noneSelected = selected.location.size === 0 && selected.service.size === 0;
			allBtn.classList.toggle( 'is-active', noneSelected );
			allBtn.setAttribute( 'aria-pressed', noneSelected ? 'true' : 'false' );

			filterBtns.forEach( ( btn ) => {
				const chosen = selected[ btn.dataset.filterType ];
				const active = !! chosen && chosen.has( btn.dataset.filterValue );
				btn.classList.toggle( 'is-active', active );
				btn.setAttribute( 'aria-pressed', active ? 'true' : 'false' );
			} );

			let visible = 0;
			cards.forEach( ( card ) => {
				const show = matches( readList( card, 'data-locations' ), selected.location ) &&
					matches( readList( card, 'data-services' ), selected.service );
				card.hidden = ! show;
				if ( show ) {
					visible++;
				}
			} );

			if ( emptyMsg ) {
				emptyMsg.hidden = visible > 0;
			}
		}

		allBtn.addEventListener( 'click', () => {
			selected.location.clear();
			selected.service.clear();
			sync();
		} );

		filterBtns.forEach( ( btn ) => {
			btn.addEventListener( 'click', () => {
				const chosen = selected[ btn.dataset.filterType ];
				const value = btn.dataset.filterValue;
				if ( ! chosen ) {
					return;
				}
				if ( chosen.has( value ) ) {
					chosen.delete( value );
				} else {
					chosen.add( value );
				}
				sync();
			} );
		} );
	}

	function init() {
		document.querySelectorAll( '.amelia-team-wrapper' ).forEach( setUp );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
