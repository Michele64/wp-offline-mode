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
				text: '@', // Visible without any icon font.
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
