/* Aneris Docsway product site: mobile menu, the yearly / lifetime price switch and the contact form. */
( function () {
	'use strict';

	var toggle = document.querySelector( '.ads-nav-toggle' );
	var nav = document.getElementById( 'ads-nav' );
	if ( toggle && nav ) {
		var setOpen = function ( open ) {
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			nav.classList.toggle( 'is-open', open );
		};
		toggle.addEventListener( 'click', function () {
			setOpen( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
		} );
		nav.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( 'a' ) ) {
				setOpen( false );
			}
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key ) {
				setOpen( false );
			}
		} );
	}

	var buttons = document.querySelectorAll( '.ads-cycle__btn' );
	var setCycle = function ( cycle ) {
		buttons.forEach( function ( b ) {
			var on = b.getAttribute( 'data-cycle' ) === cycle;
			b.classList.toggle( 'is-on', on );
			b.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
		} );
		document.querySelectorAll( '.ads-prices [data-' + cycle + ']' ).forEach( function ( el ) {
			var value = el.getAttribute( 'data-' + cycle );
			if ( 'A' === el.tagName ) {
				el.setAttribute( 'href', value );
			} else if ( el.classList.contains( 'ads-price__amount' ) ) {
				el.firstElementChild.textContent = value;
			} else {
				el.textContent = value;
			}
		} );
	};
	buttons.forEach( function ( b ) {
		b.addEventListener( 'click', function () {
			setCycle( b.getAttribute( 'data-cycle' ) );
		} );
	} );

	// Links such as "Affiliates" choose the matching topic in the contact form.
	var topic = document.getElementById( 'ads-topic' );
	document.addEventListener( 'click', function ( e ) {
		var link = e.target.closest( '[data-topic]' );
		if ( link && topic ) {
			topic.value = link.getAttribute( 'data-topic' );
		}
	} );

	// Sends the contact form without leaving the page. Without JavaScript it posts normally.
	var form = document.querySelector( '[data-ads-contact]' );
	if ( form && window.fetch && window.FormData ) {
		var status = form.querySelector( '.ads-contact__status' );
		var button = form.querySelector( 'button[type="submit"]' );
		var texts = ( window.docswaySite && window.docswaySite.messages ) || {};
		var show = function ( key ) {
			status.textContent = texts[ key ] || texts.failed || '';
			status.className = 'ads-contact__status ' + ( 'sent' === key ? 'is-sent' : 'is-error' );
		};
		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var bad = null;
			form.querySelectorAll( '[required]' ).forEach( function ( el ) {
				var ok = el.value.trim() !== '' && ( 'email' !== el.type || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( el.value.trim() ) );
				el.classList.toggle( 'is-invalid', ! ok );
				el.setAttribute( 'aria-invalid', ok ? 'false' : 'true' );
				bad = bad || ( ok ? null : el );
			} );
			if ( bad ) {
				show( 'missing' );
				bad.focus();
				return;
			}
			var data = new FormData( form );
			data.append( 'ajax', '1' );
			button.disabled = true;
			fetch( form.getAttribute( 'action' ), { method: 'POST', body: data, credentials: 'same-origin' } )
				.then( function ( r ) {
					return r.json();
				} )
				.then( function ( json ) {
					show( json && json.result ? json.result : 'failed' );
					if ( json && 'sent' === json.result ) {
						form.querySelectorAll( 'input[type="text"], input[type="email"], input[type="url"], textarea' ).forEach( function ( el ) {
							if ( 'ads_company' !== el.name ) {
								el.value = '';
							}
						} );
					}
				} )
				.catch( function () {
					show( 'failed' );
				} )
				.then( function () {
					button.disabled = false;
				} );
		} );
	}
}() );
