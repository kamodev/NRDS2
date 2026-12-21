<?php
/**
 * Appearance → Customize → Front Page: the layout choice, the hero (one
 * Customizer section per group of fields, all native controls) and the
 * sections editor (one custom control). Fields come from the definitions in
 * inc/front-page.php, and everything is stored in the nrds_front_page option.
 *
 * The script, assets/js/customize-front-page.js, shows each hero control
 * only when it applies, and runs the sections editor: it adds, removes,
 * duplicates and reorders sections and items and copies them into the
 * Customizer setting, so the preview updates as you edit.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * One field: label, input and description.
 *
 * @param string $name  Input name.
 * @param string $id    Input ID.
 * @param array  $field Field definition.
 * @param mixed  $value Current value.
 */
function nrds_fp_admin_field( $name, $id, $field, $value ) {
	$classes = array( 'nrds-fp-field', 'nrds-fp-field--' . $field['type'] );
	if ( ! empty( $field['wide'] ) || in_array( $field['type'], array( 'textarea', 'html' ), true ) ) {
		$classes[] = 'nrds-fp-field--wide';
	}
	$show_if = empty( $field['show_if'] ) ? '' : $field['show_if'][0] . ':' . implode( ',', $field['show_if'][1] );
	$labeled = ! in_array( $field['type'], array( 'image', 'video' ), true );
	?>
	<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"<?php echo $show_if ? ' data-show-if="' . esc_attr( $show_if ) . '"' : ''; ?>>
		<?php if ( $labeled ) : ?>
			<label class="nrds-fp-field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
		<?php else : ?>
			<span class="nrds-fp-field__label" id="<?php echo esc_attr( $id ); ?>-label"><?php echo esc_html( $field['label'] ); ?></span>
		<?php endif; ?>
		<?php
		switch ( $field['type'] ) {
			case 'select':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" data-field="' . esc_attr( nrds_fp_admin_field_key( $name ) ) . '">';
				foreach ( nrds_fp_field_choices( $field ) as $choice => $label ) {
					echo '<option value="' . esc_attr( $choice ) . '"' . selected( (string) $value, (string) $choice, false ) . '>' . esc_html( $label ) . '</option>';
				}
				echo '</select>';
				break;

			case 'number':
				printf(
					'<span class="nrds-fp-number"><input type="number" id="%1$s" name="%2$s" value="%3$s" min="%4$s" max="%5$s" step="%6$s" class="small-text"> %7$s</span>',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( $value ),
					esc_attr( $field['min'] ),
					esc_attr( $field['max'] ),
					esc_attr( $field['step'] ),
					esc_html( $field['unit'] )
				);
				break;

			case 'textarea':
			case 'html':
				printf(
					'<textarea id="%1$s" name="%2$s" rows="%3$d" class="large-text%4$s">%5$s</textarea>',
					esc_attr( $id ),
					esc_attr( $name ),
					'html' === $field['type'] ? 4 : 3,
					'html' === $field['type'] ? ' code' : '',
					esc_textarea( $value )
				);
				break;

			case 'color':
				printf(
					'<input type="text" id="%1$s" name="%2$s" value="%3$s" class="nrds-fp-color">',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( $value )
				);
				break;

			case 'image':
			case 'video':
				nrds_fp_admin_media( $name, $id, $field, (int) $value );
				break;

			default:
				printf(
					'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="regular-text" placeholder="%5$s"%6$s>',
					'url' === $field['type'] ? 'url' : 'text',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( $value ),
					esc_attr( isset( $field['placeholder'] ) ? $field['placeholder'] : '' ),
					in_array( nrds_fp_admin_field_key( $name ), array( 'heading', 'title', 'question', 'name' ), true ) ? ' data-title-source' : ''
				);
		}
		?>
		<?php if ( ! empty( $field['description'] ) ) : ?>
			<p class="description"><?php echo esc_html( $field['description'] ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * The field key at the end of an input name, such as "background" from
 * nrds_front_page[hero][background].
 *
 * @param string $name Input name.
 * @return string
 */
function nrds_fp_admin_field_key( $name ) {
	return preg_match( '/\[([^\[\]]+)\]$/', $name, $m ) ? $m[1] : $name;
}

/**
 * A Media Library picker for an image or video.
 *
 * @param string $name  Input name.
 * @param string $id    Field ID.
 * @param array  $field Field definition.
 * @param int    $value Attachment ID.
 */
function nrds_fp_admin_media( $name, $id, $field, $value ) {
	$is_video = 'video' === $field['type'];
	$preview  = '';
	if ( $value ) {
		$preview = $is_video ? wp_basename( (string) get_attached_file( $value ) ) : (string) wp_get_attachment_image_url( $value, 'medium' );
	}
	$value = $preview ? $value : 0;
	?>
	<div class="nrds-fp-media" data-kind="<?php echo esc_attr( $field['type'] ); ?>" role="group" aria-labelledby="<?php echo esc_attr( $id ); ?>-label">
		<div class="nrds-fp-media__preview">
			<?php if ( $is_video ) : ?>
				<span class="nrds-fp-media__file"<?php echo $preview ? '' : ' hidden'; ?>><?php echo esc_html( $preview ); ?></span>
			<?php else : ?>
				<img src="<?php echo esc_url( $preview ); ?>" alt=""<?php echo $preview ? '' : ' hidden'; ?>>
			<?php endif; ?>
			<span class="nrds-fp-media__empty"<?php echo $preview ? ' hidden' : ''; ?>><?php echo $is_video ? esc_html__( 'No video chosen', 'nrds-theme' ) : esc_html__( 'No image chosen', 'nrds-theme' ); ?></span>
		</div>
		<input type="hidden" class="nrds-fp-media__id" name="<?php echo esc_attr( $name ); ?>" value="<?php echo $value ? esc_attr( $value ) : ''; ?>">
		<button type="button" class="button nrds-fp-media__select"><?php echo $value ? esc_html__( 'Replace', 'nrds-theme' ) : ( $is_video ? esc_html__( 'Choose video', 'nrds-theme' ) : esc_html__( 'Choose image', 'nrds-theme' ) ); ?></button>
		<button type="button" class="button-link button-link-delete nrds-fp-media__remove"<?php echo $value ? '' : ' hidden'; ?>><?php esc_html_e( 'Remove', 'nrds-theme' ); ?></button>
	</div>
	<?php
}

/**
 * Fields grouped under headings.
 *
 * @param array  $fields    key => field.
 * @param array  $values    Current values.
 * @param string $name_base Input name prefix, such as nrds_front_page[hero].
 * @param string $id_base   Input ID prefix.
 * @param array  $groups    group => heading, in display order.
 */
function nrds_fp_admin_groups( $fields, $values, $name_base, $id_base, $groups ) {
	foreach ( $groups as $group => $heading ) {
		$in_group = array_filter(
			$fields,
			function ( $field ) use ( $group ) {
				return isset( $field['group'] ) && $field['group'] === $group;
			}
		);
		if ( ! $in_group ) {
			continue;
		}
		echo '<fieldset class="nrds-fp-group"><legend class="nrds-fp-group__title">' . esc_html( $heading ) . '</legend><div class="nrds-fp-fields">';
		foreach ( $in_group as $key => $field ) {
			nrds_fp_admin_field(
				$name_base . '[' . $key . ']',
				$id_base . '-' . str_replace( '_', '-', $key ),
				$field,
				isset( $values[ $key ] ) ? $values[ $key ] : nrds_fp_field_default( $field )
			);
		}
		echo '</div></fieldset>';
	}
}

/**
 * Up, down and remove buttons for a section or item.
 *
 * @param string $what 'section' or 'item'.
 */
function nrds_fp_admin_controls( $what ) {
	?>
	<span class="nrds-fp-controls">
		<button type="button" class="button-link nrds-fp-move" data-move="up" data-what="<?php echo esc_attr( $what ); ?>" aria-label="<?php esc_attr_e( 'Move up', 'nrds-theme' ); ?>" title="<?php esc_attr_e( 'Move up', 'nrds-theme' ); ?>"><span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span></button>
		<button type="button" class="button-link nrds-fp-move" data-move="down" data-what="<?php echo esc_attr( $what ); ?>" aria-label="<?php esc_attr_e( 'Move down', 'nrds-theme' ); ?>" title="<?php esc_attr_e( 'Move down', 'nrds-theme' ); ?>"><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span></button>
		<?php if ( 'section' === $what ) : ?>
			<button type="button" class="button-link nrds-fp-duplicate" aria-label="<?php esc_attr_e( 'Duplicate section', 'nrds-theme' ); ?>" title="<?php esc_attr_e( 'Duplicate', 'nrds-theme' ); ?>"><span class="dashicons dashicons-admin-page" aria-hidden="true"></span></button>
		<?php endif; ?>
		<button type="button" class="button-link button-link-delete nrds-fp-remove" data-what="<?php echo esc_attr( $what ); ?>" aria-label="<?php echo 'section' === $what ? esc_attr__( 'Remove section', 'nrds-theme' ) : esc_attr__( 'Remove', 'nrds-theme' ); ?>" title="<?php esc_attr_e( 'Remove', 'nrds-theme' ); ?>"><span class="dashicons dashicons-trash" aria-hidden="true"></span></button>
	</span>
	<?php
}

/**
 * One repeating item of a section, such as a card.
 *
 * @param string $type        Section type.
 * @param string $section_key Section key in the input names.
 * @param string $item_key    Item key in the input names.
 * @param array  $item        Item values.
 */
function nrds_fp_admin_item( $type, $section_key, $item_key, $item ) {
	$def   = nrds_fp_section_types()[ $type ]['items'];
	$name  = 'nrds_front_page[sections][' . $section_key . '][items][' . $item_key . ']';
	$id    = 'nrds-fp-' . $section_key . '-' . $item_key;
	$title = '';
	foreach ( array( 'title', 'question', 'name' ) as $key ) {
		if ( ! empty( $item[ $key ] ) ) {
			$title = $item[ $key ];
			break;
		}
	}
	?>
	<div class="nrds-fp-item">
		<div class="nrds-fp-item__bar">
			<span class="nrds-fp-item__title" data-empty="<?php echo esc_attr( $def['label'] ); ?>"><?php echo esc_html( $title ? $title : $def['label'] ); ?></span>
			<?php nrds_fp_admin_controls( 'item' ); ?>
		</div>
		<div class="nrds-fp-fields nrds-fp-scope">
			<?php
			foreach ( $def['fields'] as $key => $field ) {
				nrds_fp_admin_field( $name . '[' . $key . ']', $id . '-' . $key, $field, isset( $item[ $key ] ) ? $item[ $key ] : nrds_fp_field_default( $field ) );
			}
			?>
		</div>
	</div>
	<?php
}

/**
 * One section: a collapsible box with its fields and items.
 *
 * @param array  $section Section values (with defaults).
 * @param string $key     Section key in the input names.
 * @param bool   $open    Whether it starts open.
 */
function nrds_fp_admin_section( $section, $key, $open = false ) {
	$type  = $section['type'];
	$def   = nrds_fp_section_types()[ $type ];
	$name  = 'nrds_front_page[sections][' . $key . ']';
	$id    = 'nrds-fp-' . $key;
	$title = '' !== $section['heading'] ? str_replace( '*', '', $section['heading'] ) : '';
	?>
	<div class="nrds-fp-section<?php echo $open ? ' is-open' : ''; ?><?php echo 'hide' === $section['visible'] ? ' is-hidden' : ''; ?>" data-key="<?php echo esc_attr( $key ); ?>" data-type="<?php echo esc_attr( $type ); ?>">
		<div class="nrds-fp-section__bar">
			<button type="button" class="nrds-fp-section__toggle" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $id ); ?>-body">
				<span class="dashicons dashicons-arrow-right-alt2 nrds-fp-section__chevron" aria-hidden="true"></span>
				<span class="nrds-fp-section__type"><?php echo esc_html( $def['label'] ); ?></span>
				<span class="nrds-fp-section__title"><?php echo esc_html( $title ); ?></span>
				<span class="nrds-fp-section__hidden-badge"><?php esc_html_e( 'Hidden', 'nrds-theme' ); ?></span>
			</button>
			<?php nrds_fp_admin_controls( 'section' ); ?>
		</div>
		<div class="nrds-fp-section__body nrds-fp-scope" id="<?php echo esc_attr( $id ); ?>-body"<?php echo $open ? '' : ' hidden'; ?>>
			<input type="hidden" name="<?php echo esc_attr( $name ); ?>[type]" value="<?php echo esc_attr( $type ); ?>">
			<p class="description nrds-fp-section__about"><?php echo esc_html( $def['description'] ); ?></p>
			<?php nrds_fp_admin_groups( nrds_fp_section_fields( $type ), $section, $name, $id, nrds_fp_section_groups() ); ?>

			<?php if ( ! empty( $def['items'] ) ) : ?>
				<fieldset class="nrds-fp-group nrds-fp-group--items">
					<legend class="nrds-fp-group__title">
						<?php
						/* translators: %d: most items allowed. */
						echo esc_html( sprintf( __( 'Items (up to %d)', 'nrds-theme' ), $def['items']['max'] ) );
						?>
					</legend>
					<div class="nrds-fp-items" data-section-key="<?php echo esc_attr( $key ); ?>" data-type="<?php echo esc_attr( $type ); ?>" data-max="<?php echo esc_attr( $def['items']['max'] ); ?>">
						<?php
						foreach ( $section['items'] as $index => $item ) {
							nrds_fp_admin_item( $type, $key, (string) $index, $item );
						}
						?>
					</div>
					<button type="button" class="button nrds-fp-add-item">
						<?php
						/* translators: %s: item name, such as "Card". */
						echo esc_html( sprintf( __( 'Add %s', 'nrds-theme' ), strtolower( $def['items']['label'] ) ) );
						?>
					</button>
				</fieldset>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * The Customizer control type for each kind of hero field.
 *
 * @param array $field Field definition.
 * @return string
 */
function nrds_fp_customize_control_type( $field ) {
	$types = array(
		'html'     => 'textarea',
		'textarea' => 'textarea',
		'url'      => 'url',
		'select'   => 'select',
		'number'   => 'number',
	);
	return isset( $types[ $field['type'] ] ) ? $types[ $field['type'] ] : 'text';
}

/**
 * Customizer: the Front Page panel.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function nrds_fp_customize_register( $wp_customize ) {
	require_once NRDS_DIR . '/inc/class-nrds-fp-sections-control.php';

	$wp_customize->add_panel(
		'nrds_front_page',
		array(
			'title'       => __( 'Front Page', 'nrds-theme' ),
			'description' => __( 'Build the front page from a hero banner and sections. The preview shows the front page while this panel is open.', 'nrds-theme' ),
			'priority'    => 115,
		)
	);

	// Layout: page content or hero and sections.
	$wp_customize->add_section(
		'nrds_fp_layout',
		array(
			'title'       => __( 'Layout', 'nrds-theme' ),
			'panel'       => 'nrds_front_page',
			'priority'    => 10,
			'description' => nrds_fp_customize_layout_description(),
		)
	);
	$wp_customize->add_setting(
		'nrds_front_page[mode]',
		array(
			'type'              => 'option',
			'default'           => 'content',
			'sanitize_callback' => 'nrds_fp_customize_sanitize_mode',
		)
	);
	$wp_customize->add_control(
		'nrds_fp_mode',
		array(
			'label'    => __( 'The front page shows', 'nrds-theme' ),
			'section'  => 'nrds_fp_layout',
			'settings' => 'nrds_front_page[mode]',
			'type'     => 'radio',
			'choices'  => array(
				'content'  => __( 'Page content: what is written in the block editor', 'nrds-theme' ),
				'sections' => __( 'Hero and sections: built in the Hero and Sections panels below', 'nrds-theme' ),
			),
		)
	);

	// Hero: one section per group of fields.
	$fields   = nrds_fp_hero_fields();
	$priority = 20;
	foreach ( nrds_fp_hero_groups() as $group => $label ) {
		$section_id = 'nrds_fp_hero_' . $group;
		$wp_customize->add_section(
			$section_id,
			array(
				/* translators: %s: group of hero settings, such as "Background". */
				'title'    => sprintf( __( 'Hero: %s', 'nrds-theme' ), $label ),
				'panel'    => 'nrds_front_page',
				'priority' => $priority++,
			)
		);

		foreach ( $fields as $key => $field ) {
			if ( $field['group'] !== $group ) {
				continue;
			}
			$setting_id = 'nrds_front_page[hero][' . $key . ']';
			$control_id = 'nrds_fp_hero_' . $key;
			$wp_customize->add_setting(
				$setting_id,
				array(
					'type'              => 'option',
					'default'           => nrds_fp_field_default( $field ),
					'sanitize_callback' => function ( $value ) use ( $field ) {
						return nrds_fp_sanitize_value( $field, $value );
					},
				)
			);

			$args = array(
				'label'       => $field['label'],
				'description' => isset( $field['description'] ) ? $field['description'] : '',
				'section'     => $section_id,
				'settings'    => $setting_id,
			);

			if ( 'color' === $field['type'] ) {
				$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $control_id, $args ) );
			} elseif ( 'image' === $field['type'] || 'video' === $field['type'] ) {
				$args['mime_type'] = $field['type'];
				$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $control_id, $args ) );
			} else {
				$args['type'] = nrds_fp_customize_control_type( $field );
				if ( 'select' === $field['type'] ) {
					$args['choices'] = nrds_fp_field_choices( $field );
				}
				if ( 'number' === $field['type'] ) {
					$args['input_attrs'] = array(
						'min'  => $field['min'],
						'max'  => $field['max'],
						'step' => $field['step'],
					);
					if ( $field['unit'] ) {
						/* translators: 1: unit, such as "px"; 2: minimum; 3: maximum. */
						$range               = sprintf( __( 'In %1$s, from %2$s to %3$s.', 'nrds-theme' ), $field['unit'], $field['min'], $field['max'] );
						$args['description'] = trim( $args['description'] . ' ' . $range );
					}
				}
				if ( ! empty( $field['placeholder'] ) ) {
					$args['input_attrs']['placeholder'] = $field['placeholder'];
				}
				$wp_customize->add_control( $control_id, $args );
			}
		}
	}

	// Sections.
	$wp_customize->add_section(
		'nrds_fp_sections',
		array(
			'title'       => __( 'Sections', 'nrds-theme' ),
			'panel'       => 'nrds_front_page',
			'priority'    => $priority,
			'description' => __( 'Sections show under the hero in this order. Click a section to open it; use the arrows to move it.', 'nrds-theme' ),
		)
	);
	$wp_customize->add_setting(
		'nrds_front_page[sections]',
		array(
			'type'              => 'option',
			'default'           => array(),
			'sanitize_callback' => 'nrds_fp_sanitize_sections',
		)
	);
	$wp_customize->add_control(
		new NRDS_FP_Sections_Control(
			$wp_customize,
			'nrds_fp_sections',
			array(
				'section'  => 'nrds_fp_sections',
				'settings' => 'nrds_front_page[sections]',
			)
		)
	);
}
add_action( 'customize_register', 'nrds_fp_customize_register' );

/**
 * Sanitize the layout choice.
 *
 * @param string $value Raw value.
 * @return string
 */
function nrds_fp_customize_sanitize_mode( $value ) {
	return 'sections' === $value ? 'sections' : 'content';
}

/**
 * Help text for the Layout section: a warning when the homepage shows the
 * latest posts, and the sample layout button.
 *
 * @return string HTML.
 */
function nrds_fp_customize_layout_description() {
	$html = '';
	if ( 'page' !== get_option( 'show_on_front' ) || ! get_option( 'page_on_front' ) ) {
		$html .= '<span class="nrds-fp-customize-warning">' . esc_html__( 'Your homepage shows your latest posts, so these settings have no effect yet. Choose "A static page" in Homepage Settings first.', 'nrds-theme' ) . '</span> ';
		$html .= '<button type="button" class="button-link nrds-fp-focus-section" data-section="static_front_page">' . esc_html__( 'Open Homepage Settings', 'nrds-theme' ) . '</button>';
	}

	$url   = wp_nonce_url( admin_url( 'admin-post.php?action=nrds_fp_load_starter' ), 'nrds_fp_load_starter' );
	$html .= '<span class="nrds-fp-customize-starter">' . esc_html__( 'New to this? Start from a sample layout based on the NRDS design, then change it to suit.', 'nrds-theme' ) . ' ';
	$html .= '<a class="button nrds-fp-load-starter" href="' . esc_url( $url ) . '" data-confirm="' . esc_attr__( 'Replace the hero and all sections with the sample layout? This saves right away, and changes you haven\'t published here will be lost.', 'nrds-theme' ) . '">' . esc_html__( 'Load the sample layout', 'nrds-theme' ) . '</a></span>';

	return $html;
}

/**
 * "Load the sample layout": saves the sample layout and returns to the
 * Customizer with the front page in the preview.
 */
function nrds_fp_load_starter() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to change the front page.', 'nrds-theme' ), 403 );
	}
	check_admin_referer( 'nrds_fp_load_starter' );
	update_option( 'nrds_front_page', nrds_fp_starter() );
	wp_safe_redirect(
		add_query_arg(
			array(
				'autofocus[panel]' => 'nrds_front_page',
				'url'              => rawurlencode( home_url( '/' ) ),
			),
			admin_url( 'customize.php' )
		)
	);
	exit;
}
add_action( 'admin_post_nrds_fp_load_starter', 'nrds_fp_load_starter' );

/**
 * Scripts and styles for the Customizer controls.
 */
function nrds_fp_customize_assets() {
	wp_enqueue_style( 'nrds-customize-front-page', NRDS_URI . '/assets/css/admin/customize-front-page.css', array( 'wp-color-picker' ), NRDS_VERSION );
	wp_enqueue_script( 'nrds-customize-front-page', NRDS_URI . '/assets/js/customize-front-page.js', array( 'jquery', 'customize-controls', 'wp-color-picker' ), NRDS_VERSION, true );

	// Hero controls shown only while another hero setting has certain values.
	$conditions = array();
	foreach ( nrds_fp_hero_fields() as $key => $field ) {
		if ( ! empty( $field['show_if'] ) ) {
			$conditions[ 'nrds_fp_hero_' . $key ] = array(
				'setting' => 'nrds_front_page[hero][' . $field['show_if'][0] . ']',
				'values'  => $field['show_if'][1],
			);
		}
	}

	wp_localize_script(
		'nrds-customize-front-page',
		'nrdsFrontPage',
		array(
			'conditions'    => $conditions,
			'homeUrl'       => home_url( '/' ),
			'pickImage'     => __( 'Choose image', 'nrds-theme' ),
			'pickVideo'     => __( 'Choose video', 'nrds-theme' ),
			'use'           => __( 'Use this', 'nrds-theme' ),
			'replace'       => __( 'Replace', 'nrds-theme' ),
			'removeSection' => __( 'Remove this section?', 'nrds-theme' ),
		)
	);
}
add_action( 'customize_controls_enqueue_scripts', 'nrds_fp_customize_assets' );

/**
 * Blank sections and items for the sections editor to copy when adding.
 * __S__ and __I__ are replaced with new keys.
 */
function nrds_fp_customize_templates() {
	foreach ( nrds_fp_section_types() as $type => $def ) {
		echo '<script type="text/html" id="nrds-fp-tpl-section-' . esc_attr( $type ) . '">';
		nrds_fp_admin_section( nrds_fp_fill_section( array( 'type' => $type ) ), '__S__', true );
		echo '</script>';
		if ( ! empty( $def['items'] ) ) {
			echo '<script type="text/html" id="nrds-fp-tpl-item-' . esc_attr( $type ) . '">';
			nrds_fp_admin_item( $type, '__S__', '__I__', array() );
			echo '</script>';
		}
	}
}
add_action( 'customize_controls_print_footer_scripts', 'nrds_fp_customize_templates' );
