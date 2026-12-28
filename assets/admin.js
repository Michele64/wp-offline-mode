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

