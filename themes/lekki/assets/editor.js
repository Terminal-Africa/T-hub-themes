( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var SSR = wp.serverSideRender;
	var Inspector = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var C = wp.components;

	function preview( name, attrs ) {
		return el( 'div', { style: { pointerEvents: 'none' } }, el( SSR, { block: name, attributes: attrs } ) );
	}
	function note( text ) {
		return el( C.PanelBody, { title: __( 'Where this content comes from', 'forma-studio' ) }, el( 'p', null, text ) );
	}
	function reg( name, title, icon, help, fields ) {
		wp.blocks.registerBlockType( name, {
			apiVersion: 2,
			title: title,
			icon: icon,
			category: 'widgets',
			supports: { html: false },
			edit: function ( props ) {
				var controls = ( fields || [] ).map( function ( f ) {
					var Ctrl = f.type === 'select' ? C.SelectControl : ( f.type === 'textarea' ? C.TextareaControl : ( f.type === 'toggle' ? C.ToggleControl : C.TextControl ) );
					return el( Ctrl, {
						key: f.key, label: f.label, help: f.help, options: f.options,
						value: props.attributes[ f.key ], checked: !! props.attributes[ f.key ],
						onChange: function ( v ) { var o = {}; o[ f.key ] = v; props.setAttributes( o ); }
					} );
				} );
				return el( 'div', useBlockProps(),
					el( Inspector, null,
						controls.length ? el( C.PanelBody, { title: __( 'Settings', 'forma-studio' ) }, controls ) : null,
						help ? note( help ) : null
					),
					preview( name, props.attributes )
				);
			},
			save: function () { return null; }
		} );
	}

	reg( 'thub/services', __( 'T-Hub services', 'forma-studio' ), 'grid-view', __( 'Each card is a post under Services in the admin menu. Edit, add or remove services there. Pick each icon there too.', 'forma-studio' ), [
		{ key: 'compact', label: __( 'Short cards with icons, linking to the Services page', 'forma-studio' ), type: 'toggle' }
	] );
	reg( 'thub/contact', __( 'T-Hub contact details and form', 'forma-studio' ), 'email', __( 'Phone, email, address and hours come from Site Settings > Contact. The form is the WPForms shortcode in Site Settings > Contact form.', 'forma-studio' ) );
	reg( 'thub/legal', __( 'T-Hub legal text', 'forma-studio' ), 'media-text', __( 'Shared legal text. Company name, country and data law come from Site Settings > Legal.', 'forma-studio' ), [
		{ key: 'type', label: __( 'Document', 'forma-studio' ), type: 'select', options: [ { label: __( 'Privacy Policy', 'forma-studio' ), value: 'privacy' }, { label: __( 'Terms of Use', 'forma-studio' ), value: 'terms' } ] }
	] );
	reg( 'thub/hero-visual', __( 'T-Hub tracking card', 'forma-studio' ), 'location-alt', null, [
		{ key: 'from', label: __( 'From (code)', 'forma-studio' ) },
		{ key: 'to', label: __( 'To (code)', 'forma-studio' ) },
		{ key: 'number', label: __( 'Tracking number', 'forma-studio' ) },
		{ key: 'eta', label: __( 'Estimated delivery', 'forma-studio' ) }
	] );
	reg( 'thub/ticker', __( 'T-Hub scrolling ticker', 'forma-studio' ), 'controls-forward', null, [
		{ key: 'items', label: __( 'Items (one per line)', 'forma-studio' ), type: 'textarea' }
	] );

	// Landing-layout styles are scoped to .forma-landing on the site; add it in the editor too.
	wp.domReady( function () {
		var tag = function () {
			document.querySelectorAll( '.editor-styles-wrapper' ).forEach( function ( n ) { n.classList.add( 'forma-landing' ); } );
			var f = document.querySelector( 'iframe[name="editor-canvas"]' );
			if ( f && f.contentDocument && f.contentDocument.body ) { f.contentDocument.body.classList.add( 'forma-landing' ); }
		};
		tag();
		setInterval( tag, 1500 );
	} );
} )( window.wp );
