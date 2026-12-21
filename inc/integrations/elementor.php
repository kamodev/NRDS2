<?php
/**
 * Elementor integration.
 *
 * - Pages built with Elementor render full width, without the theme's
 *   sidebars or padding, so the Elementor layout controls the page (Theme
 *   Settings → Integrations can keep them inside the theme layout). The
 *   header image banner (the title over the featured image) can show above
 *   the layout, also on Elementor's own "Elementor Full Width" template:
 *   Theme Settings → Post Header → Elementor pages.
 * - Elementor Pro's Theme Builder can replace the header, footer, single and
 *   archive templates (all core locations are registered).
 * - Elementor's global colors and fonts follow Theme Settings → Colors and
 *   Typography, with a one-click restore of the previous values.
 * - Elementor buttons follow the theme's button style (button.css).
 * - Optionally, "Add New" opens Elementor instead of the block editor.
 *
 * Loaded by inc/integrations/integrations.php only when Elementor is active
 * and the integration is switched on.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a post was built with Elementor.
 *
 * @param int|null $post_id Post ID (defaults to the queried object).
 * @return bool
 */
function nrds_is_built_with_elementor( $post_id = null ) {
	if ( ! class_exists( '\Elementor\Plugin' ) || empty( \Elementor\Plugin::$instance->documents ) ) {
		return false;
	}
	$post_id  = $post_id ? $post_id : get_queried_object_id();
	$document = $post_id ? \Elementor\Plugin::$instance->documents->get( $post_id ) : null;
	return $document && $document->is_built_with_elementor();
}

/**
 * Whether an Elementor Pro Theme Builder template applies to a location on
 * the current page.
 *
 * @param string $location Location name, such as 'single' or 'header'.
 * @return bool
 */
function nrds_elementor_location_applies( $location ) {
	return function_exists( 'elementor_location_exits' ) && elementor_location_exits( $location, true );
}

/**
 * Elementor layouts and Theme Builder single templates render bare.
 *
 * @param bool $bare Whether to render bare content.
 * @return bool
 */
function nrds_elementor_bare_content( $bare ) {
	if ( nrds_elementor_location_applies( 'single' ) ) {
		return true;
	}
	if ( nrds_elementor_full_width_layout( get_queried_object_id() ) ) {
		return true;
	}
	return $bare;
}
add_filter( 'nrds_bare_content', 'nrds_elementor_bare_content' );

/**
 * Whether a post is shown as a full-width Elementor layout.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function nrds_elementor_full_width_layout( $post_id ) {
	return 'on' === nrds_setting( 'elementor_full_width' ) && nrds_is_built_with_elementor( $post_id );
}

/**
 * Elementor's own page template for a post, when it uses one: "Elementor
 * Full Width" (elementor_header_footer) or "Elementor Canvas"
 * (elementor_canvas). These bypass the theme's page.php and single.php.
 *
 * @param int $post_id Post ID.
 * @return string Template slug, or ''.
 */
function nrds_elementor_page_template( $post_id ) {
	$template = get_page_template_slug( $post_id );
	return in_array( $template, array( 'elementor_header_footer', 'elementor_canvas' ), true ) ? $template : '';
}

/**
 * Print the header image banner above the layout on Elementor's "Elementor
 * Full Width" template, which skips the theme's templates, when Theme
 * Settings → Post Header → Elementor pages (or the page's own "Header
 * Image" box) turns it on.
 */
function nrds_elementor_template_post_header() {
	if ( is_singular() && nrds_post_header( get_queried_object_id() ) ) {
		get_template_part( 'template-parts/post-header' );
	}
}
add_action( 'elementor/page_templates/header-footer/before_content', 'nrds_elementor_template_post_header' );

/**
 * Header image banner on full-width Elementor layouts and the "Elementor
 * Full Width" template, by default: never,
 * when the page has a featured image, or always (Theme Settings → Post
 * Header → Elementor pages). A page's own "Header Image" box still wins.
 *
 * @param string  $display 'show' or 'hide'.
 * @param WP_Post $post    The post.
 * @return string
 */
function nrds_elementor_post_header_display( $display, $post ) {
	$template = nrds_elementor_page_template( $post->ID );
	if ( 'elementor_canvas' === $template ) {
		return 'hide'; // A blank canvas: no theme header, no banner.
	}
	if ( ! $template && ! nrds_elementor_full_width_layout( $post->ID ) ) {
		return $display;
	}
	switch ( nrds_setting( 'elementor_page_header' ) ) {
		case 'featured':
			return has_post_thumbnail( $post ) ? 'show' : 'hide';
		case 'always':
			return 'show';
	}
	return 'hide';
}
add_filter( 'nrds_post_header_display', 'nrds_elementor_post_header_display', 10, 2 );

/**
 * Full-width Elementor layouts print the banner above the layout when it
 * applies (a Theme Builder single template replaces the whole view instead).
 *
 * @param bool $show    Whether bare content shows the banner.
 * @param int  $post_id Post ID.
 * @return bool
 */
function nrds_elementor_bare_post_header( $show, $post_id ) {
	return $show || nrds_elementor_full_width_layout( $post_id );
}
add_filter( 'nrds_bare_post_header', 'nrds_elementor_bare_post_header', 10, 2 );

/**
 * Elementor layouts run edge to edge; Elementor sets its own widths.
 *
 * @param bool $full_width Whether bare content runs edge to edge.
 * @param int  $post_id    Post ID.
 * @return bool
 */
function nrds_elementor_bare_full_width( $full_width, $post_id ) {
	return nrds_is_built_with_elementor( $post_id ) ? true : $full_width;
}
add_filter( 'nrds_bare_full_width', 'nrds_elementor_bare_full_width', 10, 2 );

/**
 * Register Elementor Pro's header, footer, single and archive locations.
 *
 * @param object $manager Elementor Pro locations manager.
 */
function nrds_elementor_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'nrds_elementor_locations' );

/**
 * Print an Elementor Pro Theme Builder location.
 *
 * @param string $location Location name.
 * @return bool Whether a template was printed.
 */
function nrds_elementor_do_location( $location ) {
	return function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( $location );
}

/**
 * Theme Builder header in place of the theme header.
 *
 * @param bool $done Whether a header was printed already.
 * @return bool
 */
function nrds_elementor_header( $done ) {
	return $done || nrds_elementor_do_location( 'header' );
}
add_filter( 'nrds_do_header_location', 'nrds_elementor_header' );

/**
 * Theme Builder footer in place of the theme footer.
 *
 * @param bool $done Whether a footer was printed already.
 * @return bool
 */
function nrds_elementor_footer( $done ) {
	return $done || nrds_elementor_do_location( 'footer' );
}
add_filter( 'nrds_do_footer_location', 'nrds_elementor_footer' );

/**
 * Theme Builder single and archive templates in place of the theme's.
 *
 * @param bool   $done     Whether the location was printed already.
 * @param string $location 'single' or 'archive'.
 * @return bool
 */
function nrds_elementor_content_location( $done, $location ) {
	return $done || nrds_elementor_do_location( $location );
}
add_filter( 'nrds_do_content_location', 'nrds_elementor_content_location', 10, 2 );

/**
 * Load elementor.css after the theme's other parts, before the breakpoints.
 *
 * @param string[] $parts Stylesheet parts.
 * @return string[]
 */
function nrds_elementor_style_part( $parts ) {
	$at = array_search( 'screens', $parts, true );
	array_splice( $parts, false === $at ? count( $parts ) : $at, 0, array( 'elementor' ) );
	return $parts;
}
add_filter( 'nrds_style_parts', 'nrds_elementor_style_part' );

/**
 * Post types Elementor edits.
 *
 * @return string[]
 */
function nrds_elementor_post_types() {
	return (array) get_option( 'elementor_cpt_support', array( 'page', 'post' ) );
}

/**
 * Whether Elementor is the editor for new content.
 *
 * @return bool
 */
function nrds_elementor_is_default_editor() {
	return 'elementor' === nrds_setting( 'elementor_default_editor' );
}

/**
 * "Add New" opens Elementor when it is the default editor.
 *
 * Adding ?nrds-editor=block to post-new.php opens the block editor instead.
 */
function nrds_elementor_redirect_new_post() {
	global $typenow;
	if ( ! nrds_elementor_is_default_editor() || isset( $_GET['nrds-editor'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only picks which editor opens.
		return;
	}
	$type = $typenow ? $typenow : 'post';
	if ( ! in_array( $type, nrds_elementor_post_types(), true ) ) {
		return;
	}
	$type_object = get_post_type_object( $type );
	if ( ! $type_object || ! current_user_can( $type_object->cap->create_posts ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}
	$url = \Elementor\Plugin::$instance->documents->get_create_new_post_url( $type );
	if ( $url ) {
		wp_safe_redirect( $url );
		exit;
	}
}
add_action( 'load-post-new.php', 'nrds_elementor_redirect_new_post' );

/**
 * Keep the block editor reachable: "Add New (Block Editor)" under each menu.
 */
function nrds_elementor_block_editor_menus() {
	if ( ! nrds_elementor_is_default_editor() ) {
		return;
	}
	foreach ( nrds_elementor_post_types() as $type ) {
		$object = get_post_type_object( $type );
		if ( ! $object || ! $object->show_in_menu || ! use_block_editor_for_post_type( $type ) ) {
			continue;
		}
		add_submenu_page(
			'post' === $type ? 'edit.php' : 'edit.php?post_type=' . $type,
			__( 'Add New (Block Editor)', 'nrds-theme' ),
			__( 'Add New (Block Editor)', 'nrds-theme' ),
			$object->cap->create_posts,
			'post-new.php?post_type=' . $type . '&nrds-editor=block'
		);
	}
}
add_action( 'admin_menu', 'nrds_elementor_block_editor_menus', 20 );

/**
 * Elementor's name for a theme font: its Google Fonts family, or a common
 * font for the theme's system fonts.
 *
 * @param string $key 'font_body' or 'font_heading'.
 * @return string
 */
function nrds_elementor_font_family( $key ) {
	$fonts = nrds_fonts();
	$slug  = nrds_setting( $key );
	if ( isset( $fonts[ $slug ] ) && $fonts[ $slug ][2] ) {
		$family = strtok( $fonts[ $slug ][2], ':' );
		return str_replace( '+', ' ', $family );
	}
	return 'georgia' === $slug ? 'Georgia' : 'Arial';
}

/**
 * Elementor kit values derived from Theme Settings.
 *
 * Elementor's system colors are used as: Primary = headings, Secondary =
 * secondary elements, Text = body text, Accent = buttons and links.
 *
 * @return array Kit settings to merge.
 */
function nrds_elementor_kit_values() {
	$palette = nrds_palette();
	$system  = array(
		'primary'   => array( __( 'Primary', 'nrds-theme' ), $palette['--nrd-dark'] ),
		'secondary' => array( __( 'Secondary', 'nrds-theme' ), $palette['--nrd-secondary'] ),
		'text'      => array( __( 'Text', 'nrds-theme' ), $palette['--nrd-dark'] ),
		'accent'    => array( __( 'Accent', 'nrds-theme' ), $palette['--nrd-primary'] ),
	);
	$colors  = array();
	foreach ( $system as $id => $color ) {
		$colors[] = array(
			'_id'   => $id,
			'title' => $color[0],
			'color' => strtoupper( $color[1] ),
		);
	}

	// The whole theme palette, as custom colors with stable IDs.
	$custom = array();
	foreach ( array(
		'--nrd-primary'       => __( 'NRDS Primary', 'nrds-theme' ),
		'--nrd-primary-hover' => __( 'NRDS Primary hover', 'nrds-theme' ),
		'--nrd-dark'          => __( 'NRDS Dark', 'nrds-theme' ),
		'--nrd-secondary'     => __( 'NRDS Secondary', 'nrds-theme' ),
		'--nrd-light'         => __( 'NRDS Light', 'nrds-theme' ),
		'--nrd-text-muted'    => __( 'NRDS Muted text', 'nrds-theme' ),
		'--nrd-border'        => __( 'NRDS Border', 'nrds-theme' ),
		'--nrd-surface-alt'   => __( 'NRDS Light gray', 'nrds-theme' ),
	) as $var => $title ) {
		$custom[] = array(
			'_id'   => 'nrds' . str_replace( array( '--nrd-', '-' ), '', $var ),
			'title' => $title,
			'color' => strtoupper( $palette[ $var ] ),
		);
	}

	$case = 'none' === nrds_setting( 'heading_case' ) ? '' : 'uppercase';
	$font = function ( $id, $title, $family, $weight, $transform = '', $spacing = null ) {
		$typo = array(
			'_id'                    => $id,
			'title'                  => $title,
			'typography_typography'  => 'custom',
			'typography_font_family' => $family,
			'typography_font_weight' => $weight,
		);
		if ( $transform ) {
			$typo['typography_text_transform'] = $transform;
		}
		if ( null !== $spacing ) {
			$typo['typography_letter_spacing'] = array(
				'unit' => 'px',
				'size' => $spacing,
			);
		}
		return $typo;
	};
	$head = nrds_elementor_font_family( 'font_heading' );

	return array(
		'system_colors'      => $colors,
		'nrds_custom_colors' => $custom,
		'system_typography'  => array(
			$font( 'primary', __( 'Primary', 'nrds-theme' ), $head, '600', $case ),
			$font( 'secondary', __( 'Secondary', 'nrds-theme' ), $head, '500', $case ),
			$font( 'text', __( 'Text', 'nrds-theme' ), nrds_elementor_font_family( 'font_body' ), '400' ),
			$font( 'accent', __( 'Accent', 'nrds-theme' ), $head, '500', 'uppercase', 1 ),
		),
		'container_width'    => array(
			'unit' => 'px',
			'size' => absint( nrds_setting( 'content_width' ) ),
		),
	);
}

/**
 * Kit settings the theme manages.
 *
 * @return string[]
 */
function nrds_elementor_kit_keys() {
	return array( 'system_colors', 'system_typography', 'custom_colors', 'container_width' );
}

/**
 * Copy Theme Settings colors and fonts into the active Elementor kit.
 *
 * Runs in the admin whenever the theme values change, and only while
 * matching is on. Custom colors the user added in Elementor are kept, and
 * the kit's own values from before the first sync are saved for restoring.
 *
 * @param bool $force Sync even if nothing changed.
 * @return bool Whether the kit was updated.
 */
function nrds_elementor_sync_kit( $force = false ) {
	if ( 'on' !== nrds_setting( 'elementor_sync' ) ) {
		return false;
	}
	$kit_id = (int) get_option( 'elementor_active_kit' );
	if ( ! $kit_id || 'elementor_library' !== get_post_type( $kit_id ) ) {
		return false;
	}

	$values = nrds_elementor_kit_values();
	$hash   = md5( wp_json_encode( $values ) );
	if ( true !== $force && get_option( 'nrds_elementor_kit_hash' ) === $hash ) {
		return false;
	}

	$settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
	$settings = is_array( $settings ) ? $settings : array();

	if ( false === get_option( 'nrds_elementor_kit_backup' ) ) {
		$backup = array( 'kit_id' => $kit_id );
		foreach ( nrds_elementor_kit_keys() as $key ) {
			if ( array_key_exists( $key, $settings ) ) {
				$backup[ $key ] = $settings[ $key ];
			}
		}
		add_option( 'nrds_elementor_kit_backup', $backup, '', false );
	}

	$settings['system_colors']     = $values['system_colors'];
	$settings['system_typography'] = $values['system_typography'];
	$settings['container_width']   = $values['container_width'];

	// Replace this theme's custom colors, keep everyone else's.
	$ours                      = wp_list_pluck( $values['nrds_custom_colors'], '_id' );
	$kept                      = array_filter(
		isset( $settings['custom_colors'] ) ? (array) $settings['custom_colors'] : array(),
		function ( $color ) use ( $ours ) {
			return ! in_array( isset( $color['_id'] ) ? $color['_id'] : '', $ours, true );
		}
	);
	$settings['custom_colors'] = array_merge( array_values( $kept ), $values['nrds_custom_colors'] );

	update_post_meta( $kit_id, '_elementor_page_settings', $settings );
	update_option( 'nrds_elementor_kit_hash', $hash, false );
	nrds_elementor_clear_cache();
	return true;
}
add_action( 'admin_init', 'nrds_elementor_sync_kit', 30 );

/**
 * Clear Elementor's generated CSS so kit changes show at once.
 */
function nrds_elementor_clear_cache() {
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}

/**
 * Put back the kit values saved before the first sync, and stop syncing.
 */
function nrds_elementor_restore_kit() {
	check_admin_referer( 'nrds_elementor_restore_kit' );
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to change these settings.', 'nrds-theme' ), 403 );
	}

	$backup = get_option( 'nrds_elementor_kit_backup' );
	if ( is_array( $backup ) && ! empty( $backup['kit_id'] ) ) {
		$settings = get_post_meta( $backup['kit_id'], '_elementor_page_settings', true );
		$settings = is_array( $settings ) ? $settings : array();
		foreach ( nrds_elementor_kit_keys() as $key ) {
			if ( array_key_exists( $key, $backup ) ) {
				$settings[ $key ] = $backup[ $key ];
			} else {
				unset( $settings[ $key ] ); // Elementor falls back to its own default.
			}
		}
		update_post_meta( $backup['kit_id'], '_elementor_page_settings', $settings );
		nrds_elementor_clear_cache();
	}

	// Stop syncing, or the next admin page load would apply the theme values again.
	$stored                   = get_option( 'nrds_theme_settings_options', array() );
	$stored                   = is_array( $stored ) ? $stored : array();
	$stored['elementor_sync'] = 'off';
	update_option( 'nrds_theme_settings_options', $stored );
	delete_option( 'nrds_elementor_kit_hash' );
	delete_option( 'nrds_elementor_kit_backup' );

	wp_safe_redirect( admin_url( 'themes.php?page=nrds-theme-settings&tab=integrations&nrds-kit-restored=1' ) );
	exit;
}
add_action( 'admin_post_nrds_elementor_restore_kit', 'nrds_elementor_restore_kit' );

/**
 * Restore button and notice on the Elementor card (Integrations tab).
 */
function nrds_elementor_integration_panel() {
	if ( isset( $_GET['nrds-kit-restored'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
		echo '<div class="notice notice-success inline"><p>' . esc_html__( 'Elementor\'s previous colors and fonts are back, and matching is off.', 'nrds-theme' ) . '</p></div>';
	}
	if ( ! get_option( 'nrds_elementor_kit_backup' ) ) {
		return;
	}
	printf(
		'<p><a class="button" href="%1$s">%2$s</a></p><p class="description">%3$s</p>',
		esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=nrds_elementor_restore_kit' ), 'nrds_elementor_restore_kit' ) ),
		esc_html__( 'Restore Elementor\'s previous colors and fonts', 'nrds-theme' ),
		esc_html__( 'Puts back the global colors, fonts and content width Elementor had before the theme first matched them, and turns matching off.', 'nrds-theme' )
	);
}
add_action( 'nrds_integration_panel_elementor', 'nrds_elementor_integration_panel' );
