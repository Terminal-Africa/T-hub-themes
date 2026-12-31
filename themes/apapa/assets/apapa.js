/* Apapa: turns the headlines in a Hero section into slides, with arrows, dots and a pause button. */
( function () {
	'use strict';
	var text = window.apapaSlides || {};

	function button( name, label ) {
		var el = document.createElement( 'button' );
		el.type = 'button';
		el.className = name;
		if ( label ) {
			el.setAttribute( 'aria-label', label );
		}
		return el;
	}

	document.querySelectorAll( '.apapa-slides' ).forEach( function ( box ) {
		var slides = Array.prototype.filter.call( box.children, function ( el ) {
			return el.classList.contains( 'apapa-slide' );
		} );
		if ( slides.length < 2 ) {
			return;
		}
		var bar = document.createElement( 'div' );
		var prev = button( 'is-arrow is-prev', text.prev );
		var next = button( 'is-arrow', text.next );
		var toggle = button( 'is-toggle' );
		var still = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var playing = !! text.autoplay && ! still;
		var over = false;
		var now = 0;
		var timer;
		var dots = slides.map( function ( slide, i ) {
			var dot = button( 'is-dot', text.go + ' ' + ( i + 1 ) );
			dot.addEventListener( 'click', function () { show( i ); } );
			return dot;
		} );

		function show( i ) {
			now = ( i + slides.length ) % slides.length;
			slides.forEach( function ( slide, n ) {
				slide.classList.toggle( 'is-on', n === now );
				dots[ n ].classList.toggle( 'is-on', n === now );
				if ( n === now ) {
					dots[ n ].setAttribute( 'aria-current', 'true' );
				} else {
					dots[ n ].removeAttribute( 'aria-current' );
				}
			} );
			wait();
		}
		function wait() {
			clearTimeout( timer );
			if ( playing && ! over && ! document.hidden ) {
				timer = setTimeout( function () { show( now + 1 ); }, 6500 );
			}
		}
		function label() {
			toggle.textContent = playing ? text.pause : text.play;
		}

		prev.addEventListener( 'click', function () { show( now - 1 ); } );
		next.addEventListener( 'click', function () { show( now + 1 ); } );
		toggle.addEventListener( 'click', function () {
			playing = ! playing;
			label();
			wait();
		} );
		// Hold still while someone is reading or using the buttons.
		[ [ 'mouseenter', true ], [ 'mouseleave', false ], [ 'focusin', true ], [ 'focusout', false ] ].forEach( function ( pair ) {
			box.addEventListener( pair[ 0 ], function () {
				over = pair[ 1 ];
				wait();
			} );
		} );
		document.addEventListener( 'visibilitychange', wait );

		bar.className = 'apapa-controls';
		[ prev ].concat( dots, next, toggle ).forEach( function ( el ) { bar.appendChild( el ); } );
		box.appendChild( bar );
		box.classList.add( 'is-live' );
		label();
		show( 0 );
	} );
}() );
