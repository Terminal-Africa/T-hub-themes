/**
 * Hero shipment map interactivity. No build step, no framework — each
 * point is a real <button>, so click AND keyboard (Enter/Space) both work
 * for free. Clicking a point moves the status card under it and swaps its
 * content between "shipment en route" and "this is the origin".
 */
( function () {
	function escapeHtml( str ) {
		var div = document.createElement( 'div' );
		div.textContent = str || '';
		return div.innerHTML;
	}

	function initHeroMap( wrap ) {
		var card = wrap.querySelector( '[data-bole-hero-card]' );
		if ( ! card ) {
			return;
		}

		var originBtn = wrap.querySelector( '[data-is-origin="1"]' );
		var originLabel = originBtn ? originBtn.getAttribute( 'data-label' ) || '' : '';

		wrap.querySelectorAll( '.bole-map-point' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				activate( btn );
			} );
		} );

		function activate( btn ) {
			card.style.left = btn.style.left;
			card.style.top = btn.style.top;

			if ( btn.getAttribute( 'data-is-origin' ) === '1' ) {
				card.innerHTML =
					'<div class="bole-hero__card-origin">' +
						'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12l9-9 9 9"/><path d="M5 10v10a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-4h4v4a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1V10"/></svg>' +
						'<div class="bole-hero__card-origin-label">' + escapeHtml( btn.getAttribute( 'data-label' ) ) + '</div>' +
					'</div>' +
					'<div class="bole-hero__card-origin-caption">Origin</div>';
				return;
			}

			var shipment = btn.getAttribute( 'data-shipment' ) || '';
			var status = btn.getAttribute( 'data-status' ) || '';
			var color = btn.getAttribute( 'data-color' ) || '#FD6500';
			var label = btn.getAttribute( 'data-label' ) || '';

			card.innerHTML =
				'<div class="bole-hero__card-status">' +
					'<span class="bole-hero__card-dot" style="background:' + color + '"></span>' +
					escapeHtml( status ) + ( shipment ? ' · ' + escapeHtml( shipment ) : '' ) +
				'</div>' +
				'<div class="bole-hero__card-route">' + escapeHtml( originLabel ) + ' → ' + escapeHtml( label ) + '</div>';
		}
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		document.querySelectorAll( '[data-bole-hero-map]' ).forEach( initHeroMap );
	} );
} )();
