<?php
/**
 * WP Course Listings integration (https://github.com/kamodev/wp-course-listings).
 *
 * - Course pages get the title banner with the course's featured image, and
 *   the "Header Image" box on their edit screen.
 * - Course pages get their own row of sidebar switches on the Layout tab.
 * - [course_listings] cards match the blog's cards.
 * - Course details, prices, filters and tables take the theme colors and fonts.
 *
 * Only the plugin's public hooks, CSS classes and --wcl-* custom properties
 * are used. The stylesheet is assets/css/course-listings.css.
 *
 * Version 0.6.0 of the plugin has this integration built in, under the same
 * slug and setting keys. Its nrds_integration_loaders filter then replaces
 * this file with its own, so the two never run together, and the saved
 * settings carry over when the plugin is updated.
 *
 * Loaded by inc/integrations/integrations.php only when the plugin is active
 * and the integration is switched on.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Give courses the title banner.
 *
 * @param array $types post type => setting key.
 * @return array
 */
function nrds_courses_post_header_type( $types ) {
	$types['course'] = 'wcl_course_header';
	return $types;
}
add_filter( 'nrds_post_header_types', 'nrds_courses_post_header_type' );

/**
 * Sidebar settings for course pages.
 *
 * @param array $contexts context => label.
 * @return array
 */
function nrds_courses_sidebar_contexts( $contexts ) {
	$contexts['course'] = __( 'Course pages', 'nrds-theme' );
	return $contexts;
}
add_filter( 'nrds_sidebar_contexts', 'nrds_courses_sidebar_contexts' );

/**
 * Single courses use the course sidebar settings instead of the posts'.
 *
 * @param string|null $context Sidebar context.
 * @return string|null
 */
function nrds_courses_sidebar_context( $context ) {
	return 'post' === $context && is_singular( 'course' ) ? 'course' : $context;
}
add_filter( 'nrds_sidebar_context', 'nrds_courses_sidebar_context' );

/**
 * Load course-listings.css after the theme's other parts, before the breakpoints.
 *
 * @param string[] $parts Stylesheet parts.
 * @return string[]
 */
function nrds_courses_style_part( $parts ) {
	$at = array_search( 'screens', $parts, true );
	array_splice( $parts, false === $at ? count( $parts ) : $at, 0, array( 'course-listings' ) );
	return $parts;
}
add_filter( 'nrds_style_parts', 'nrds_courses_style_part' );

/**
 * Whether course listings use the theme's cards.
 *
 * @return bool
 */
function nrds_courses_theme_cards() {
	return 'plugin' !== nrds_setting( 'wcl_card_style' );
}

/**
 * Body classes that turn on the theme's course styles.
 *
 * @param array $classes Body classes.
 * @return array
 */
function nrds_courses_body_class( $classes ) {
	$classes[] = 'nrds-courses';
	if ( nrds_courses_theme_cards() ) {
		$classes[] = 'nrds-course-cards';
	}
	return $classes;
}
add_filter( 'body_class', 'nrds_courses_body_class' );

/**
 * Defaults for [course_listings] with the theme's cards: the theme's card
 * image size in place of the small "medium" one, and a "View course" link
 * like the blog's. Attributes set on the shortcode win.
 *
 * @param array $out   Attributes with the plugin's defaults filled in.
 * @param array $pairs The plugin's defaults.
 * @param array $atts  Attributes set on the shortcode.
 * @return array
 */
function nrds_courses_shortcode_atts( $out, $pairs, $atts ) {
	if ( ! nrds_courses_theme_cards() || ( isset( $out['layout'] ) && 'table' === $out['layout'] ) ) {
		return $out;
	}
	if ( empty( $atts['image_size'] ) && isset( $out['image_size'] ) && in_array( $out['image_size'], array( '', 'medium' ), true ) ) {
		$out['image_size'] = 'nrds-card';
	}
	if ( ! isset( $atts['show_read_more'] ) ) {
		$out['show_read_more'] = true;
	}
	return $out;
}
add_filter( 'shortcode_atts_course_listings', 'nrds_courses_shortcode_atts', 10, 3 );

/**
 * Leave out the plugin's own image above the course content when the banner
 * already shows it.
 *
 * @param mixed $value The plugin's "featured image on course pages" setting.
 * @return mixed
 */
function nrds_courses_single_image( $value ) {
	if ( ! $value || is_admin() || ! did_action( 'wp' ) || ! is_singular( 'course' ) ) {
		return $value;
	}
	$course_id = get_queried_object_id();
	if ( nrds_is_bare_content() && ! nrds_bare_post_header( $course_id ) ) {
		return $value;
	}
	return has_post_thumbnail( $course_id ) && nrds_post_header( $course_id ) ? false : $value;
}
add_filter( 'option_wcl_single_image', 'nrds_courses_single_image' );

/**
 * Links on the integration's card to the rest of the course settings.
 */
function nrds_courses_integration_panel() {
	echo '<p>';
	if ( current_user_can( 'manage_options' ) ) {
		printf(
			'<a class="button" href="%1$s">%2$s</a> ',
			esc_url( admin_url( 'options-general.php?page=wcl-settings' ) ),
			esc_html__( 'Course Listings settings', 'nrds-theme' )
		);
	}
	printf(
		'<a href="%1$s">%2$s</a></p>',
		esc_url( admin_url( 'edit.php?post_type=course' ) ),
		esc_html__( 'Manage courses', 'nrds-theme' )
	);
}
add_action( 'nrds_integration_panel_wp_course_listings', 'nrds_courses_integration_panel' );
