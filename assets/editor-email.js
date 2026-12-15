/* WP Offline Mode: email buttons (visual + text tab) that insert an obfuscated [email] tag. */
( function () {
	'use strict';

	var EDITOR_ID = 'offline_mode_text';
	var EMAIL_RE = /^[^\s@\[\]]+@[^\s@\[\]]+\.[^\s@\[\]]+$/;
	var l10n = window.offlineModeL10n || {};

	function buildTag( email, text ) {
		text = ( text || '' ).replace( /[\[\]]/g, '' ).trim();
		return text ? '[email=' + email + ']' + text + '[/email]' : '[email]' + email + '[/email]';
	}

	/* Visual tab: add the button to every editor with our ID before it is rendered. */
	if ( window.tinymce && tinymce.on ) {
		tinymce.on( 'AddEditor', function ( e ) {
			var editor = e.editor;
			if ( ! editor || EDITOR_ID !== editor.id ) {
				return;
			}

			editor.addButton( 'offline_mode_email', {
				// Envelope as an inline SVG: visible without any icon font.
				image: 'data:image/svg+xml;utf8,' + encodeURIComponent( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" width="20" height="20"><path fill="#50575e" d="M2 4h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1zm.8 1.8v.4L10 11l7.2-4.8v-.4zm14.4 2.5L10 13.1 2.8 8.3v5.9h14.4z"/></svg>' ),
				tooltip: l10n.emailTitle || 'Insert obfuscated email link',
				onclick: function () {
					var selected = editor.selection.getContent( { format: 'text' } ).trim();
					var isMail = EMAIL_RE.test( selected );

					editor.windowManager.open( {
						title: l10n.emailTitle || 'Insert obfuscated email link',
						body: [
							{ type: 'textbox', name: 'email', label: l10n.emailAddress || 'Email address', value: isMail ? selected : '' },
							{ type: 'textbox', name: 'text', label: l10n.emailLinkText || 'Link text (optional)', value: isMail ? '' : selected }
						],
						onsubmit: function ( ev ) {
							var email = ( ev.data.email || '' ).trim();
							if ( ! EMAIL_RE.test( email ) ) {
								editor.windowManager.alert( l10n.emailInvalid || 'Please enter a valid email address.' );
								ev.preventDefault();
								return;
							}
							editor.insertContent( editor.dom.encode( buildTag( email, ev.data.text ) ) );
						}
					} );
				}
			} );

			var s = editor.settings;
			var key = s.toolbar1 ? 'toolbar1' : 'toolbar';
			var bar = s[ key ] || '';
			if ( bar.indexOf( 'offline_mode_email' ) === -1 ) {
				s[ key ] = /\blink\b/.test( bar ) ? bar.replace( /\blink\b/, 'link offline_mode_email' ) : ( bar ? bar + ' offline_mode_email' : 'offline_mode_email' );
			}
		} );
	}

	/* Text tab: quicktags button. */
	if ( window.QTags ) {
		QTags.addButton( 'offline_mode_email', '@ email', function () {
			var email = window.prompt( l10n.emailAddress || 'Email address', '' );
			if ( null === email ) {
				return;
			}
			email = email.trim();
			if ( ! EMAIL_RE.test( email ) ) {
				window.alert( l10n.emailInvalid || 'Please enter a valid email address.' );
				return;
			}
			var text = window.prompt( l10n.emailLinkText || 'Link text (optional)', '' );
			QTags.insertContent( buildTag( email, text ) );
		}, '', '', l10n.emailTitle || 'Insert obfuscated email link', 100, EDITOR_ID );
	}
} )();
