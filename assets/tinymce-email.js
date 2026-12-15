/* WP Offline Mode: TinyMCE button that inserts an obfuscated email tag. */
( function () {
	'use strict';

	var EMAIL_RE = /^[^\s@\[\]]+@[^\s@\[\]]+\.[^\s@\[\]]+$/;

	tinymce.PluginManager.add( 'offline_mode_email', function ( editor ) {
		var l10n = window.offlineModeL10n || {};

		editor.addButton( 'offline_mode_email', {
			title: l10n.emailTitle || 'Insert obfuscated email link',
			text: '@', // Visible without any icon font.
			onclick: function () {
				var selected = editor.selection.getContent( { format: 'text' } ).trim();
				var isMail = EMAIL_RE.test( selected );

				editor.windowManager.open( {
					title: l10n.emailTitle || 'Insert obfuscated email link',
					body: [
						{ type: 'textbox', name: 'email', label: l10n.emailAddress || 'Email address', value: isMail ? selected : '' },
						{ type: 'textbox', name: 'text', label: l10n.emailLinkText || 'Link text (optional)', value: isMail ? '' : selected }
					],
					onsubmit: function ( e ) {
						var email = ( e.data.email || '' ).trim();
						var text = ( e.data.text || '' ).replace( /[\[\]]/g, '' ).trim();

						if ( ! EMAIL_RE.test( email ) ) {
							editor.windowManager.alert( l10n.emailInvalid || 'Please enter a valid email address.' );
							e.preventDefault();
							return;
						}

						var tag = text
							? '[email=' + email + ']' + text + '[/email]'
							: '[email]' + email + '[/email]';

						editor.insertContent( editor.dom.encode( tag ) );
					}
				} );
			}
		} );
	} );
} )();
