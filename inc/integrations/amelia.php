<?php
/**
 * Amelia booking integration (https://wpamelia.com/).
 *
 * - A "Booking" box on posts and pages adds an Amelia booking form, service
 *   catalog, event list, event calendar or customer panel after (or before)
 *   the content, narrowed to a service, category, employee, location,
 *   package, event or event tag picked from Amelia's own lists.
 * - [nrds_booking] places the same section anywhere, in the block editor,
 *   Elementor or a widget.
 * - The section has the anchor #booking, so any button linking to #booking
 *   (the header button included) jumps to the form.
 * - Booking forms take the theme colors and fonts, and the Integrations tab
 *   lists the values for Amelia → Customize (emails, customer panel).
 * - Sidebars can step aside on pages with a booking form.
 * - One click creates a ready-made booking page.
 * - [amelia_team_grid] shows the team (Amelia employees) as cards with
 *   location and service filters (inc/integrations/amelia-team-grid.php).
 *
 * Loaded by inc/integrations/integrations.php only when Amelia is active and
 * the integration is switched on.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Kinds of Amelia form the theme can place.
 *
 * Each kind lists Amelia shortcodes newest first (2.x, then 1.x) with any
 * attributes a shortcode needs, and the filters it accepts.
 *
 * @return array kind => { label, heading, tags: tag => atts, filters: string[] }
 */
function nrds_amelia_form_types() {
	/**
	 * Filter the Amelia forms the Booking box and [nrds_booking] offer.
	 *
	 * @param array $types kind => { label, heading, tags, filters }.
	 */
	return apply_filters(
		'nrds_amelia_form_types',
		array(
			'booking'  => array(
				'label'   => __( 'Booking form (step by step)', 'nrds-theme' ),
				'heading' => __( 'Book an Appointment', 'nrds-theme' ),
				'tags'    => array(
					'ameliastepbooking' => array(),
					'ameliabooking'     => array(),
				),
				'filters' => array( 'service', 'category', 'employee', 'location', 'package' ),
			),
			'catalog'  => array(
				'label'   => __( 'Service catalog', 'nrds-theme' ),
				'heading' => __( 'Our Services', 'nrds-theme' ),
				'tags'    => array(
					'ameliacatalogbooking' => array(),
					'ameliacatalog'        => array(),
				),
				'filters' => array( 'service', 'category', 'employee', 'location', 'package' ),
			),
			'events'   => array(
				'label'   => __( 'Event list', 'nrds-theme' ),
				'heading' => __( 'Upcoming Classes and Events', 'nrds-theme' ),
				'tags'    => array(
					'ameliaeventslistbooking' => array(),
					'ameliaevents'            => array( 'type' => 'list' ),
				),
				'filters' => array( 'event', 'tag', 'employee', 'location' ),
			),
			'calendar' => array(
				'label'   => __( 'Event calendar', 'nrds-theme' ),
				'heading' => __( 'Class Calendar', 'nrds-theme' ),
				'tags'    => array(
					'ameliaeventscalendarbooking' => array(),
					'ameliaevents'                => array( 'type' => 'calendar' ),
				),
				'filters' => array( 'event', 'tag', 'employee', 'location' ),
			),
			'panel'    => array(
				'label'   => __( 'Customer panel (customers\' own bookings)', 'nrds-theme' ),
				'heading' => __( 'My Bookings', 'nrds-theme' ),
				'tags'    => array(
					'ameliacustomerpanel' => array(
						'appointments' => '1',
						'events'       => '1',
					),
				),
				'filters' => array(),
			),
		)
	);
}

/**
 * Whether the installed Amelia has a shortcode for a form kind (Amelia Lite
 * has no customer panel, for example).
 *
 * @param string $type Form kind.
 * @return bool
 */
function nrds_amelia_type_available( $type ) {
	$types = nrds_amelia_form_types();
	if ( ! isset( $types[ $type ] ) ) {
		return false;
	}
	foreach ( array_keys( $types[ $type ]['tags'] ) as $tag ) {
		if ( shortcode_exists( $tag ) ) {
			return true;
		}
		// Amelia registers its shortcodes on the front end only, so in the
		// editor ask Amelia which shortcodes this edition handles.
		if ( is_callable( array( '\AmeliaBooking\Plugin', 'getShortcodeHandler' ) ) ) {
			$handler = \AmeliaBooking\Plugin::getShortcodeHandler( $tag );
			if ( $handler && class_exists( $handler ) ) {
				return true;
			}
		} elseif ( is_admin() ) {
			return true; // Older Amelia: offer every form.
		}
	}
	return false;
}

/**
 * Filters a form can be narrowed by.
 *
 * @return array filter => { label, Amelia table, name column }
 */
function nrds_amelia_filters() {
	return array(
		'service'  => array( __( 'Service', 'nrds-theme' ), 'amelia_services', 'name' ),
		'category' => array( __( 'Category', 'nrds-theme' ), 'amelia_categories', 'name' ),
		'employee' => array( __( 'Employee', 'nrds-theme' ), 'amelia_users', "CONCAT(firstName, ' ', lastName)" ),
		'location' => array( __( 'Location', 'nrds-theme' ), 'amelia_locations', 'name' ),
		'package'  => array( __( 'Package', 'nrds-theme' ), 'amelia_packages', 'name' ),
		'event'    => array( __( 'Event', 'nrds-theme' ), 'amelia_events', 'name' ),
		'tag'      => array( __( 'Event tag', 'nrds-theme' ), 'amelia_events_tags', 'name' ),
	);
}

/**
 * Clean a filter value: comma-separated IDs, or tag names for 'tag'.
 *
 * @param string $filter Filter name.
 * @param mixed  $value  Raw value.
 * @return string
 */
function nrds_amelia_clean_filter( $filter, $value ) {
	$value = is_scalar( $value ) ? (string) $value : '';
	if ( 'tag' === $filter ) {
		// Tag names go inside the shortcode, so drop anything that would end it.
		return trim( str_replace( array( '[', ']', '"', "'", '{', '}' ), '', sanitize_text_field( $value ) ) );
	}
	return implode( ',', array_filter( array_map( 'absint', explode( ',', $value ) ) ) );
}

/**
 * Amelia's HTML for a form, using the newest shortcode Amelia registers.
 *
 * @param string $type    Form kind (see nrds_amelia_form_types()).
 * @param array  $filters filter => value.
 * @return string HTML, or '' when Amelia has no shortcode for it.
 */
function nrds_amelia_form( $type, $filters = array() ) {
	$types = nrds_amelia_form_types();
	if ( ! isset( $types[ $type ] ) ) {
		return '';
	}
	foreach ( $types[ $type ]['tags'] as $tag => $atts ) {
		if ( ! shortcode_exists( $tag ) ) {
			continue;
		}
		foreach ( $types[ $type ]['filters'] as $filter ) {
			$value = isset( $filters[ $filter ] ) ? nrds_amelia_clean_filter( $filter, $filters[ $filter ] ) : '';
			if ( '' !== $value ) {
				// Amelia expects event tags in braces: {Tag one},{Tag two}.
				$atts[ $filter ] = 'tag' === $filter ? '{' . implode( '},{', array_map( 'trim', explode( ',', $value ) ) ) . '}' : $value;
			}
		}
		$pairs = '';
		foreach ( $atts as $name => $value ) {
			$pairs .= sprintf( ' %s="%s"', sanitize_key( $name ), esc_attr( $value ) );
		}
		return do_shortcode( '[' . $tag . $pairs . ']' );
	}
	return '';
}

/**
 * A booking section: heading plus form, with the #booking anchor.
 *
 * @param string $type    Form kind.
 * @param array  $filters filter => value.
 * @param string $heading Heading; '' uses the kind's default, '-' leaves it out.
 * @return string
 */
function nrds_amelia_section( $type, $filters = array(), $heading = '' ) {
	static $count = 0;

	$form = nrds_amelia_form( $type, $filters );
	if ( '' === trim( $form ) ) {
		return '';
	}
	$types   = nrds_amelia_form_types();
	$heading = '' === $heading ? $types[ $type ]['heading'] : $heading;
	++$count;
	$id = 1 === $count ? 'booking' : 'booking-' . $count;

	$html = sprintf( '<section class="nrds-booking nrds-booking--%1$s" id="%2$s"%3$s>', esc_attr( $type ), esc_attr( $id ), '-' === $heading ? '' : ' aria-labelledby="' . esc_attr( $id ) . '-title"' );
	if ( '-' !== $heading ) {
		$html .= sprintf( '<h2 class="nrds-booking__title" id="%1$s-title">%2$s</h2>', esc_attr( $id ), esc_html( $heading ) );
	}
	$html .= '<div class="nrds-booking__form">' . $form . '</div></section>';

	/**
	 * Filter a booking section's HTML.
	 *
	 * @param string $html    Section HTML.
	 * @param string $type    Form kind.
	 * @param array  $filters filter => value.
	 */
	return apply_filters( 'nrds_amelia_section', $html, $type, $filters );
}

/**
 * [nrds_booking type="booking" service="3" heading="Book a lesson"]
 *
 * Attributes: type (booking, catalog, events, calendar, panel), heading
 * ("-" for none) and the filters service, category, employee, location,
 * package, event and tag.
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function nrds_booking_shortcode( $atts ) {
	$atts = shortcode_atts(
		array_merge(
			array(
				'type'    => 'booking',
				'heading' => '',
			),
			array_fill_keys( array_keys( nrds_amelia_filters() ), '' )
		),
		$atts,
		'nrds_booking'
	);
	return nrds_amelia_section( sanitize_key( $atts['type'] ), $atts, sanitize_text_field( $atts['heading'] ) );
}
add_shortcode( 'nrds_booking', 'nrds_booking_shortcode' );

/**
 * Post types with the Booking box.
 *
 * @return string[]
 */
function nrds_amelia_post_types() {
	/**
	 * Filter the post types with the Booking box.
	 *
	 * @param string[] $types Post types.
	 */
	return apply_filters( 'nrds_amelia_post_types', array( 'post', 'page' ) );
}

/**
 * A post's Booking box settings.
 *
 * @param int $post_id Post ID.
 * @return array { type, heading, position, filters }; type '' for none.
 */
function nrds_amelia_post_booking( $post_id ) {
	$type    = (string) get_post_meta( $post_id, '_nrds_booking_type', true );
	$filters = get_post_meta( $post_id, '_nrds_booking_filters', true );
	return array(
		'type'     => array_key_exists( $type, nrds_amelia_form_types() ) ? $type : '',
		'heading'  => (string) get_post_meta( $post_id, '_nrds_booking_heading', true ),
		'position' => 'before' === get_post_meta( $post_id, '_nrds_booking_position', true ) ? 'before' : 'after',
		'filters'  => is_array( $filters ) ? $filters : array(),
	);
}

/**
 * Add the Booking box's form to the main post's content.
 *
 * @param string $content Post content.
 * @return string
 */
function nrds_amelia_content( $content ) {
	static $done = array();

	if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$post_id = get_the_ID();
	if ( get_queried_object_id() !== $post_id || isset( $done[ $post_id ] ) ) {
		return $content;
	}
	$booking = nrds_amelia_post_booking( $post_id );
	if ( '' === $booking['type'] ) {
		return $content;
	}
	$done[ $post_id ] = true;

	$section = nrds_amelia_section( $booking['type'], $booking['filters'], $booking['heading'] );
	return 'before' === $booking['position'] ? $section . $content : $content . $section;
}
add_filter( 'the_content', 'nrds_amelia_content', 20 );

/**
 * Whether a post shows a booking form, from its Booking box or content.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function nrds_amelia_has_booking( $post_id ) {
	if ( '' !== nrds_amelia_post_booking( $post_id )['type'] ) {
		return true;
	}
	$content = (string) get_post_field( 'post_content', $post_id );
	if ( false !== strpos( $content, '<!-- wp:amelia/' ) || has_shortcode( $content, 'nrds_booking' ) ) {
		return true;
	}
	foreach ( nrds_amelia_form_types() as $type ) {
		foreach ( array_keys( $type['tags'] ) as $tag ) {
			if ( has_shortcode( $content, $tag ) ) {
				return true;
			}
		}
	}
	return false;
}

/**
 * Hide the sidebars on pages with a booking form, unless the page picks
 * its own sidebars.
 *
 * @param array $show { left, right }.
 * @return array
 */
function nrds_amelia_sidebars( $show ) {
	if ( 'hide' !== nrds_setting( 'amelia_sidebar' ) || ! is_singular() ) {
		return $show;
	}
	$post_id = get_queried_object_id();
	if ( '' !== get_post_meta( $post_id, '_nrds_sidebars', true ) || ! nrds_amelia_has_booking( $post_id ) ) {
		return $show;
	}
	return array(
		'left'  => false,
		'right' => false,
	);
}
add_filter( 'nrds_sidebars', 'nrds_amelia_sidebars' );

/**
 * Body classes for booking pages and form matching.
 *
 * @param array $classes Body classes.
 * @return array
 */
function nrds_amelia_body_class( $classes ) {
	if ( 'on' === nrds_setting( 'amelia_match' ) ) {
		$classes[] = 'nrds-amelia-match';
	}
	if ( is_singular() && nrds_amelia_has_booking( get_queried_object_id() ) ) {
		$classes[] = 'nrds-has-booking';
	}
	return $classes;
}
add_filter( 'body_class', 'nrds_amelia_body_class' );

/**
 * Load amelia.css after the theme's other parts, before the breakpoints.
 *
 * @param string[] $parts Stylesheet parts.
 * @return string[]
 */
function nrds_amelia_style_part( $parts ) {
	$at = array_search( 'screens', $parts, true );
	array_splice( $parts, false === $at ? count( $parts ) : $at, 0, array( 'amelia' ) );
	return $parts;
}
add_filter( 'nrds_style_parts', 'nrds_amelia_style_part' );

/**
 * Items from one of Amelia's lists (services, employees, ...), for the
 * Booking box's pickers.
 *
 * @param string $filter Filter name.
 * @return array|null id => name, or null when Amelia's table isn't there.
 */
function nrds_amelia_items( $filter ) {
	global $wpdb;
	static $cache = array();

	$filters = nrds_amelia_filters();
	if ( ! isset( $filters[ $filter ] ) ) {
		return null;
	}
	if ( array_key_exists( $filter, $cache ) ) {
		return $cache[ $filter ];
	}

	$table  = $wpdb->prefix . $filters[ $filter ][1];
	$column = $filters[ $filter ][2];
	$where  = 'employee' === $filter ? "WHERE type = 'provider'" : '';
	$key    = 'tag' === $filter ? 'name' : 'id';
	$items  = null;

	$suppress = $wpdb->suppress_errors( true );
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) === $table ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Checks that Amelia's table exists; only on the edit screen.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Amelia's own tables; the names and columns are fixed above.
		$rows = $wpdb->get_results( "SELECT DISTINCT {$key} AS item_key, {$column} AS item_name FROM {$table} {$where} ORDER BY item_name LIMIT 300" );
		if ( is_array( $rows ) ) {
			$items = array();
			foreach ( $rows as $row ) {
				$items[ (string) $row->item_key ] = (string) $row->item_name;
			}
		}
	}
	$wpdb->suppress_errors( $suppress );

	$cache[ $filter ] = $items;
	return $items;
}

/**
 * "Booking" box on posts and pages.
 */
function nrds_amelia_add_meta_box() {
	add_meta_box( 'nrds-booking', __( 'Booking (Amelia)', 'nrds-theme' ), 'nrds_amelia_render_meta_box', nrds_amelia_post_types(), 'side', 'default' );
}
add_action( 'add_meta_boxes', 'nrds_amelia_add_meta_box' );

/**
 * Render the Booking box.
 *
 * @param WP_Post $post Post being edited.
 */
function nrds_amelia_render_meta_box( $post ) {
	$booking = nrds_amelia_post_booking( $post->ID );
	$types   = nrds_amelia_form_types();

	wp_nonce_field( 'nrds_amelia_meta', 'nrds_amelia_nonce' );
	?>
	<p>
		<label for="nrds-booking-type"><strong><?php esc_html_e( 'Show', 'nrds-theme' ); ?></strong></label>
		<select id="nrds-booking-type" name="nrds_booking_type" style="width:100%">
			<option value=""><?php esc_html_e( 'Nothing', 'nrds-theme' ); ?></option>
			<?php
			foreach ( $types as $value => $type ) :
				if ( $value !== $booking['type'] && ! nrds_amelia_type_available( $value ) ) {
					continue; // Not in this edition of Amelia.
				}
				?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $booking['type'], $value ); ?>><?php echo esc_html( $type['label'] ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="nrds-booking-heading"><?php esc_html_e( 'Heading', 'nrds-theme' ); ?></label>
		<input type="text" id="nrds-booking-heading" name="nrds_booking_heading" class="widefat" value="<?php echo esc_attr( $booking['heading'] ); ?>"
			placeholder="<?php echo esc_attr( $booking['type'] ? $types[ $booking['type'] ]['heading'] : $types['booking']['heading'] ); ?>">
		<span class="description"><?php esc_html_e( 'Blank for the default; "-" for no heading.', 'nrds-theme' ); ?></span>
	</p>
	<p>
		<label for="nrds-booking-position"><?php esc_html_e( 'Place it', 'nrds-theme' ); ?></label>
		<select id="nrds-booking-position" name="nrds_booking_position" style="width:100%">
			<option value="after" <?php selected( $booking['position'], 'after' ); ?>><?php esc_html_e( 'After the content', 'nrds-theme' ); ?></option>
			<option value="before" <?php selected( $booking['position'], 'before' ); ?>><?php esc_html_e( 'Before the content', 'nrds-theme' ); ?></option>
		</select>
	</p>
	<p class="description"><?php esc_html_e( 'Narrow the form down (optional). Each form uses the filters that apply to it.', 'nrds-theme' ); ?></p>
	<?php
	foreach ( nrds_amelia_filters() as $filter => $def ) :
		$value = isset( $booking['filters'][ $filter ] ) ? (string) $booking['filters'][ $filter ] : '';
		$items = nrds_amelia_items( $filter );
		$id    = 'nrds-booking-' . $filter;
		$name  = 'nrds_booking_filters[' . $filter . ']';
		?>
		<p>
			<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $def[0] ); ?></label>
			<?php if ( $items && ( '' === $value || isset( $items[ $value ] ) ) ) : ?>
				<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" style="width:100%">
					<option value=""><?php esc_html_e( 'Any', 'nrds-theme' ); ?></option>
					<?php foreach ( $items as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $value, (string) $key ); ?>>
							<?php echo esc_html( 'tag' === $filter ? $label : sprintf( '%s (#%s)', $label, $key ) ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			<?php else : ?>
				<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" class="widefat" value="<?php echo esc_attr( $value ); ?>"
					placeholder="<?php echo esc_attr( 'tag' === $filter ? __( 'Tag names, comma separated', 'nrds-theme' ) : __( 'IDs, comma separated', 'nrds-theme' ) ); ?>">
			<?php endif; ?>
		</p>
	<?php endforeach; ?>
	<p class="description">
		<?php
		printf(
			/* translators: %s: [nrds_booking] shortcode. */
			esc_html__( 'To place a form elsewhere on the page, use %s. Buttons linking to #booking jump to the form.', 'nrds-theme' ),
			'<code>[nrds_booking type="booking"]</code>'
		);
		?>
	</p>
	<?php
}

/**
 * Save the Booking box.
 *
 * @param int $post_id Post ID.
 */
function nrds_amelia_save_meta( $post_id ) {
	if ( ! isset( $_POST['nrds_amelia_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nrds_amelia_nonce'] ) ), 'nrds_amelia_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$type = isset( $_POST['nrds_booking_type'] ) ? sanitize_key( wp_unslash( $_POST['nrds_booking_type'] ) ) : '';
	if ( ! array_key_exists( $type, nrds_amelia_form_types() ) ) {
		foreach ( array( '_nrds_booking_type', '_nrds_booking_heading', '_nrds_booking_position', '_nrds_booking_filters' ) as $meta ) {
			delete_post_meta( $post_id, $meta );
		}
		return;
	}

	$raw     = isset( $_POST['nrds_booking_filters'] ) && is_array( $_POST['nrds_booking_filters'] ) ? map_deep( wp_unslash( $_POST['nrds_booking_filters'] ), 'sanitize_text_field' ) : array();
	$filters = array();
	foreach ( array_keys( nrds_amelia_filters() ) as $filter ) {
		$value = isset( $raw[ $filter ] ) ? nrds_amelia_clean_filter( $filter, $raw[ $filter ] ) : '';
		if ( '' !== $value ) {
			$filters[ $filter ] = $value;
		}
	}
	$heading  = isset( $_POST['nrds_booking_heading'] ) ? sanitize_text_field( wp_unslash( $_POST['nrds_booking_heading'] ) ) : '';
	$position = isset( $_POST['nrds_booking_position'] ) && 'before' === $_POST['nrds_booking_position'] ? 'before' : 'after';

	update_post_meta( $post_id, '_nrds_booking_type', $type );
	update_post_meta( $post_id, '_nrds_booking_position', $position );
	foreach ( array(
		'_nrds_booking_heading' => $heading,
		'_nrds_booking_filters' => $filters,
	) as $meta => $value ) {
		if ( empty( $value ) ) {
			delete_post_meta( $post_id, $meta );
		} else {
			update_post_meta( $post_id, $meta, $value );
		}
	}
}
add_action( 'save_post', 'nrds_amelia_save_meta' );

/**
 * Create a booking page with the step-by-step form.
 */
function nrds_amelia_create_page() {
	check_admin_referer( 'nrds_amelia_create_page' );
	if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'publish_pages' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to create pages.', 'nrds-theme' ), 403 );
	}

	$page_id = nrds_amelia_booking_page();
	if ( ! $page_id ) {
		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => __( 'Book an Appointment', 'nrds-theme' ),
				'post_content' => "<!-- wp:paragraph -->\n<p>" . esc_html__( 'Pick a service and a time that suits you. You\'ll get a confirmation by email.', 'nrds-theme' ) . "</p>\n<!-- /wp:paragraph -->",
				'meta_input'   => array(
					'_nrds_booking_type'     => 'booking',
					'_nrds_booking_position' => 'after',
				),
			)
		);
		if ( ! is_wp_error( $page_id ) && $page_id ) {
			update_option( 'nrds_amelia_booking_page', (int) $page_id, false );
		}
	}

	wp_safe_redirect( admin_url( 'themes.php?page=nrds-theme-settings&tab=integrations&nrds-booking-page=1#nrds-card-amelia' ) );
	exit;
}
add_action( 'admin_post_nrds_amelia_create_page', 'nrds_amelia_create_page' );

/**
 * The booking page the theme created, if it still exists.
 *
 * @return int Page ID, or 0.
 */
function nrds_amelia_booking_page() {
	$page_id = (int) get_option( 'nrds_amelia_booking_page' );
	return $page_id && 'page' === get_post_type( $page_id ) && 'trash' !== get_post_status( $page_id ) ? $page_id : 0;
}

/**
 * Theme values to enter in Amelia → Customize.
 *
 * @return array label => value
 */
function nrds_amelia_color_map() {
	$palette = nrds_palette();
	$fonts   = nrds_fonts();
	$body    = nrds_setting( 'font_body' );
	return array(
		__( 'Primary color', 'nrds-theme' )       => $palette['--nrd-primary'],
		__( 'Primary button text', 'nrds-theme' ) => $palette['--nrd-on-primary'],
		__( 'Form background', 'nrds-theme' )     => $palette['--nrd-light'],
		__( 'Heading text', 'nrds-theme' )        => $palette['--nrd-dark'],
		__( 'Content text', 'nrds-theme' )        => $palette['--nrd-dark'],
		__( 'Sidebar background', 'nrds-theme' )  => $palette['--nrd-dark'],
		__( 'Sidebar text', 'nrds-theme' )        => $palette['--nrd-light'],
		__( 'Input border', 'nrds-theme' )        => $palette['--nrd-border'],
		__( 'Font', 'nrds-theme' )                => isset( $fonts[ $body ] ) ? $fonts[ $body ][0] : $body,
	);
}

/**
 * Booking page, team grid help and style, and Amelia → Customize values on
 * the Amelia card (Integrations tab).
 *
 * @param array $values Saved values.
 */
function nrds_amelia_integration_panel( $values = array() ) {
	$page_id = nrds_amelia_booking_page();
	if ( isset( $_GET['nrds-booking-page'] ) && $page_id ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
		echo '<div class="notice notice-success inline"><p>' . esc_html__( 'The booking page is ready.', 'nrds-theme' ) . '</p></div>';
	}

	echo '<h4>' . esc_html__( 'Booking page', 'nrds-theme' ) . '</h4>';
	if ( $page_id ) {
		printf(
			'<p>%1$s <a href="%2$s">%3$s</a> · <a href="%4$s">%5$s</a></p><p class="description">%6$s <code>%7$s</code></p>',
			esc_html( get_the_title( $page_id ) ),
			esc_url( get_permalink( $page_id ) ),
			esc_html__( 'View', 'nrds-theme' ),
			esc_url( get_edit_post_link( $page_id ) ),
			esc_html__( 'Edit', 'nrds-theme' ),
			esc_html__( 'To send the header button there, use this link in Header → Button link:', 'nrds-theme' ),
			esc_html( get_permalink( $page_id ) . '#booking' )
		);
	} else {
		printf(
			'<p><a class="button" href="%1$s">%2$s</a></p><p class="description">%3$s</p>',
			esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=nrds_amelia_create_page' ), 'nrds_amelia_create_page' ) ),
			esc_html__( 'Create a booking page', 'nrds-theme' ),
			esc_html__( 'Publishes a "Book an Appointment" page with Amelia\'s step-by-step booking form. Any page or post can show a form from its Booking box.', 'nrds-theme' )
		);
	}

	nrds_amelia_team_grid_help();
	nrds_amelia_team_style_settings( $values );

	echo '<h4>' . esc_html__( 'Values for Amelia → Customize', 'nrds-theme' ) . '</h4>';
	echo '<p class="description">' . esc_html__( 'Matching styles the forms on the site. Copy these into Amelia → Customize so its emails and anything it renders outside the theme match too.', 'nrds-theme' ) . '</p>';
	echo '<table class="widefat striped nrds-color-map"><tbody>';
	foreach ( nrds_amelia_color_map() as $label => $value ) {
		$swatch = 0 === strpos( $value, '#' ) ? '<span class="nrds-swatch" style="background:' . esc_attr( $value ) . '"></span>' : '';
		printf( '<tr><th scope="row">%1$s</th><td>%2$s<code>%3$s</code></td></tr>', esc_html( $label ), $swatch, esc_html( $value ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $swatch is built from escaped parts.
	}
	echo '</tbody></table>';
}
add_action( 'nrds_integration_panel_amelia', 'nrds_amelia_integration_panel' );

// [amelia_team_grid]: the team grid with filters.
require_once __DIR__ . '/amelia-team-grid.php';
