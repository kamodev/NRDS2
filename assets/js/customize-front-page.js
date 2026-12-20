/**
 * Appearance → Customize → Front Page.
 *
 * - Hero controls show only while they apply (the show_if rules from
 *   inc/front-page.php, passed in as nrdsFrontPage.conditions).
 * - The preview moves to the front page when the panel opens.
 * - The sections editor adds, removes, duplicates and reorders sections and
 *   their items, opens the Media Library for image and video fields, shows
 *   each field only while it applies (data-show-if), and copies everything
 *   into the nrds_front_page[sections] setting so the preview refreshes.
 *
 * New sections and items are copied from the <script type="text/html">
 * templates printed by inc/customize-front-page.php, with __S__ (section key)
 * and __I__ (item key) replaced by new keys. Keys only need to be unique:
 * the order saved is the order on screen.
 *
 * @param {jQuery} $   jQuery.
 * @param {Object} api wp.customize.
 */
( function( $, api ) {
	'use strict';

	const i18n = window.nrdsFrontPage || {};
	const SETTING = 'nrds_front_page[sections]';
	let counter = 0;
	let $builder = $();
	let syncTimer = null;

	function newKey() {
		counter += 1;
		return 'n' + Date.now().toString( 36 ) + counter;
	}

	/* ---------- Hero controls: show only when they apply ---------- */

	function initHeroConditions() {
		const conditions = i18n.conditions || {};

		// Shown when its own rule passes and the control it depends on is shown too.
		function applies( controlId ) {
			const rule = conditions[ controlId ];
			if ( ! rule ) {
				return true;
			}
			const setting = api( rule.setting );
			if ( ! setting || rule.values.indexOf( String( setting.get() ) ) === -1 ) {
				return false;
			}
			const parent = 'nrds_fp_hero_' + rule.setting.replace( /^nrds_front_page\[hero\]\[|\]$/g, '' );
			return applies( parent );
		}

		Object.keys( conditions ).forEach( function( controlId ) {
			api.control( controlId, function( control ) {
				// The preview reports every control as active after each refresh;
				// validate keeps the rule in charge.
				control.active.validate = function() {
					return applies( controlId );
				};
				control.active.set( applies( controlId ) );
			} );
		} );

		const watched = {};
		Object.keys( conditions ).forEach( function( controlId ) {
			watched[ conditions[ controlId ].setting ] = true;
		} );
		Object.keys( watched ).forEach( function( settingId ) {
			api( settingId, function( setting ) {
				setting.bind( function() {
					Object.keys( conditions ).forEach( function( controlId ) {
						const control = api.control( controlId );
						if ( control ) {
							control.active.set( applies( controlId ) );
						}
					} );
				} );
			} );
		} );
	}

	/* ---------- Preview the front page while the panel is open ---------- */

	function initPreviewUrl() {
		api.panel( 'nrds_front_page', function( panel ) {
			panel.expanded.bind( function( expanded ) {
				if ( expanded && i18n.homeUrl && api.previewer.previewUrl.get() !== i18n.homeUrl ) {
					api.previewer.previewUrl.set( i18n.homeUrl );
				}
			} );
		} );

		$( document ).on( 'click', '.nrds-fp-focus-section', function( e ) {
			e.preventDefault();
			const section = api.section( $( this ).data( 'section' ) );
			if ( section ) {
				section.focus();
			}
		} );

		$( document ).on( 'click', '.nrds-fp-load-starter', function( e ) {
			// eslint-disable-next-line no-alert
			if ( ! window.confirm( $( this ).data( 'confirm' ) ) ) {
				e.preventDefault();
				return;
			}
			// Leaving the Customizer: don't ask about unsaved changes, the confirm above did.
			api.state( 'saved' ).set( true );
		} );
	}

	/* ---------- Sections: copy the editor into the setting ---------- */

	function key( input ) {
		const match = /\[([^\]]*)\]$/.exec( input.name );
		return match ? match[ 1 ] : '';
	}

	// Fields that belong directly to a scope (a section body or an item), not to a nested item.
	function ownFields( $scope, selector ) {
		return $scope.find( selector ).filter( function() {
			return $( this ).closest( '.nrds-fp-scope' )[ 0 ] === $scope[ 0 ];
		} );
	}

	function collect() {
		const sections = [];
		$builder.find( '.nrds-fp-sections > .nrds-fp-section' ).each( function() {
			const $body = $( this ).children( '.nrds-fp-section__body' );
			const section = {};
			ownFields( $body, '[name]' ).each( function() {
				section[ key( this ) ] = $( this ).val();
			} );
			const $items = $body.find( '.nrds-fp-items' );
			if ( $items.length ) {
				section.items = [];
				$items.children( '.nrds-fp-item' ).each( function() {
					const item = {};
					$( this ).find( '[name]' ).each( function() {
						item[ key( this ) ] = $( this ).val();
					} );
					section.items.push( item );
				} );
			}
			sections.push( section );
		} );
		return sections;
	}

	// Typing fires often; copy at most every 400ms.
	function sync( now ) {
		clearTimeout( syncTimer );
		const run = function() {
			api( SETTING ).set( collect() );
		};
		if ( now ) {
			run();
		} else {
			syncTimer = setTimeout( run, 400 );
		}
	}

	/* ---------- Sections: show fields only when they apply ---------- */

	function scopeOf( el ) {
		return $( el ).closest( '.nrds-fp-scope' );
	}

	function updateConditions( $scope ) {
		ownFields( $scope, '[data-show-if]' ).each( function() {
			const rule = String( $( this ).data( 'show-if' ) ).split( ':' );
			const $control = ownFields( $scope, '[data-field="' + rule[ 0 ] + '"]' );
			const show = $control.length && rule[ 1 ].split( ',' ).indexOf( String( $control.val() ) ) !== -1;
			$( this ).toggle( !! show );
		} );
	}

	function initConditions( $root ) {
		$root.find( '.nrds-fp-scope' ).addBack( '.nrds-fp-scope' ).each( function() {
			updateConditions( $( this ) );
		} );
	}

	/* ---------- Sections: color pickers and media ---------- */

	function initColors( $root ) {
		$root.find( '.nrds-fp-color' ).each( function() {
			if ( ! $( this ).closest( '.wp-picker-container' ).length ) {
				const input = this;
				$( this ).wpColorPicker( {
					change: function( event, ui ) {
						// The picker updates the input after this callback.
						$( input ).val( ui.color.toString() );
						sync();
					},
					clear: function() {
						sync();
					},
				} );
			}
		} );
	}

	function init( $root ) {
		initColors( $root );
		initConditions( $root );
	}

	function initMedia() {
		$builder.on( 'click', '.nrds-fp-media__select', function( e ) {
			e.preventDefault();
			const $field = $( this ).closest( '.nrds-fp-media' );
			const video = 'video' === $field.data( 'kind' );
			const frame = window.wp.media( {
				title: video ? i18n.pickVideo : i18n.pickImage,
				button: { text: i18n.use || 'Use this' },
				library: { type: video ? 'video' : 'image' },
				multiple: false,
			} );
			frame.on( 'select', function() {
				const file = frame.state().get( 'selection' ).first().toJSON();
				$field.find( '.nrds-fp-media__id' ).val( file.id );
				if ( video ) {
					$field.find( '.nrds-fp-media__file' ).text( file.filename || file.title ).prop( 'hidden', false );
				} else {
					const url = file.sizes && file.sizes.medium ? file.sizes.medium.url : file.url;
					$field.find( 'img' ).attr( 'src', url ).prop( 'hidden', false );
				}
				$field.find( '.nrds-fp-media__empty' ).prop( 'hidden', true );
				$field.find( '.nrds-fp-media__remove' ).prop( 'hidden', false );
				$field.find( '.nrds-fp-media__select' ).text( i18n.replace || 'Replace' );
				sync( true );
			} );
			frame.open();
		} );

		$builder.on( 'click', '.nrds-fp-media__remove', function( e ) {
			e.preventDefault();
			const $field = $( this ).closest( '.nrds-fp-media' );
			const video = 'video' === $field.data( 'kind' );
			$field.find( '.nrds-fp-media__id' ).val( '' );
			$field.find( 'img' ).attr( 'src', '' ).prop( 'hidden', true );
			$field.find( '.nrds-fp-media__file' ).text( '' ).prop( 'hidden', true );
			$field.find( '.nrds-fp-media__empty' ).prop( 'hidden', false );
			$( this ).prop( 'hidden', true );
			$field.find( '.nrds-fp-media__select' ).text( video ? i18n.pickVideo : i18n.pickImage ).trigger( 'focus' );
			sync( true );
		} );
	}

	/* ---------- Sections: add, move, duplicate, remove ---------- */

	function fromTemplate( id, replacements ) {
		let html = $( '#' + id ).html() || '';
		Object.keys( replacements ).forEach( function( token ) {
			html = html.split( token ).join( replacements[ token ] );
		} );
		return $( $.parseHTML( html.trim() ) );
	}

	function updateEmpty() {
		$builder.find( '.nrds-fp-empty' ).prop( 'hidden', $builder.find( '.nrds-fp-sections .nrds-fp-section' ).length > 0 );
	}

	function setOpen( $section, open ) {
		$section.toggleClass( 'is-open', open );
		$section.find( '.nrds-fp-section__toggle' ).first().attr( 'aria-expanded', open ? 'true' : 'false' );
		$section.find( '.nrds-fp-section__body' ).first().prop( 'hidden', ! open );
	}

	function addSection( type, $after ) {
		const $section = fromTemplate( 'nrds-fp-tpl-section-' + type, { __S__: newKey() } );
		if ( $after && $after.length ) {
			$section.insertAfter( $after );
		} else {
			$builder.find( '.nrds-fp-sections' ).append( $section );
		}
		init( $section );
		updateEmpty();
		return $section;
	}

	function updateAddItem( $items ) {
		const max = parseInt( $items.data( 'max' ), 10 ) || 99;
		$items.siblings( '.nrds-fp-add-item' ).prop( 'disabled', $items.children( '.nrds-fp-item' ).length >= max );
	}

	function addItem( $items ) {
		const max = parseInt( $items.data( 'max' ), 10 ) || 99;
		if ( $items.children( '.nrds-fp-item' ).length >= max ) {
			return null;
		}
		const $item = fromTemplate( 'nrds-fp-tpl-item-' + $items.data( 'type' ), {
			__S__: String( $items.data( 'section-key' ) ),
			__I__: newKey(),
		} );
		$items.append( $item );
		init( $item );
		updateAddItem( $items );
		return $item;
	}

	// Copy a section: a fresh section of the same type with the same number
	// of items, then every value copied across in order.
	function duplicateSection( $source ) {
		const $copy = addSection( $source.data( 'type' ), $source );
		const $items = $copy.find( '.nrds-fp-items' );
		$source.find( '.nrds-fp-item' ).each( function() {
			addItem( $items );
		} );

		const $to = $copy.find( '[name]' );
		$source.find( '[name]' ).each( function( index ) {
			const $target = $to.eq( index );
			if ( ! $target.length || ( 'hidden' === this.type && /\[type\]$/.test( this.name ) ) ) {
				return;
			}
			$target.val( $( this ).val() );
			if ( $target.hasClass( 'nrds-fp-color' ) ) {
				$target.wpColorPicker( 'color', $( this ).val() || '' );
			}
		} );

		// Media previews.
		$source.find( '.nrds-fp-media' ).each( function( index ) {
			const $target = $copy.find( '.nrds-fp-media' ).eq( index );
			$target.find( '.nrds-fp-media__preview' ).html( $( this ).find( '.nrds-fp-media__preview' ).html() );
			$target.find( '.nrds-fp-media__remove' ).prop( 'hidden', $( this ).find( '.nrds-fp-media__remove' ).prop( 'hidden' ) );
			$target.find( '.nrds-fp-media__select' ).text( $( this ).find( '.nrds-fp-media__select' ).text() );
		} );

		$copy.find( '[data-title-source]' ).trigger( 'input' );
		$copy.find( '[data-field="visible"]' ).trigger( 'change' );
		initConditions( $copy );
		setOpen( $source, false );
		return $copy;
	}

	function initSections() {
		$builder.on( 'click', '.nrds-fp-section__toggle', function() {
			const $section = $( this ).closest( '.nrds-fp-section' );
			setOpen( $section, ! $section.hasClass( 'is-open' ) );
		} );

		$builder.on( 'click', '.nrds-fp-add-section', function() {
			const $section = addSection( $builder.find( '#nrds-fp-add-type' ).val() );
			sync( true );
			$section.find( '.nrds-fp-section__toggle' ).trigger( 'focus' );
			$section[ 0 ].scrollIntoView( { behavior: 'smooth', block: 'start' } );
		} );

		$builder.on( 'click', '.nrds-fp-add-item', function() {
			const $item = addItem( $( this ).siblings( '.nrds-fp-items' ) );
			if ( $item ) {
				sync( true );
				$item.find( 'input, textarea, select' ).filter( ':visible' ).first().trigger( 'focus' );
			}
		} );

		$builder.on( 'click', '.nrds-fp-move', function() {
			const what = $( this ).data( 'what' );
			const $box = $( this ).closest( 'section' === what ? '.nrds-fp-section' : '.nrds-fp-item' );
			if ( 'up' === $( this ).data( 'move' ) ) {
				$box.prev( '.nrds-fp-section, .nrds-fp-item' ).before( $box );
			} else {
				$box.next( '.nrds-fp-section, .nrds-fp-item' ).after( $box );
			}
			$( this ).trigger( 'focus' );
			sync( true );
		} );

		$builder.on( 'click', '.nrds-fp-duplicate', function() {
			const $copy = duplicateSection( $( this ).closest( '.nrds-fp-section' ) );
			sync( true );
			$copy.find( '.nrds-fp-section__toggle' ).trigger( 'focus' );
		} );

		$builder.on( 'click', '.nrds-fp-remove', function() {
			if ( 'section' === $( this ).data( 'what' ) ) {
				// eslint-disable-next-line no-alert
				if ( ! window.confirm( i18n.removeSection || 'Remove this section?' ) ) {
					return;
				}
				$( this ).closest( '.nrds-fp-section' ).remove();
				updateEmpty();
			} else {
				const $items = $( this ).closest( '.nrds-fp-items' );
				$( this ).closest( '.nrds-fp-item' ).remove();
				updateAddItem( $items );
			}
			sync( true );
		} );

		// Keep the title in a section's or item's bar in step with its heading.
		$builder.on( 'input', '[data-title-source]', function() {
			const $item = $( this ).closest( '.nrds-fp-item' );
			const text = String( $( this ).val() ).replace( /\*/g, '' );
			if ( $item.length ) {
				const $title = $item.find( '.nrds-fp-item__title' );
				$title.text( text || $title.data( 'empty' ) );
			} else {
				$( this ).closest( '.nrds-fp-section' ).find( '.nrds-fp-section__title' ).first().text( text );
			}
		} );

		$builder.on( 'change', '[data-field="visible"]', function() {
			if ( scopeOf( this ).hasClass( 'nrds-fp-section__body' ) ) {
				$( this ).closest( '.nrds-fp-section' ).toggleClass( 'is-hidden', 'hide' === $( this ).val() );
			}
		} );

		$builder.on( 'change', 'select[data-field]', function() {
			updateConditions( scopeOf( this ) );
		} );

		// Any edit updates the setting.
		$builder.on( 'input', 'input[type="text"], input[type="url"], input[type="number"], textarea', function() {
			sync();
		} );
		$builder.on( 'change', 'select, input[type="number"]', function() {
			sync( true );
		} );

		$builder.find( '.nrds-fp-items' ).each( function() {
			updateAddItem( $( this ) );
		} );
	}

	/* ---------- Start ---------- */

	api.bind( 'ready', function() {
		initHeroConditions();
		initPreviewUrl();

		api.control( 'nrds_fp_sections', function( control ) {
			control.deferred.embedded.done( function() {
				$builder = control.container.find( '.nrds-fp-builder' );
				init( $builder );
				initMedia();
				initSections();
				updateEmpty();
			} );
		} );
	} );
}( jQuery, wp.customize ) );
