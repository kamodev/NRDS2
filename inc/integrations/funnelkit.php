<?php
/**
 * FunnelKit (Funnel Builder) integration.
 *
 * FunnelKit builds each funnel step as its own post type and renders it with
 * its own templates ("Canvas" or "Boxed"), with a page builder such as
 * Elementor, or with the theme's template ("Default"). On steps that use the
 * theme's template, the theme stays out of the way:
 *   - only the step's own content: no title banner, sidebars, post links or
 *     comments,
 *   - a minimal logo-only header and footer (or the full site header, Theme
 *     Settings → Integrations),
 *   - FunnelKit's checkout designs keep their own form styles.
 *
 * Loaded by inc/integrations/integrations.php only when FunnelKit is active
 * and the integration is switched on.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * FunnelKit post types used for funnel steps.
 *
 * @return string[]
 */
function nrds_funnel_post_types() {
	return apply_filters(
		'nrds_funnel_post_types',
		array(
			'wffn_landing',   // Sales / landing page.
			'wffn_optin',     // Opt-in page.
			'wffn_oty',       // Opt-in confirmation.
			'wfacp_checkout', // Checkout.
			'wfocu_offer',    // One-click upsell / downsell (Pro).
			'wffn_ty',        // Thank-you page.
		)
	);
}

/**
 * Whether the current view is a FunnelKit funnel step.
 *
 * @return bool
 */
function nrds_is_funnel_step() {
	return is_singular( nrds_funnel_post_types() );
}

/**
 * Funnel steps render only their own content.
 *
 * @param bool $bare Whether to render bare content.
 * @return bool
 */
function nrds_funnel_bare_content( $bare ) {
	return nrds_is_funnel_step() ? true : $bare;
}
add_filter( 'nrds_bare_content', 'nrds_funnel_bare_content' );

/**
 * Minimal header and footer on funnel steps (Theme Settings → Integrations).
 *
 * @param bool $minimal Whether to use the minimal header.
 * @return bool
 */
function nrds_funnel_minimal_header( $minimal ) {
	if ( nrds_is_funnel_step() && 'minimal' === nrds_setting( 'funnel_header' ) ) {
		return true;
	}
	return $minimal;
}
add_filter( 'nrds_minimal_header', 'nrds_funnel_minimal_header' );

/**
 * No header image banner on funnel steps.
 *
 * @param array|null $header Banner data, or null.
 * @return array|null
 */
function nrds_funnel_post_header( $header ) {
	return nrds_is_funnel_step() ? null : $header;
}
add_filter( 'nrds_post_header', 'nrds_funnel_post_header' );

/**
 * Body class on funnel steps, so theme form styles can step aside for
 * FunnelKit's checkout designs.
 *
 * @param array $classes Body classes.
 * @return array
 */
function nrds_funnel_body_class( $classes ) {
	if ( nrds_is_funnel_step() ) {
		$classes[] = 'nrds-funnel-step';
	}
	return $classes;
}
add_filter( 'body_class', 'nrds_funnel_body_class' );
