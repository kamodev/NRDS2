<?php
/**
 * Plugin integrations: WooCommerce, FunnelKit, Elementor, Amelia, Sensei LMS
 * and WP Course Listings.
 *
 * Each integration has a theme-wide switch in Appearance → Theme Settings →
 * Integrations (on by default). Its file loads only when the switch is on
 * and its plugin is active, so turning a switch off leaves that plugin
 * exactly as it would be with any other theme.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether WooCommerce is active.
 *
 * @return bool
 */
function nrds_woocommerce_active() {
	return class_exists( 'WooCommerce' );
}

/**
 * Whether FunnelKit (Funnel Builder) is active.
 *
 * @return bool
 */
function nrds_funnelkit_active() {
	return defined( 'WFFN_VERSION' ) || class_exists( 'WFFN_Core' );
}

/**
 * Whether Elementor is active.
 *
 * @return bool
 */
function nrds_elementor_active() {
	return defined( 'ELEMENTOR_VERSION' );
}

/**
 * Whether Amelia (Lite or Pro) is active.
 *
 * @return bool
 */
function nrds_amelia_active() {
	return defined( 'AMELIA_VERSION' ) || class_exists( '\\AmeliaBooking\\Plugin' );
}

/**
 * Whether Sensei LMS is active.
 *
 * @return bool
 */
function nrds_sensei_active() {
	return class_exists( 'Sensei_Main' ) || function_exists( 'Sensei' );
}

/**
 * Whether WP Course Listings is active.
 *
 * @return bool
 */
function nrds_courses_active() {
	return defined( 'WP_Course_Listings\\VERSION' );
}

/**
 * What loads each integration: slug => [ plugin check, file ].
 *
 * This list has no labels, so the loader below can use it before
 * translations are available. nrds_integrations() has the labels.
 *
 * @return array slug => [ callable detect, string file in inc/integrations/ ]
 */
function nrds_integration_loaders() {
	/**
	 * Filter what loads each integration. An integration added here also
	 * needs an entry in the nrds_integrations filter for the settings tab.
	 *
	 * @param array $loaders slug => [ detect, file ]. A file path that isn't
	 *                       absolute is relative to inc/integrations/.
	 */
	return apply_filters(
		'nrds_integration_loaders',
		array(
			'woocommerce'        => array( 'nrds_woocommerce_active', 'woocommerce/woocommerce.php' ),
			'funnelkit'          => array( 'nrds_funnelkit_active', 'funnelkit.php' ),
			'elementor'          => array( 'nrds_elementor_active', 'elementor.php' ),
			'amelia'             => array( 'nrds_amelia_active', 'amelia.php' ),
			'sensei'             => array( 'nrds_sensei_active', 'sensei-lms.php' ),
			'wp_course_listings' => array( 'nrds_courses_active', 'course-listings.php' ),
		)
	);
}

/**
 * The integrations as shown on the Integrations tab: slug => {
 *     name:    Plugin name.
 *     plugin:  Plugin file relative to the plugins folder (for status links).
 *     search:  Search term for the plugin installer.
 *     url:     Download page, for a plugin that isn't on WordPress.org (optional).
 *     summary: What the integration does.
 *     options: Setting key => [ label, description ] shown with it.
 * }
 *
 * @return array
 */
function nrds_integrations() {
	return apply_filters(
		'nrds_integrations',
		array(
			'woocommerce'        => array(
				'name'    => 'WooCommerce',
				'plugin'  => 'woocommerce/woocommerce.php',
				'search'  => 'woocommerce',
				'summary' => __( 'Shop, product, cart, checkout and account pages use the theme layout, colors and buttons. Adds the header cart and account icons, a Shop Sidebar, and the Store tab that sets up the pages a store needs. No WooCommerce templates are overridden, so WooCommerce updates never leave theme files out of date.', 'nrds-theme' ),
				'options' => array(
					'wc_checkout_header' => array( __( 'Checkout page header', 'nrds-theme' ), __( 'The minimal header shows only the logo and a secure-checkout note, so buyers are not pulled away from paying. The order confirmation always shows the full header.', 'nrds-theme' ) ),
				),
			),
			'funnelkit'          => array(
				'name'    => 'FunnelKit',
				'plugin'  => 'funnel-builder/funnel-builder.php',
				'search'  => 'funnelkit',
				'summary' => __( 'Funnel steps (sales, opt-in, checkout, upsell and thank-you pages) show only their own content: no title banner, sidebars, menu or post links. FunnelKit\'s own checkout designs keep their form styles.', 'nrds-theme' ),
				'options' => array(
					'funnel_header' => array( __( 'Funnel step header', 'nrds-theme' ), __( 'For a completely blank step, choose FunnelKit\'s "Canvas" template on that step instead.', 'nrds-theme' ) ),
				),
			),
			'elementor'          => array(
				'name'    => 'Elementor',
				'plugin'  => 'elementor/elementor.php',
				'search'  => 'elementor',
				'summary' => __( 'Pages built with Elementor run full width under the theme header. Elementor Pro\'s Theme Builder can replace the header, footer, single and archive templates. Elementor\'s global colors and fonts follow Theme Settings, and its buttons match the theme\'s button style.', 'nrds-theme' ),
				'options' => array(
					'elementor_full_width'     => array( __( 'Elementor pages', 'nrds-theme' ), __( 'Full width leaves out the sidebars and theme padding, so the Elementor layout controls the whole page. Whether the title banner with the featured image shows above it is set on the Post Header tab.', 'nrds-theme' ) ),
					'elementor_sync'           => array( __( 'Global colors and fonts', 'nrds-theme' ), __( 'When matched, Elementor\'s global colors follow the Colors tab (Primary = Dark, Secondary = Secondary, Text = Dark, Accent = Primary) and its global fonts follow the Typography tab. The theme\'s colors are also added as "NRDS" custom colors. Your own custom colors in Elementor are kept, and the previous values can be restored.', 'nrds-theme' ) ),
					'elementor_default_editor' => array( __( 'Editor for new pages and posts', 'nrds-theme' ), __( 'With Elementor as the default, "Add New" opens Elementor; an "Add New (Block Editor)" link stays in each menu.', 'nrds-theme' ) ),
				),
			),
			'amelia'             => array(
				'name'    => 'Amelia',
				'plugin'  => 'ameliabooking/ameliabooking.php',
				'search'  => 'amelia booking',
				'summary' => __( 'Adds a "Booking" box to posts and pages that shows an Amelia booking form, service catalog, event list, event calendar or customer panel with the content, narrowed to a service, category, employee, location, package, event or tag. [nrds_booking] places one anywhere, buttons linking to #booking jump to the form, and the forms take the theme colors and fonts. [amelia_team_grid] shows your team as cards with location and service filters.', 'nrds-theme' ),
				'options' => array(
					'amelia_match'   => array( __( 'Booking form style', 'nrds-theme' ), __( 'Matching applies the palette and fonts to Amelia\'s forms. The values to copy into Amelia → Customize are listed below, for its emails and customer panel.', 'nrds-theme' ) ),
					'amelia_sidebar' => array( __( 'Sidebars on pages with a booking form', 'nrds-theme' ), __( 'Hiding them gives the booking form the full width.', 'nrds-theme' ) ),
				),
			),
			'sensei'             => array(
				'name'    => 'Sensei LMS',
				'plugin'  => 'sensei-lms/sensei-lms.php',
				'search'  => 'sensei lms',
				'summary' => __( 'Tidies Sensei\'s course pages by hiding notices that don\'t apply to how NRDS runs courses.', 'nrds-theme' ),
				'options' => array(
					'sensei_hide_no_lessons'      => array( __( '"No published lessons" notice', 'nrds-theme' ), __( '"There are no published lessons in this course yet." on courses without published lessons.', 'nrds-theme' ) ),
					'sensei_hide_self_enrollment' => array( __( 'Self-enrollment notice', 'nrds-theme' ), __( '"Please contact the course administrator to sign up for this course." on courses that don\'t allow self-enrollment.', 'nrds-theme' ) ),
				),
			),
			'wp_course_listings' => array(
				'name'    => 'WP Course Listings',
				'plugin'  => 'wp-course-listings/wp-course-listings.php',
				'search'  => 'wp course listings',
				'url'     => 'https://github.com/kamodev/wp-course-listings/releases',
				'summary' => __( 'Course pages get the title banner with the course\'s featured image and their own sidebar settings on the Layout tab. [course_listings] uses the theme\'s cards, and course details, prices, filters and tables take the theme colors and fonts.', 'nrds-theme' ),
				'options' => array(
					'wcl_course_header' => array( __( 'Course page banner', 'nrds-theme' ), __( 'Uses the course\'s featured image. Each course can override it in its Header Image box.', 'nrds-theme' ) ),
					'wcl_card_style'    => array( __( 'Course listing cards', 'nrds-theme' ), __( 'Theme cards match the blog\'s and end with a "View course" link, unless the shortcode sets show_read_more="0".', 'nrds-theme' ) ),
				),
			),
		)
	);
}

/**
 * Integration switches and options as settings.
 *
 * @param array $fields key => [ choices, default ].
 * @return array
 */
function nrds_integration_choice_fields( $fields ) {
	$on_off = array(
		'on'  => __( 'On', 'nrds-theme' ),
		'off' => __( 'Off', 'nrds-theme' ),
	);
	foreach ( array_keys( nrds_integrations() ) as $slug ) {
		$fields[ 'integration_' . $slug ] = array( $on_off, 'on' );
	}

	$header = array(
		'full'    => __( 'Full site header and footer', 'nrds-theme' ),
		'minimal' => __( 'Minimal header and footer (logo only, distraction-free)', 'nrds-theme' ),
	);
	$hide   = array(
		'hide' => __( 'Hide it', 'nrds-theme' ),
		'show' => __( 'Show it', 'nrds-theme' ),
	);

	return $fields + array(
		'wc_checkout_header'          => array( $header, 'full' ),
		'funnel_header'               => array( $header, 'minimal' ),
		'elementor_full_width'        => array(
			array(
				'on'  => __( 'Full width, no theme title or sidebars', 'nrds-theme' ),
				'off' => __( 'Inside the theme layout, like any page', 'nrds-theme' ),
			),
			'on',
		),
		'elementor_page_header'       => array(
			array(
				'hide'     => __( 'No banner: the Elementor layout starts under the site header', 'nrds-theme' ),
				'featured' => __( 'Show the banner on pages that have a featured image', 'nrds-theme' ),
				'always'   => __( 'Always show the banner (featured image, else the default header image)', 'nrds-theme' ),
			),
			'hide',
		),
		'elementor_sync'              => array(
			array(
				'on'  => __( 'Keep matched to the theme', 'nrds-theme' ),
				'off' => __( 'Manage separately in Elementor', 'nrds-theme' ),
			),
			'on',
		),
		'elementor_default_editor'    => array(
			array(
				'block'     => __( 'Block editor', 'nrds-theme' ),
				'elementor' => __( 'Elementor', 'nrds-theme' ),
			),
			'block',
		),
		'amelia_match'                => array(
			array(
				'on'  => __( 'Match the theme colors and fonts', 'nrds-theme' ),
				'off' => __( 'Use the colors set in Amelia', 'nrds-theme' ),
			),
			'on',
		),
		'amelia_sidebar'              => array(
			array(
				'hide' => __( 'Hide sidebars', 'nrds-theme' ),
				'keep' => __( 'Keep the usual sidebars', 'nrds-theme' ),
			),
			'hide',
		),
		'sensei_hide_no_lessons'      => array( $hide, 'hide' ),
		'sensei_hide_self_enrollment' => array( $hide, 'hide' ),
		'wcl_course_header'           => array(
			array(
				'show'     => __( 'Show', 'nrds-theme' ),
				'featured' => __( 'Only when it has a featured image', 'nrds-theme' ),
				'hide'     => __( 'Hide', 'nrds-theme' ),
			),
			'featured',
		),
		'wcl_card_style'              => array(
			array(
				'theme'  => __( 'Theme cards, like the blog', 'nrds-theme' ),
				'plugin' => __( 'The plugin\'s own cards', 'nrds-theme' ),
			),
			'theme',
		),
	);
}
add_filter( 'nrds_choice_fields', 'nrds_integration_choice_fields' );

/**
 * Whether an integration's plugin is active.
 *
 * @param string $slug Integration slug.
 * @return bool
 */
function nrds_integration_plugin_active( $slug ) {
	$loaders = nrds_integration_loaders();
	return isset( $loaders[ $slug ] ) && is_callable( $loaders[ $slug ][0] ) && call_user_func( $loaders[ $slug ][0] );
}

/**
 * Whether an integration is switched on (Theme Settings → Integrations).
 *
 * Reads the saved switch directly rather than through nrds_setting(), whose
 * defaults carry translated labels that can't load this early.
 *
 * @param string $slug Integration slug.
 * @return bool
 */
function nrds_integration_switched_on( $slug ) {
	$saved = nrds_site_settings();
	return ! isset( $saved[ 'integration_' . $slug ] ) || 'off' !== $saved[ 'integration_' . $slug ];
}

/**
 * Whether an integration runs: its plugin is active and its switch is on.
 *
 * @param string $slug Integration slug.
 * @return bool
 */
function nrds_integration_enabled( $slug ) {
	return nrds_integration_switched_on( $slug ) && nrds_integration_plugin_active( $slug );
}

// Load the integrations that run. Plugins load before the theme, so their
// presence is known here.
foreach ( nrds_integration_loaders() as $nrds_slug => $nrds_loader ) {
	if ( nrds_integration_enabled( $nrds_slug ) ) {
		require path_is_absolute( $nrds_loader[1] ) ? $nrds_loader[1] : __DIR__ . '/' . $nrds_loader[1];
	}
}
unset( $nrds_slug, $nrds_loader );

if ( is_admin() ) {
	require __DIR__ . '/admin.php';
}
