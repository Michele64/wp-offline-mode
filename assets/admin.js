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

	/* Bypass link: random code word and a live preview of the link to share. */
	var $code = $( '#om-bypass-code' );
	var $link = $( '#om-bypass-link' );

	$( '#om-bypass-generate' ).on( 'click', function ( e ) {
		e.preventDefault();

		// No 0/O/1/l/I, so the code can be read out over the phone.
		var chars  = 'abcdefghijkmnopqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
		var bytes  = new Uint32Array( 20 );
		var result = '';

		window.crypto.getRandomValues( bytes );

		for ( var i = 0; i < bytes.length; i++ ) {
			result += chars.charAt( bytes[ i ] % chars.length );
		}

		$code.val( result );

		if ( $link.length ) {
			$link.val( offlineModeL10n.homeUrl + '?offline-mode-key=' + encodeURIComponent( result ) );
			$( '#om-bypass-link-wrap' ).show();
		}
	} );

	$link.on( 'focus', function () {
		this.select();
	} );
} );

