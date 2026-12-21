<?php
/**
 * [amelia_team_grid]: a grid of Amelia employees (providers) with their
 * photo, locations, services and bio, a "Book with …" button and, when
 * events_url is set, a "Next event" button. Location and service filter
 * buttons above the grid narrow it down (assets/js/amelia-team-grid.js).
 *
 * Attributes:
 * - booking_url    Page with the Amelia booking form. Default /booking/.
 *                  The employee's ID is added as ?ameliaEmployeeId=.
 * - events_url     Page with the Amelia event list. Empty hides "Next event".
 * - ids            Only these employee IDs, in this order (comma separated).
 * - exclude        Leave out these employee IDs.
 *
 * On/off switches (1 or 0; true, yes and on also work), all on by default:
 * - show_services          Services at all: badges and filters.
 * - show_locations         Locations at all: badges and filters.
 * - show_service_badges    Service badges on the cards.
 * - show_location_badges   Location badges on the cards.
 * - show_filters           The filter bar.
 * - show_service_filters   Service buttons in the filter bar.
 * - show_location_filters  Location buttons in the filter bar.
 * - show_photo             The photo.
 * - show_name              The name.
 * - show_bio               The bio.
 * - show_book_button       "Book with …".
 * - show_event_button      "Next event" (also needs events_url).
 * - show_empty_message     "No team members match …" when filters hide all.
 *
 * A card's services and locations still drive the filters when its badges
 * are hidden.
 *
 * Its look is set in Theme Settings → Integrations → Amelia → Team grid
 * style (see nrds_amelia_team_style_colors() and the settings below).
 *
 * Reads Amelia's own tables. Column names differ between Amelia versions,
 * so each is looked up from a list of known names. Styles: amelia.css.
 *
 * Loaded by inc/integrations/amelia.php.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The first of the candidate column names that an Amelia table has.
 *
 * @param string   $table      Full table name.
 * @param string[] $candidates Column names, most likely first.
 * @return string The column found, or the first candidate.
 */
function nrds_amelia_team_column( $table, $candidates ) {
	global $wpdb;
	static $columns = array();

	if ( ! isset( $columns[ $table ] ) ) {
		$suppress = $wpdb->suppress_errors( true );
		$found    = $wpdb->get_col( "SHOW COLUMNS FROM `{$table}`", 0 ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Amelia's own table; the name is fixed in nrds_amelia_team_schema().
		$wpdb->suppress_errors( $suppress );

		$columns[ $table ] = is_array( $found ) ? array_flip( $found ) : array();
	}
	foreach ( $candidates as $candidate ) {
		if ( isset( $columns[ $table ][ $candidate ] ) ) {
			return $candidate;
		}
	}
	return $candidates[0];
}

/**
 * Amelia's tables and the columns the grid reads.
 *
 * @return array { tables: name => table, cols: key => column }
 */
function nrds_amelia_team_schema() {
	global $wpdb;

	$t = array(
		'users'       => $wpdb->prefix . 'amelia_users',
		'svc_join'    => $wpdb->prefix . 'amelia_providers_to_services',
		'services'    => $wpdb->prefix . 'amelia_services',
		'loc_join'    => $wpdb->prefix . 'amelia_providers_to_locations',
		'locations'   => $wpdb->prefix . 'amelia_locations',
		'evt_join'    => $wpdb->prefix . 'amelia_events_to_providers',
		'events'      => $wpdb->prefix . 'amelia_events',
		'evt_periods' => $wpdb->prefix . 'amelia_events_periods',
	);

	$user_keys = array( 'userId', 'providerId', 'user_id', 'provider_id' );

	return array(
		'tables' => $t,
		'cols'   => array(
			'user_id'           => nrds_amelia_team_column( $t['users'], array( 'id' ) ),
			'user_first'        => nrds_amelia_team_column( $t['users'], array( 'firstName', 'first_name' ) ),
			'user_last'         => nrds_amelia_team_column( $t['users'], array( 'lastName', 'last_name' ) ),
			'user_photo_full'   => nrds_amelia_team_column( $t['users'], array( 'pictureFullPath', 'picture_full_path' ) ),
			'user_photo_thumb'  => nrds_amelia_team_column( $t['users'], array( 'pictureThumbPath', 'picture_thumb_path' ) ),
			'user_bio'          => nrds_amelia_team_column( $t['users'], array( 'description', 'note', 'bio' ) ),
			'user_type'         => nrds_amelia_team_column( $t['users'], array( 'type' ) ),
			'user_status'       => nrds_amelia_team_column( $t['users'], array( 'status' ) ),

			'svc_join_user'     => nrds_amelia_team_column( $t['svc_join'], $user_keys ),
			'svc_join_svc'      => nrds_amelia_team_column( $t['svc_join'], array( 'serviceId', 'service_id' ) ),
			'svc_id'            => nrds_amelia_team_column( $t['services'], array( 'id' ) ),
			'svc_name'          => nrds_amelia_team_column( $t['services'], array( 'name' ) ),
			'svc_status'        => nrds_amelia_team_column( $t['services'], array( 'status' ) ),

			'loc_join_user'     => nrds_amelia_team_column( $t['loc_join'], $user_keys ),
			'loc_join_loc'      => nrds_amelia_team_column( $t['loc_join'], array( 'locationId', 'location_id' ) ),
			'loc_id'            => nrds_amelia_team_column( $t['locations'], array( 'id' ) ),
			'loc_name'          => nrds_amelia_team_column( $t['locations'], array( 'name' ) ),
			'loc_status'        => nrds_amelia_team_column( $t['locations'], array( 'status' ) ),

			'evt_join_user'     => nrds_amelia_team_column( $t['evt_join'], $user_keys ),
			'evt_join_evt'      => nrds_amelia_team_column( $t['evt_join'], array( 'eventId', 'event_id' ) ),
			'evt_id'            => nrds_amelia_team_column( $t['events'], array( 'id' ) ),
			'evt_status'        => nrds_amelia_team_column( $t['events'], array( 'status' ) ),
			'evt_periods_evt'   => nrds_amelia_team_column( $t['evt_periods'], array( 'eventId', 'event_id' ) ),
			'evt_periods_start' => nrds_amelia_team_column( $t['evt_periods'], array( 'periodStart', 'period_start' ) ),
		),
	);
}

/**
 * Comma-separated IDs as unique positive integers.
 *
 * @param string $csv IDs.
 * @return int[]
 */
function nrds_amelia_team_ids( $csv ) {
	return array_values( array_unique( array_filter( array_map( 'absint', explode( ',', (string) $csv ) ) ) ) );
}

/**
 * Whether a shortcode attribute is turned on (1, true, yes or on).
 *
 * @param string $value Attribute value.
 * @return bool
 */
function nrds_amelia_team_on( $value ) {
	return in_array( strtolower( trim( (string) $value ) ), array( '1', 'true', 'yes', 'on' ), true );
}

/**
 * Visible employees, in the order of the ids attribute or by name.
 *
 * @param array $schema  From nrds_amelia_team_schema().
 * @param int[] $only    Only these IDs.
 * @param int[] $exclude Not these IDs.
 * @return object[] Rows { uid, first_name, last_name, photo_full, photo_thumb, bio }.
 */
function nrds_amelia_team_employees( $schema, $only, $exclude ) {
	global $wpdb;

	$c      = $schema['cols'];
	$where  = array(
		"`{$c['user_type']}` = 'provider'",
		"`{$c['user_status']}` = 'visible'",
	);
	$params = array();

	if ( $only ) {
		$where[] = "`{$c['user_id']}` IN (" . implode( ',', array_fill( 0, count( $only ), '%d' ) ) . ')';
		$params  = array_merge( $params, $only );
	}
	if ( $exclude ) {
		$where[] = "`{$c['user_id']}` NOT IN (" . implode( ',', array_fill( 0, count( $exclude ), '%d' ) ) . ')';
		$params  = array_merge( $params, $exclude );
	}
	if ( $only ) {
		$order  = "FIELD(`{$c['user_id']}`, " . implode( ',', array_fill( 0, count( $only ), '%d' ) ) . ')';
		$params = array_merge( $params, $only );
	} else {
		$order = "`{$c['user_first']}` ASC, `{$c['user_last']}` ASC";
	}

	$sql = "SELECT `{$c['user_id']}` AS uid, `{$c['user_first']}` AS first_name, `{$c['user_last']}` AS last_name,
			`{$c['user_photo_full']}` AS photo_full, `{$c['user_photo_thumb']}` AS photo_thumb, `{$c['user_bio']}` AS bio
		FROM `{$schema['tables']['users']}`
		WHERE " . implode( ' AND ', $where ) . "
		ORDER BY {$order}";

	$suppress = $wpdb->suppress_errors( true );
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared -- Amelia's own tables; names come from nrds_amelia_team_schema() and values are placeholders.
	$rows = $params ? $wpdb->get_results( $wpdb->prepare( $sql, $params ) ) : $wpdb->get_results( $sql );
	$wpdb->suppress_errors( $suppress );

	return is_array( $rows ) ? $rows : array();
}

/**
 * Names linked to each employee through an Amelia join table, such as
 * services or locations, visible ones only.
 *
 * @param array  $schema  From nrds_amelia_team_schema().
 * @param string $kind    'svc' (services) or 'loc' (locations).
 * @param int[]  $emp_ids Employee IDs.
 * @return array { by_emp: uid => string[], all: string[] sorted }
 */
function nrds_amelia_team_names( $schema, $kind, $emp_ids ) {
	global $wpdb;

	$c     = $schema['cols'];
	$join  = $schema['tables'][ 'svc' === $kind ? 'svc_join' : 'loc_join' ];
	$table = $schema['tables'][ 'svc' === $kind ? 'services' : 'locations' ];
	$user  = $c[ $kind . '_join_user' ];
	$link  = $c[ 'svc' === $kind ? 'svc_join_svc' : 'loc_join_loc' ];
	$id    = $c[ $kind . '_id' ];
	$name  = $c[ $kind . '_name' ];
	$state = $c[ $kind . '_status' ];
	$in    = implode( ',', array_fill( 0, count( $emp_ids ), '%d' ) );

	$suppress = $wpdb->suppress_errors( true );
	$rows     = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- Amelia's own tables; names come from nrds_amelia_team_schema(), and {$in} holds the %d placeholders.
			"SELECT j.`{$user}` AS user_id, t.`{$name}` AS item_name FROM `{$join}` j INNER JOIN `{$table}` t ON t.`{$id}` = j.`{$link}` WHERE j.`{$user}` IN ({$in}) AND t.`{$state}` = 'visible' ORDER BY t.`{$name}` ASC",
			$emp_ids
		)
	);
	$wpdb->suppress_errors( $suppress );

	$by_emp = array();
	$all    = array();
	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		$by_emp[ (int) $row->user_id ][] = (string) $row->item_name;
		$all[ (string) $row->item_name ] = (string) $row->item_name;
	}
	natcasesort( $all );

	return array(
		'by_emp' => $by_emp,
		'all'    => $all,
	);
}

/**
 * Each employee's next upcoming approved event.
 *
 * @param array $schema  From nrds_amelia_team_schema().
 * @param int[] $emp_ids Employee IDs.
 * @return array uid => event ID
 */
function nrds_amelia_team_next_events( $schema, $emp_ids ) {
	global $wpdb;

	$c   = $schema['cols'];
	$t   = $schema['tables'];
	$in  = implode( ',', array_fill( 0, count( $emp_ids ), '%d' ) );
	$sql = "SELECT ep.`{$c['evt_join_user']}` AS user_id, e.`{$c['evt_id']}` AS event_id, MIN(p.`{$c['evt_periods_start']}`) AS next_start
		FROM `{$t['evt_join']}` ep
		INNER JOIN `{$t['events']}` e ON e.`{$c['evt_id']}` = ep.`{$c['evt_join_evt']}`
		INNER JOIN `{$t['evt_periods']}` p ON p.`{$c['evt_periods_evt']}` = e.`{$c['evt_id']}`
		WHERE ep.`{$c['evt_join_user']}` IN ({$in})
			AND e.`{$c['evt_status']}` = 'approved'
			AND p.`{$c['evt_periods_start']}` >= %s
		GROUP BY ep.`{$c['evt_join_user']}`, e.`{$c['evt_id']}`
		ORDER BY next_start ASC";

	$suppress = $wpdb->suppress_errors( true );
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared -- Amelia's own tables; names come from nrds_amelia_team_schema() and values are placeholders.
	$rows = $wpdb->get_results( $wpdb->prepare( $sql, array_merge( $emp_ids, array( gmdate( 'Y-m-d H:i:s' ) ) ) ) );
	$wpdb->suppress_errors( $suppress );

	$next = array();
	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		if ( ! isset( $next[ (int) $row->user_id ] ) ) {
			$next[ (int) $row->user_id ] = (int) $row->event_id;
		}
	}
	return $next;
}

/**
 * [amelia_team_grid] shortcode.
 *
 * @param array|string $atts Shortcode attributes (see the file header).
 * @return string
 */
function nrds_amelia_team_grid_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'booking_url'           => '/booking/',
			'events_url'            => '',
			'ids'                   => '',
			'exclude'               => '',
			'show_services'         => '1',
			'show_locations'        => '1',
			'show_service_badges'   => '1',
			'show_location_badges'  => '1',
			'show_filters'          => '1',
			'show_service_filters'  => '1',
			'show_location_filters' => '1',
			'show_photo'            => '1',
			'show_name'             => '1',
			'show_bio'              => '1',
			'show_book_button'      => '1',
			'show_event_button'     => '1',
			'show_empty_message'    => '1',
		),
		$atts,
		'amelia_team_grid'
	);

	$show = array();
	foreach ( $atts as $key => $value ) {
		if ( 0 === strpos( $key, 'show_' ) ) {
			$show[ substr( $key, 5 ) ] = nrds_amelia_team_on( $value );
		}
	}

	$schema    = nrds_amelia_team_schema();
	$employees = nrds_amelia_team_employees( $schema, nrds_amelia_team_ids( $atts['ids'] ), nrds_amelia_team_ids( $atts['exclude'] ) );
	if ( ! $employees ) {
		return '';
	}

	$emp_ids   = array_map(
		static function ( $emp ) {
			return (int) $emp->uid;
		},
		$employees
	);
	$empty     = array(
		'by_emp' => array(),
		'all'    => array(),
	);
	$services  = $show['services'] ? nrds_amelia_team_names( $schema, 'svc', $emp_ids ) : $empty;
	$locations = $show['locations'] ? nrds_amelia_team_names( $schema, 'loc', $emp_ids ) : $empty;
	$events    = $show['event_button'] && '' !== trim( $atts['events_url'] ) ? nrds_amelia_team_next_events( $schema, $emp_ids ) : array();

	// Filter buttons per group, and badges per group.
	$filter_groups = array(
		'location' => $show['filters'] && $show['location_filters'] ? $locations['all'] : array(),
		'service'  => $show['filters'] && $show['service_filters'] ? $services['all'] : array(),
	);
	$badge_groups  = array(
		'location' => $show['location_badges'],
		'service'  => $show['service_badges'],
	);

	$wrapper_id  = wp_unique_id( 'amelia-team-' );
	$has_filters = $filter_groups['location'] || $filter_groups['service'];

	if ( $has_filters ) {
		wp_enqueue_script( 'nrds-amelia-team-grid', NRDS_URI . '/assets/js/amelia-team-grid.js', array(), NRDS_VERSION, true );
	}

	ob_start();
	?>
	<div id="<?php echo esc_attr( $wrapper_id ); ?>" class="amelia-team-wrapper<?php echo 'theme' === nrds_setting( 'atg_palette' ) ? ' amelia-team-wrapper--theme' : ''; ?>">
		<?php if ( $has_filters ) : ?>
			<div class="amelia-team-filters" role="group" aria-label="<?php esc_attr_e( 'Filter team members', 'nrds-theme' ); ?>">
				<button type="button" class="amelia-filter-btn is-active" aria-pressed="true" data-filter-type="all" data-filter-value="">
					<?php esc_html_e( 'All', 'nrds-theme' ); ?>
				</button>
				<?php
				foreach ( $filter_groups as $group => $names ) :
					if ( ! $names ) {
						continue;
					}
					?>
					<span class="amelia-filter-group" data-group="<?php echo esc_attr( $group ); ?>">
						<?php foreach ( $names as $item ) : ?>
							<button type="button" class="amelia-filter-btn" aria-pressed="false" data-filter-type="<?php echo esc_attr( $group ); ?>" data-filter-value="<?php echo esc_attr( $item ); ?>">
								<?php echo esc_html( $item ); ?>
							</button>
						<?php endforeach; ?>
					</span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="amelia-team-grid">
			<?php
			foreach ( $employees as $emp ) :
				$uid        = (int) $emp->uid;
				$name       = trim( $emp->first_name . ' ' . $emp->last_name );
				$photo      = ! empty( $emp->photo_full ) ? $emp->photo_full : $emp->photo_thumb;
				$emp_locs   = $locations['by_emp'][ $uid ] ?? array();
				$emp_svcs   = $services['by_emp'][ $uid ] ?? array();
				$next_event = $events[ $uid ] ?? 0;
				$book_link  = add_query_arg( 'ameliaEmployeeId', $uid, $atts['booking_url'] );
				?>
				<div class="amelia-team-card"
					data-locations="<?php echo esc_attr( wp_json_encode( array_values( $emp_locs ) ) ); ?>"
					data-services="<?php echo esc_attr( wp_json_encode( array_values( $emp_svcs ) ) ); ?>">
					<?php if ( $show['photo'] && $photo ) : ?>
						<img class="amelia-team-photo" src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy" decoding="async">
					<?php endif; ?>

					<?php if ( $show['name'] ) : ?>
						<h3 class="amelia-team-name"><?php echo esc_html( $name ); ?></h3>
					<?php endif; ?>

					<?php
					foreach ( array(
						'location' => $emp_locs,
						'service'  => $emp_svcs,
					) as $group => $names ) :
						if ( ! $names || ! $badge_groups[ $group ] ) {
							continue;
						}
						?>
						<div class="amelia-team-badges amelia-team-<?php echo esc_attr( $group ); ?>s">
							<?php foreach ( $names as $item ) : ?>
								<span class="amelia-badge amelia-badge-<?php echo esc_attr( $group ); ?>"><?php echo esc_html( $item ); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>

					<?php if ( $show['bio'] && ! empty( $emp->bio ) ) : ?>
						<div class="amelia-team-bio"><?php echo wp_kses_post( $emp->bio ); ?></div>
					<?php endif; ?>

					<?php if ( $show['book_button'] || $next_event ) : ?>
						<div class="amelia-team-actions">
							<?php if ( $show['book_button'] ) : ?>
								<a class="amelia-team-book-btn" href="<?php echo esc_url( $book_link ); ?>">
									<?php
									/* translators: %s: employee's first name. */
									echo esc_html( sprintf( __( 'Book with %s', 'nrds-theme' ), $emp->first_name ) );
									?>
								</a>
							<?php endif; ?>
							<?php
							if ( $next_event ) :
								$event_link = add_query_arg(
									array(
										'ameliaEventId'    => $next_event,
										'ameliaEventPopup' => $next_event,
									),
									$atts['events_url']
								);
								?>
								<a class="amelia-team-event-btn" href="<?php echo esc_url( $event_link ); ?>">
									<?php esc_html_e( 'Next Event', 'nrds-theme' ); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ( $has_filters && $show['empty_message'] ) : ?>
			<p class="amelia-team-empty" hidden><?php esc_html_e( 'No team members match the selected filters.', 'nrds-theme' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'amelia_team_grid', 'nrds_amelia_team_grid_shortcode' );

/**
 * How to use [amelia_team_grid], on the Amelia card (Integrations tab).
 */
function nrds_amelia_team_grid_help() {
	$switches = array(
		'show_photo'            => __( 'photo', 'nrds-theme' ),
		'show_name'             => __( 'name', 'nrds-theme' ),
		'show_bio'              => __( 'bio', 'nrds-theme' ),
		'show_book_button'      => __( '"Book with …" button', 'nrds-theme' ),
		'show_event_button'     => __( '"Next Event" button', 'nrds-theme' ),
		'show_location_badges'  => __( 'location badges', 'nrds-theme' ),
		'show_service_badges'   => __( 'service badges', 'nrds-theme' ),
		'show_filters'          => __( 'the filter bar', 'nrds-theme' ),
		'show_location_filters' => __( 'location filter buttons', 'nrds-theme' ),
		'show_service_filters'  => __( 'service filter buttons', 'nrds-theme' ),
		'show_empty_message'    => __( '"no matches" message', 'nrds-theme' ),
		'show_locations'        => __( 'locations altogether', 'nrds-theme' ),
		'show_services'         => __( 'services altogether', 'nrds-theme' ),
	);

	echo '<h4>' . esc_html__( 'Team grid', 'nrds-theme' ) . '</h4>';
	printf(
		'<p>%1$s</p><p><code>[amelia_team_grid booking_url="/booking/" events_url="/events/"]</code></p>',
		esc_html__( 'Shows your Amelia employees as cards (photo, name, locations, services, bio, a "Book with …" button and their next event) with location and service filter buttons. Put the shortcode in a Shortcode block, an Elementor Shortcode widget or a text widget.', 'nrds-theme' )
	);
	echo '<ul class="ul-disc">';
	printf( '<li><code>booking_url</code>: %s</li>', esc_html__( 'page with the Amelia booking form (default /booking/); the button opens it with that employee picked.', 'nrds-theme' ) );
	printf( '<li><code>events_url</code>: %s</li>', esc_html__( 'page with the Amelia event list; leave it out to hide "Next Event".', 'nrds-theme' ) );
	printf( '<li><code>ids</code>, <code>exclude</code>: %s</li>', esc_html__( 'employee IDs, comma separated: only these (in this order), or all but these. The Booking box shows each employee\'s ID.', 'nrds-theme' ) );
	echo '</ul>';

	$items = array();
	foreach ( $switches as $attr => $label ) {
		$items[] = '<code>' . esc_html( $attr ) . '</code> ' . esc_html( $label );
	}
	printf(
		'<p class="description">%1$s %2$s</p>',
		esc_html__( 'On/off switches, all on by default; add one with 0 to turn that part off, for example show_bio="0":', 'nrds-theme' ),
		implode( ', ', $items ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	);
}

/**
 * Team grid colors that Theme Settings can change.
 *
 * @return array setting key => [ label, CSS custom property, stylesheet color ]
 */
function nrds_amelia_team_style_colors() {
	return array(
		'atg_bg'           => array( __( 'Card background', 'nrds-theme' ), '--atg-bg', '#ffffff' ),
		'atg_border'       => array( __( 'Card border', 'nrds-theme' ), '--atg-border', '#e5e7eb' ),
		'atg_text'         => array( __( 'Text', 'nrds-theme' ), '--atg-text', '#111827' ),
		'atg_muted'        => array( __( 'Bio text', 'nrds-theme' ), '--atg-muted', '#4b5563' ),
		'atg_accent'       => array( __( 'Buttons and active filter', 'nrds-theme' ), '--atg-accent', '#111827' ),
		'atg_accent_hover' => array( __( 'Button hover', 'nrds-theme' ), '--atg-accent-hover', '#1f2937' ),
		'atg_accent_text'  => array( __( 'Button text', 'nrds-theme' ), '--atg-accent-text', '#ffffff' ),
		'atg_loc_bg'       => array( __( 'Location badge background', 'nrds-theme' ), '--atg-loc-bg', '#eef2ff' ),
		'atg_loc_text'     => array( __( 'Location badge text', 'nrds-theme' ), '--atg-loc-text', '#3730a3' ),
		'atg_svc_bg'       => array( __( 'Service badge background', 'nrds-theme' ), '--atg-svc-bg', '#f3f4f6' ),
		'atg_svc_text'     => array( __( 'Service badge text', 'nrds-theme' ), '--atg-svc-text', '#1f2937' ),
	);
}

/**
 * Team grid sizes that Theme Settings can change.
 *
 * @return array setting key => CSS custom property
 */
function nrds_amelia_team_style_sizes() {
	return array(
		'atg_radius'   => '--atg-radius',
		'atg_gap'      => '--atg-gap',
		'atg_card_min' => '--atg-card-min',
	);
}

/**
 * Register the team grid colors as settings.
 *
 * @param array $fields key => [ label, color used while blank ].
 * @return array
 */
function nrds_amelia_team_color_fields( $fields ) {
	foreach ( nrds_amelia_team_style_colors() as $key => $color ) {
		$fields[ $key ] = array( $color[0], $color[2] );
	}
	return $fields;
}
add_filter( 'nrds_extra_color_fields', 'nrds_amelia_team_color_fields' );

/**
 * Register the team grid sizes as settings.
 *
 * @param array $fields key => [ label, default, min, max, step, unit ].
 * @return array
 */
function nrds_amelia_team_number_fields( $fields ) {
	return $fields + array(
		'atg_radius'   => array( __( 'Card corner radius', 'nrds-theme' ), 10, 0, 40, 1, 'px' ),
		'atg_gap'      => array( __( 'Space between cards', 'nrds-theme' ), 24, 0, 80, 2, 'px' ),
		'atg_card_min' => array( __( 'Narrowest card width', 'nrds-theme' ), 260, 160, 480, 10, 'px' ),
	);
}
add_filter( 'nrds_number_fields', 'nrds_amelia_team_number_fields' );

/**
 * Register the team grid color scheme as a setting.
 *
 * @param array $fields key => [ choices, default ].
 * @return array
 */
function nrds_amelia_team_choice_fields( $fields ) {
	$fields['atg_palette'] = array(
		array(
			'neutral' => __( 'Neutral grays (the grid\'s own colors)', 'nrds-theme' ),
			'theme'   => __( 'Theme colors (Colors tab)', 'nrds-theme' ),
		),
		'neutral',
	);
	return $fields;
}
add_filter( 'nrds_choice_fields', 'nrds_amelia_team_choice_fields' );

/**
 * CSS for the team grid colors and sizes changed in Theme Settings.
 *
 * Only values that differ from the stylesheet are printed, so an untouched
 * setting keeps following amelia.css (and the color scheme).
 *
 * @return string
 */
function nrds_amelia_team_style_css() {
	$saved = nrds_site_settings();
	$vars  = '';
	foreach ( nrds_amelia_team_style_colors() as $key => $color ) {
		$value = isset( $saved[ $key ] ) ? sanitize_hex_color( $saved[ $key ] ) : '';
		if ( $value ) {
			$vars .= $color[1] . ':' . $value . ';';
		}
	}
	$numbers = nrds_number_fields();
	foreach ( nrds_amelia_team_style_sizes() as $key => $property ) {
		if ( isset( $saved[ $key ] ) && is_numeric( $saved[ $key ] ) ) {
			$value = nrds_clamp_number( $key, $saved[ $key ] );
			if ( $value !== $numbers[ $key ][1] ) {
				$vars .= $property . ':' . $value . 'px;';
			}
		}
	}
	return '' === $vars ? '' : '.amelia-team-wrapper{' . $vars . '}';
}

/**
 * Print the team grid settings after amelia.css.
 */
function nrds_amelia_team_enqueue_style() {
	$css = nrds_amelia_team_style_css();
	if ( '' !== $css && wp_style_is( 'nrds-amelia', 'enqueued' ) ) {
		wp_add_inline_style( 'nrds-amelia', $css );
	}
}
add_action( 'wp_enqueue_scripts', 'nrds_amelia_team_enqueue_style', 20 );

/**
 * "Team grid style" settings on the Amelia card (Integrations tab), printed
 * by nrds_amelia_integration_panel(), which runs only while the integration
 * does.
 *
 * @param array $values Saved values.
 */
function nrds_amelia_team_style_settings( $values ) {
	echo '<h4>' . esc_html__( 'Team grid style', 'nrds-theme' ) . '</h4>';
	echo '<p class="description">' . esc_html__( 'How [amelia_team_grid] looks on every page. Pick a color scheme, then change any color; leave a color blank to use the scheme\'s.', 'nrds-theme' ) . '</p>';
	echo '<table class="form-table nrds-atg-style" role="presentation"><tbody>';

	echo '<tr><th scope="row"><label for="nrds-atg-palette">' . esc_html__( 'Color scheme', 'nrds-theme' ) . '</label></th><td>';
	nrds_render_choice_field( 'atg_palette', $values, __( 'Color scheme', 'nrds-theme' ), false );
	echo '</td></tr>';

	foreach ( nrds_amelia_team_style_colors() as $key => $color ) {
		$id = 'nrds-' . str_replace( '_', '-', $key );
		printf(
			'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="text" id="%1$s" class="nrds-picker" name="nrds_theme_settings_options[%3$s]" value="%4$s" placeholder="%5$s"></td></tr>',
			esc_attr( $id ),
			esc_html( $color[0] ),
			esc_attr( $key ),
			esc_attr( isset( $values[ $key ] ) ? $values[ $key ] : '' ),
			esc_attr( $color[2] )
		);
	}

	foreach ( array_keys( nrds_amelia_team_style_sizes() ) as $key ) {
		$id = 'nrds-' . str_replace( '_', '-', $key );
		printf( '<tr><th scope="row"><label for="%1$s">%2$s</label></th><td>', esc_attr( $id ), esc_html( nrds_number_fields()[ $key ][0] ) );
		nrds_render_number_field( $key, $values );
		echo '</td></tr>';
	}

	echo '</tbody></table>';
}
