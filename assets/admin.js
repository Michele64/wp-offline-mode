/* Offline-Modus: media picker for the background image. */
jQuery( function ( $ ) {
	var frame;
	var $id      = $( '#om-image-id' );
	var $preview = $( '#om-image-preview' );
	var $remove  = $( '#om-image-remove' );

	$( '#om-image-select' ).on( 'click', function ( e ) {
		e.preventDefault();

		if ( frame ) {
			frame.open();
			return;
		}

		frame = wp.media( {
			title: offlineModeL10n.frameTitle,
			button: { text: offlineModeL10n.frameButton },
			library: { type: 'image' },
			multiple: false
		} );

		frame.on( 'select', function () {
			var att   = frame.state().get( 'selection' ).first().toJSON();
			var url   = ( att.sizes && att.sizes.medium ) ? att.sizes.medium.url : att.url;

			$id.val( att.id );
			$preview.find( 'img' ).attr( 'src', url );
			$preview.show();
			$remove.show();
		} );

		frame.open();
	} );

	$remove.on( 'click', function ( e ) {
		e.preventDefault();
		$id.val( 0 );
		$preview.hide().find( 'img' ).attr( 'src', '' );
		$remove.hide();
	} );
} );

/* Email button for the "Text" (HTML) tab of the editor. */
( function () {
	'use strict';

	if ( typeof QTags === 'undefined' || typeof offlineModeL10n === 'undefined' ) {
		return;
	}

	var EMAIL_RE = /^[^\s@\[\]]+@[^\s@\[\]]+\.[^\s@\[\]]+$/;

	QTags.addButton( 'offline_mode_email', '@ email', function () {
		var email = window.prompt( offlineModeL10n.emailAddress, '' );
		if ( null === email ) {
			return;
		}
		email = email.trim();
		if ( ! EMAIL_RE.test( email ) ) {
			window.alert( offlineModeL10n.emailInvalid );
			return;
		}
		var text = window.prompt( offlineModeL10n.emailLinkText, '' );
		text = ( text || '' ).replace( /[\[\]]/g, '' ).trim();
		QTags.insertContent( text ? '[email=' + email + ']' + text + '[/email]' : '[email]' + email + '[/email]' );
	}, '', '', offlineModeL10n.emailTitle, 100, 'offline_mode_text' );
} )();
