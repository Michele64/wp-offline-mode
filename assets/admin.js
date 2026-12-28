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

	/*
	 * Height of the text field: remember the height the user dragged it to (per
	 * browser), so the settings page looks the same on the next visit.
	 */
	var HEIGHT_KEY = 'offlineModeTextHeight';
	var $area      = $( '#offline_mode_text' );

	function readHeight() {
		try {
			var px = parseInt( window.localStorage.getItem( HEIGHT_KEY ), 10 );
			return ( px > 120 ) ? px : 0;
		} catch ( e ) {
			return 0;
		}
	}

	function saveHeight( px ) {
		if ( px > 120 ) {
			try {
				window.localStorage.setItem( HEIGHT_KEY, String( Math.round( px ) ) );
			} catch ( e ) {}
		}
	}

	var savedHeight = readHeight();

	if ( $area.length ) {
		if ( savedHeight ) {
			$area.css( 'height', savedHeight + 'px' );
		}
		$area.on( 'mouseup', function () {
			saveHeight( $area.height() );
		} );
	}

	$( document ).on( 'tinymce-editor-init', function ( event, editor ) {
		if ( 'offline_mode_text' !== editor.id ) {
			return;
		}
		if ( savedHeight && editor.theme && editor.theme.resizeTo ) {
			editor.theme.resizeTo( editor.getContainer().offsetWidth, savedHeight );
		}
		editor.on( 'ResizeEditor', function () {
			if ( editor.getContentAreaContainer ) {
				saveHeight( editor.getContentAreaContainer().offsetHeight );
			}
		} );
	} );
} );

