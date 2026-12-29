/* Header over the photo, and the arrows on the services row. */
( function () {
	var body = document.body;
	if ( body.classList.contains( 'atmo-over' ) ) {
		var stick = function () { body.classList.toggle( 'atmo-stuck', window.scrollY > 24 ); };
		addEventListener( 'scroll', stick, { passive: true } );
		stick();
	}
	document.querySelectorAll( '.atmo-rail' ).forEach( function ( rail ) {
		var track = rail.querySelector( '.atmo-rail__track' );
		var nav = rail.querySelector( '.atmo-rail__nav' );
		var buttons = nav.querySelectorAll( 'button' );
		var update = function () {
			var max = track.scrollWidth - track.clientWidth;
			nav.hidden = max < 8;
			buttons[ 0 ].disabled = track.scrollLeft < 8;
			buttons[ 1 ].disabled = track.scrollLeft > max - 8;
		};
		buttons.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				var calm = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
				track.scrollBy( { left: button.dataset.rail * track.clientWidth * 0.8, behavior: calm ? 'auto' : 'smooth' } );
			} );
		} );
		track.addEventListener( 'scroll', update, { passive: true } );
		new ResizeObserver( update ).observe( track );
		update();
	} );
} )();
