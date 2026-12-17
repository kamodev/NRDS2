<?php
/**
 * NRDS-branded login page (wp-login.php).
 *
 * The site logo links to the home page, and the page uses the palette, the
 * theme fonts and button style, an optional background image and messages
 * above and below the form. Set up in Appearance → Theme Settings → Login
 * Page; "WordPress default" leaves the page as WordPress makes it.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the branded login page is on.
 *
 * @return bool
 */
function nrds_login_branded() {
	return 'nrds' === nrds_setting( 'login_style' );
}

/**
 * The login logo: the Login logo, else a logo the theme already has that
 * suits the background.
 *
 * @return array|null { url, width, height } or null for the site name.
 */
function nrds_login_logo() {
	$candidates = array( (int) nrds_setting( 'login_logo' ) );
	if ( 'light' === nrds_setting( 'login_background' ) ) {
		$candidates[] = (int) get_theme_mod( 'custom_logo' );
		$candidates[] = (int) nrds_setting( 'footer_logo_dark' );
	} else {
		$candidates[] = (int) nrds_setting( 'footer_logo_light' );
	}

	foreach ( array_filter( $candidates ) as $id ) {
		$src = wp_get_attachment_image_src( $id, 'medium_large' );
		if ( $src ) {
			return array(
				'url'    => $src[0],
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
			);
		}
	}
	return null;
}

/**
 * Styles for the login page.
 */
function nrds_login_assets() {
	if ( ! nrds_login_branded() ) {
		return;
	}
	$deps = array( 'login' );
	if ( nrds_fonts_url() ) {
		wp_enqueue_style( 'nrds-fonts', nrds_fonts_url(), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts.
		$deps[] = 'nrds-fonts';
	}
	wp_enqueue_style( 'nrds-tokens', NRDS_URI . '/assets/css/tokens.css', $deps, NRDS_VERSION );
	wp_add_inline_style( 'nrds-tokens', nrds_settings_css() );
	wp_enqueue_style( 'nrds-login', NRDS_URI . '/assets/css/login.css', array( 'nrds-tokens' ), NRDS_VERSION );
	wp_add_inline_style( 'nrds-login', nrds_login_css() );
}
add_action( 'login_enqueue_scripts', 'nrds_login_assets' );

/**
 * CSS for the logo size and background image.
 *
 * @return string
 */
function nrds_login_css() {
	$vars  = array(
		'--nrds-login-logo-width' => absint( nrds_setting( 'login_logo_width' ) ) . 'px',
		'--nrds-login-overlay'    => round( absint( nrds_setting( 'login_overlay' ) ) / 100, 2 ),
	);
	$logo  = nrds_login_logo();
	$image = 'image' === nrds_setting( 'login_background' ) ? wp_get_attachment_image_url( (int) nrds_setting( 'login_background_image' ), 'full' ) : '';

	if ( $logo ) {
		$vars['--nrds-login-logo']       = 'url("' . esc_url_raw( $logo['url'] ) . '")';
		$vars['--nrds-login-logo-ratio'] = $logo['width'] && $logo['height'] ? $logo['width'] . ' / ' . $logo['height'] : '3 / 1';
	}
	if ( $image ) {
		$vars['--nrds-login-image'] = 'url("' . esc_url_raw( $image ) . '")';
	}

	$css = '';
	foreach ( $vars as $name => $value ) {
		$css .= $name . ':' . $value . ';';
	}
	return 'body.nrds-login{' . $css . '}';
}

/**
 * Body classes for the background, logo and button style.
 *
 * @param array $classes Body classes.
 * @return array
 */
function nrds_login_body_class( $classes ) {
	if ( ! nrds_login_branded() ) {
		return $classes;
	}
	$background = nrds_setting( 'login_background' );
	if ( 'image' === $background && ! wp_get_attachment_image_url( (int) nrds_setting( 'login_background_image' ), 'full' ) ) {
		$background = 'dark'; // No image chosen yet.
	}
	$classes[] = 'nrds-login';
	$classes[] = 'nrds-login--' . $background;
	$classes[] = 'nrds-buttons-' . nrds_setting( 'button_style' );
	if ( ! nrds_login_logo() ) {
		$classes[] = 'nrds-login--text-logo';
	}
	return $classes;
}
add_filter( 'login_body_class', 'nrds_login_body_class' );

/**
 * The logo links to the site, not WordPress.org.
 *
 * @param string $url Logo link.
 * @return string
 */
function nrds_login_logo_url( $url ) {
	return nrds_login_branded() ? home_url( '/' ) : $url;
}
add_filter( 'login_headerurl', 'nrds_login_logo_url' );

/**
 * The logo's text is the site name.
 *
 * @param string $text Logo text.
 * @return string
 */
function nrds_login_logo_text( $text ) {
	return nrds_login_branded() ? get_bloginfo( 'name', 'display' ) : $text;
}
add_filter( 'login_headertext', 'nrds_login_logo_text' );

/**
 * Page title: "Log In ‹ Site name", without "WordPress".
 *
 * @param string $login_title Full title.
 * @param string $title       Screen title, such as "Log In".
 * @return string
 */
function nrds_login_title( $login_title, $title ) {
	if ( ! nrds_login_branded() ) {
		return $login_title;
	}
	/* translators: 1: screen title, such as "Log In"; 2: site name. */
	return sprintf( __( '%1$s &lsaquo; %2$s', 'nrds-theme' ), $title, get_bloginfo( 'name', 'display' ) );
}
add_filter( 'login_title', 'nrds_login_title', 10, 2 );

/**
 * The message above the sign-in form.
 *
 * @param string $message Messages WordPress shows.
 * @return string
 */
function nrds_login_message( $message ) {
	$text   = trim( nrds_setting( 'login_message' ) );
	$action = isset( $GLOBALS['action'] ) ? $GLOBALS['action'] : 'login';
	if ( ! nrds_login_branded() || '' === $text || 'login' !== $action ) {
		return $message;
	}
	return '<div class="nrds-login-message">' . wpautop( esc_html( $text ) ) . '</div>' . $message;
}
add_filter( 'login_message', 'nrds_login_message' );

/**
 * The note under the form.
 */
function nrds_login_footer() {
	$text = trim( nrds_setting( 'login_footer_text' ) );
	if ( nrds_login_branded() && '' !== $text ) {
		echo '<div class="nrds-login-footer">' . wpautop( esc_html( $text ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped before wpautop().
	}
}
add_action( 'login_footer', 'nrds_login_footer' );
