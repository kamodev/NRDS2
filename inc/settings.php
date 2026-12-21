<?php
/**
 * Theme settings: layout (site width, sidebars, buttons), header, typography,
 * colors, blog lists, the post header banner and footer content.
 *
 * Everything is stored in one option, nrds_theme_settings_options, which is
 * edited under Appearance → Theme Settings. A setting that is missing or left
 * blank uses the theme default.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Editable palette colors: key => label, default, CSS custom property, help text.
 *
 * The defaults come from the NRDS logo: orange, black and white, plus a
 * charcoal for secondary elements.
 *
 * @return array
 */
function nrds_color_fields() {
	return array(
		'color_primary'   => array( __( 'Primary', 'nrds-theme' ), '#ff4c00', '--nrd-primary', __( 'Buttons, links, the top bar, active menu items and highlights.', 'nrds-theme' ) ),
		'color_dark'      => array( __( 'Dark', 'nrds-theme' ), '#000000', '--nrd-dark', __( 'Text, headings and the footer background.', 'nrds-theme' ) ),
		'color_secondary' => array( __( 'Secondary', 'nrds-theme' ), '#333333', '--nrd-secondary', __( 'Secondary buttons and the footer bottom bar.', 'nrds-theme' ) ),
		'color_light'     => array( __( 'Light', 'nrds-theme' ), '#ffffff', '--nrd-light', __( 'Page background, and text on dark and primary areas.', 'nrds-theme' ) ),
	);
}

/**
 * Color themes offered on the Colors tab. Each one sets all four palette
 * colors and keeps white as the light color.
 *
 * @return array slug => [label, colors]
 */
function nrds_color_presets() {
	$presets = array(
		'nrds'     => array( __( 'NRDS Blaze (logo colors)', 'nrds-theme' ), array() ),
		'navy'     => array(
			__( 'Navy & Orange', 'nrds-theme' ),
			array(
				'color_primary'   => '#e8641c',
				'color_dark'      => '#1d3547',
				'color_secondary' => '#5b6b78',
				'color_light'     => '#ffffff',
			),
		),
		'signal'   => array(
			__( 'Signal Red', 'nrds-theme' ),
			array(
				'color_primary'   => '#d62828',
				'color_dark'      => '#111111',
				'color_secondary' => '#4a4a4a',
				'color_light'     => '#ffffff',
			),
		),
		'olive'    => array(
			__( 'Field Olive', 'nrds-theme' ),
			array(
				'color_primary'   => '#e0621b',
				'color_dark'      => '#16181a',
				'color_secondary' => '#4b5320',
				'color_light'     => '#ffffff',
			),
		),
		'woodland' => array(
			__( 'Woodland', 'nrds-theme' ),
			array(
				'color_primary'   => '#a85a14',
				'color_dark'      => '#141a13',
				'color_secondary' => '#3b5a2e',
				'color_light'     => '#ffffff',
			),
		),
		'desert'   => array(
			__( 'Desert Tan', 'nrds-theme' ),
			array(
				'color_primary'   => '#b5541c',
				'color_dark'      => '#2b2219',
				'color_secondary' => '#6f6034',
				'color_light'     => '#ffffff',
			),
		),
	);

	// The first preset is the theme defaults.
	foreach ( nrds_color_fields() as $key => $field ) {
		$presets['nrds'][1][ $key ] = $field[1];
	}

	return apply_filters( 'nrds_color_presets', $presets );
}

/**
 * Where sidebars can be switched on or off: context => label.
 *
 * @return array
 */
function nrds_sidebar_contexts() {
	return apply_filters(
		'nrds_sidebar_contexts',
		array(
			'front'   => __( 'Front page', 'nrds-theme' ),
			'post'    => __( 'Posts', 'nrds-theme' ),
			'page'    => __( 'Pages', 'nrds-theme' ),
			'archive' => __( 'Blog, archives & search', 'nrds-theme' ),
		)
	);
}

/**
 * Default sidebar switches for each context: context => [left, right].
 * Contexts not listed show both sidebars.
 *
 * @return array
 */
function nrds_sidebar_defaults() {
	return apply_filters(
		'nrds_sidebar_defaults',
		array(
			// The front page starts without sidebars so full-width layouts aren't squeezed.
			'front' => array( 'hide', 'hide' ),
		)
	);
}

/**
 * Image focus choices for the post header (which part of the image stays in
 * view when the banner crops it).
 *
 * @return array [ choices, default ]
 */
function nrds_post_header_positions_field() {
	return array(
		array(
			'center' => __( 'Center', 'nrds-theme' ),
			'top'    => __( 'Top', 'nrds-theme' ),
			'bottom' => __( 'Bottom', 'nrds-theme' ),
		),
		'center',
	);
}

/**
 * Fonts offered on the Typography tab: slug => label, CSS font stack, Google
 * Fonts family (css2 API syntax), or '' for fonts that need no download.
 *
 * @return array
 */
function nrds_fonts() {
	return apply_filters(
		'nrds_fonts',
		array(
			'roboto'           => array( 'Roboto', '"Roboto", Arial, sans-serif', 'Roboto:ital,wght@0,400;0,500;0,700;1,400' ),
			'open-sans'        => array( 'Open Sans', '"Open Sans", Arial, sans-serif', 'Open+Sans:ital,wght@0,400;0,600;0,700;1,400' ),
			'lato'             => array( 'Lato', '"Lato", Arial, sans-serif', 'Lato:ital,wght@0,400;0,700;1,400' ),
			'inter'            => array( 'Inter', '"Inter", Arial, sans-serif', 'Inter:wght@400;500;600;700' ),
			'source-sans-3'    => array( 'Source Sans 3', '"Source Sans 3", Arial, sans-serif', 'Source+Sans+3:ital,wght@0,400;0,600;0,700;1,400' ),
			'montserrat'       => array( 'Montserrat', '"Montserrat", Arial, sans-serif', 'Montserrat:wght@400;500;600;700' ),
			'poppins'          => array( 'Poppins', '"Poppins", Arial, sans-serif', 'Poppins:wght@400;500;600;700' ),
			'merriweather'     => array( 'Merriweather (serif)', '"Merriweather", Georgia, serif', 'Merriweather:ital,wght@0,400;0,700;1,400' ),
			'oswald'           => array( 'Oswald (condensed)', '"Oswald", "Arial Narrow", sans-serif', 'Oswald:wght@400;500;600;700' ),
			'barlow-condensed' => array( 'Barlow Condensed', '"Barlow Condensed", "Arial Narrow", sans-serif', 'Barlow+Condensed:wght@400;500;600;700' ),
			'bebas-neue'       => array( 'Bebas Neue (headings only)', '"Bebas Neue", "Arial Narrow", sans-serif', 'Bebas+Neue' ),
			'system'           => array( __( 'System font (no download)', 'nrds-theme' ), 'system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif', '' ),
			'georgia'          => array( __( 'Georgia serif (no download)', 'nrds-theme' ), 'Georgia, "Times New Roman", serif', '' ),
		)
	);
}

/**
 * Google Fonts stylesheet URL for the body and heading fonts, or '' when no
 * web font is needed (system fonts chosen, or loading turned off).
 *
 * @return string
 */
function nrds_google_fonts_url() {
	if ( 'off' === nrds_setting( 'google_fonts' ) ) {
		return '';
	}
	$fonts    = nrds_fonts();
	$families = array();
	foreach ( array( 'font_body', 'font_heading' ) as $key ) {
		$slug = nrds_setting( $key );
		if ( isset( $fonts[ $slug ] ) && $fonts[ $slug ][2] ) {
			$families[ $fonts[ $slug ][2] ] = 'family=' . $fonts[ $slug ][2];
		}
	}
	return $families ? 'https://fonts.googleapis.com/css2?' . implode( '&', $families ) . '&display=swap' : '';
}

/**
 * CSS font stack for a font setting.
 *
 * @param string $key 'font_body' or 'font_heading'.
 * @return string
 */
function nrds_font_stack( $key ) {
	$fonts = nrds_fonts();
	$slug  = nrds_setting( $key );
	return isset( $fonts[ $slug ] ) ? $fonts[ $slug ][1] : $fonts['roboto'][1];
}

/**
 * Number settings: key => label, default, min, max, step, unit.
 *
 * @return array
 */
function nrds_number_fields() {
	/**
	 * Filter the number settings. Integrations add their own here.
	 *
	 * @param array $fields key => [ label, default, min, max, step, unit ].
	 */
	return apply_filters(
		'nrds_number_fields',
		array(
			'content_width'             => array( __( 'Content width', 'nrds-theme' ), 1440, 800, 1920, 10, 'px' ),
			'logo_width'                => array( __( 'Logo width', 'nrds-theme' ), 200, 80, 400, 5, 'px' ),
			'font_size_base'            => array( __( 'Base text size', 'nrds-theme' ), 16, 14, 22, 1, 'px' ),
			'blog_excerpt_length'       => array( __( 'Excerpt length', 'nrds-theme' ), 55, 10, 120, 1, __( 'words', 'nrds-theme' ) ),
			'post_header_height'        => array( __( 'Height on wide screens', 'nrds-theme' ), 420, 160, 900, 10, 'px' ),
			'post_header_height_mobile' => array( __( 'Height on phones', 'nrds-theme' ), 240, 120, 600, 10, 'px' ),
			'post_header_overlay'       => array( __( 'Image darkening', 'nrds-theme' ), 45, 0, 90, 5, '%' ),
			'post_header_size_width'    => array( __( 'Image size: width', 'nrds-theme' ), 1920, 640, 2560, 10, 'px' ),
			'post_header_size_height'   => array( __( 'Image size: height', 'nrds-theme' ), 640, 160, 1440, 10, 'px' ),
			'button_radius'             => array( __( 'Corner radius', 'nrds-theme' ), 6, 0, 40, 1, 'px' ),
			'login_logo_width'          => array( __( 'Logo width', 'nrds-theme' ), 220, 80, 400, 5, 'px' ),
			'login_overlay'             => array( __( 'Image darkening', 'nrds-theme' ), 60, 0, 90, 5, '%' ),
		)
	);
}

/**
 * Color settings outside the four-color palette, such as an integration's
 * own colors. They start blank, meaning "use the stylesheet's color".
 *
 * @return array key => [ label, color used while blank ]
 */
function nrds_extra_color_fields() {
	/**
	 * Filter the extra color settings.
	 *
	 * @param array $fields key => [ label, color used while blank ].
	 */
	return apply_filters( 'nrds_extra_color_fields', array() );
}

/**
 * Clamp a number to a number setting's range.
 *
 * @param string $key   Number setting key.
 * @param mixed  $value Raw value.
 * @return int
 */
function nrds_clamp_number( $key, $value ) {
	$field = nrds_number_fields()[ $key ];
	return (int) min( $field[3], max( $field[2], round( (float) $value ) ) );
}

/**
 * Select-style settings: key => choices, default.
 *
 * @return array
 */
function nrds_choice_fields() {
	$show_hide = array(
		'show' => __( 'Show', 'nrds-theme' ),
		'hide' => __( 'Hide', 'nrds-theme' ),
	);
	$banner    = array(
		'show'     => __( 'Show', 'nrds-theme' ),
		'featured' => __( 'Only when it has a featured image', 'nrds-theme' ),
		'hide'     => __( 'Hide', 'nrds-theme' ),
	);

	$fields = array(
		'site_width'   => array(
			array(
				'sized' => __( 'Sized (centered, with a maximum width)', 'nrds-theme' ),
				'full'  => __( 'Full screen (edge to edge)', 'nrds-theme' ),
			),
			'sized',
		),
		'footer_brand' => array( $show_hide, 'show' ),
		'footer_logo'  => array(
			array(
				'auto'  => __( 'Automatic (the version that suits the footer color)', 'nrds-theme' ),
				'light' => __( 'Light version', 'nrds-theme' ),
				'dark'  => __( 'Dark version', 'nrds-theme' ),
				'site'  => __( 'Site logo (same as the header)', 'nrds-theme' ),
				'title' => __( 'Site name as text', 'nrds-theme' ),
				'none'  => __( 'Off (no logo)', 'nrds-theme' ),
			),
			'auto',
		),
	);

	$on_off = array(
		'on'  => __( 'On', 'nrds-theme' ),
		'off' => __( 'Off', 'nrds-theme' ),
	);
	$fonts  = array();
	foreach ( nrds_fonts() as $slug => $font ) {
		$fonts[ $slug ] = $font[0];
	}

	$fields += array(
		// Header.
		'sticky_header'         => array( $on_off, 'on' ),
		'top_bar'               => array( $show_hide, 'show' ),

		// Typography.
		'font_body'             => array( $fonts, 'roboto' ),
		'font_heading'          => array( $fonts, 'oswald' ),
		'heading_case'          => array(
			array(
				'uppercase' => __( 'UPPERCASE', 'nrds-theme' ),
				'none'      => __( 'As typed', 'nrds-theme' ),
			),
			'uppercase',
		),
		'google_fonts'          => array(
			array(
				'load' => __( 'Load the fonts from Google Fonts', 'nrds-theme' ),
				'off'  => __( "Don't load web fonts (use fonts already on the visitor's device)", 'nrds-theme' ),
			),
			'load',
		),

		// Blog lists (blog, archives, search).
		'blog_layout'           => array(
			array(
				'grid' => __( 'Grid of cards', 'nrds-theme' ),
				'list' => __( 'List (image beside the text)', 'nrds-theme' ),
			),
			'grid',
		),
		'blog_columns'          => array(
			array(
				'auto' => __( 'Automatic (as many as fit)', 'nrds-theme' ),
				'2'    => '2',
				'3'    => '3',
				'4'    => '4',
			),
			'auto',
		),
		'blog_thumbnails'       => array( $show_hide, 'show' ),
		'meta_date'             => array( $show_hide, 'show' ),
		'meta_author'           => array( $show_hide, 'show' ),
		'meta_categories'       => array( $show_hide, 'show' ),
		'single_tags'           => array( $show_hide, 'show' ),
		'single_post_nav'       => array( $show_hide, 'show' ),

		// Post header (the banner behind the title on posts and pages).
		'post_header_image'     => array( $banner, 'show' ),
		'page_header_image'     => array( $banner, 'featured' ),
		'post_header_fallback'  => array(
			array(
				'banner' => __( "Show the banner in the palette's Dark color", 'nrds-theme' ),
				'title'  => __( 'Show the plain title instead', 'nrds-theme' ),
			),
			'banner',
		),
		'post_header_align'     => array(
			array(
				'left'   => __( 'Left', 'nrds-theme' ),
				'center' => __( 'Center', 'nrds-theme' ),
			),
			'left',
		),
		'post_header_valign'    => array(
			array(
				'center' => __( 'Middle', 'nrds-theme' ),
				'bottom' => __( 'Bottom', 'nrds-theme' ),
			),
			'center',
		),
		'post_header_position'  => nrds_post_header_positions_field(),
		'post_header_meta'      => array( $show_hide, 'show' ),
		'post_header_size_crop' => array(
			array(
				'crop'  => __( 'Crop to exactly this size', 'nrds-theme' ),
				'scale' => __( 'Scale down to fit, keeping the proportions', 'nrds-theme' ),
			),
			'crop',
		),

		// Buttons and extras.
		'button_style'          => array(
			array(
				'angled'  => __( 'Angled corners (knife edge)', 'nrds-theme' ),
				'rounded' => __( 'Rounded corners', 'nrds-theme' ),
				'square'  => __( 'Square corners', 'nrds-theme' ),
			),
			'angled',
		),
		'back_to_top'           => array( $show_hide, 'show' ),
		'login_style'           => array(
			array(
				'nrds'    => __( 'NRDS branded', 'nrds-theme' ),
				'default' => __( 'WordPress default', 'nrds-theme' ),
			),
			'nrds',
		),
		'login_background'      => array(
			array(
				'dark'  => __( 'Dark (the Dark color)', 'nrds-theme' ),
				'light' => __( 'Light (a light gray from the palette)', 'nrds-theme' ),
				'image' => __( 'Image', 'nrds-theme' ),
			),
			'dark',
		),
	);

	$defaults = nrds_sidebar_defaults();
	foreach ( nrds_sidebar_contexts() as $context => $label ) {
		$default                               = isset( $defaults[ $context ] ) ? $defaults[ $context ] : array( 'show', 'show' );
		$fields[ $context . '_left_sidebar' ]  = array( $show_hide, $default[0] );
		$fields[ $context . '_right_sidebar' ] = array( $show_hide, $default[1] );
	}

	/**
	 * Filter the select-style settings (integrations add their own).
	 *
	 * @param array $fields key => [ choices, default ].
	 */
	return apply_filters( 'nrds_choice_fields', $fields );
}

/**
 * Free-text settings: key => label, default, type (text, textarea, url or email).
 *
 * @return array
 */
function nrds_text_fields() {
	return array(
		'footer_about'       => array( __( 'About text', 'nrds-theme' ), '', 'textarea' ),
		'social_facebook'    => array( 'Facebook', '', 'url' ),
		'social_instagram'   => array( 'Instagram', '', 'url' ),
		'social_x'           => array( 'X (Twitter)', '', 'url' ),
		'social_youtube'     => array( 'YouTube', '', 'url' ),
		'social_linkedin'    => array( 'LinkedIn', '', 'url' ),
		'social_email'       => array( __( 'Email address', 'nrds-theme' ), '', 'email' ),
		'footer_disclaimer'  => array( __( 'Disclaimer', 'nrds-theme' ), '', 'textarea' ),
		'footer_copyright'   => array( __( 'Copyright line', 'nrds-theme' ), '', 'text' ),
		'header_button_text' => array( __( 'Button text', 'nrds-theme' ), '', 'text' ),
		'header_button_url'  => array( __( 'Button link', 'nrds-theme' ), '', 'url' ),
		'login_message'      => array( __( 'Message above the form', 'nrds-theme' ), '', 'textarea' ),
		'login_footer_text'  => array( __( 'Note below the form', 'nrds-theme' ), '', 'textarea' ),
		'blog_read_more'     => array( __( '"Read more" text', 'nrds-theme' ), '', 'text' ),
	);
}

/**
 * Image settings, stored as Media Library attachment IDs: key => label, help text.
 *
 * @return array
 */
function nrds_image_fields() {
	return array(
		'footer_logo_light'         => array( __( 'Light version', 'nrds-theme' ), __( 'For dark backgrounds, such as the default black footer: a white or light-colored logo.', 'nrds-theme' ) ),
		'footer_logo_dark'          => array( __( 'Dark version', 'nrds-theme' ), __( 'For light backgrounds, if the footer color is changed to a light one: a black or dark-colored logo.', 'nrds-theme' ) ),
		'post_header_default_image' => array( __( 'Default header image', 'nrds-theme' ), __( 'Used on posts and pages that have no featured image of their own.', 'nrds-theme' ) ),
		'login_logo'                => array( __( 'Login logo', 'nrds-theme' ), __( 'Leave empty to use the footer\'s light logo on a dark or image background, or the site logo on a light one. With no logo at all, the site name shows.', 'nrds-theme' ) ),
		'login_background_image'    => array( __( 'Background image', 'nrds-theme' ), __( 'Used when Background is Image. A wide photo of at least 1600px works best.', 'nrds-theme' ) ),
	);
}

/**
 * Content width limits for the sized layout, in pixels.
 *
 * @return array min, max, default
 */
function nrds_content_width_range() {
	$field = nrds_number_fields()['content_width'];
	return array( $field[2], $field[3], $field[1] );
}

/**
 * Theme defaults for every setting.
 *
 * @return array
 */
function nrds_setting_defaults() {
	static $cache = null;
	// Built once per request, after the theme and its integrations have
	// registered their filters (settings are only read from hooks).
	if ( null !== $cache && did_action( 'init' ) ) {
		return $cache;
	}
	$defaults = array();
	foreach ( nrds_color_fields() as $key => $field ) {
		$defaults[ $key ] = $field[1];
	}
	foreach ( nrds_extra_color_fields() as $key => $field ) {
		$defaults[ $key ] = '';
	}
	foreach ( nrds_choice_fields() as $key => $field ) {
		$defaults[ $key ] = $field[1];
	}
	foreach ( nrds_text_fields() as $key => $field ) {
		$defaults[ $key ] = $field[1];
	}
	foreach ( nrds_image_fields() as $key => $field ) {
		$defaults[ $key ] = 0;
	}
	foreach ( nrds_number_fields() as $key => $field ) {
		$defaults[ $key ] = $field[1];
	}

	$defaults = apply_filters( 'nrds_setting_defaults', $defaults );
	if ( did_action( 'init' ) ) {
		$cache = $defaults;
	}
	return $defaults;
}

/**
 * Map settings saved by theme version 2 to the current keys.
 *
 * Version 2 stored a "fullscreen" checkbox and a "disable post header images"
 * checkbox; they become the site width and post header image choices.
 *
 * @param array $values Saved values.
 * @return array
 */
function nrds_upgrade_settings( $values ) {
	$values = is_array( $values ) ? $values : array();

	if ( ! isset( $values['site_width'] ) && isset( $values['fullscreen'] ) ) {
		$values['site_width'] = $values['fullscreen'] ? 'full' : 'sized';
	}
	if ( ! isset( $values['post_header_image'] ) && isset( $values['disable_post_header_images'] ) ) {
		$values['post_header_image'] = $values['disable_post_header_images'] ? 'hide' : 'show';
	}
	unset( $values['fullscreen'], $values['disable_post_header_images'], $values['nrds_theme_setting_color'], $values['nrds_theme_setting_example'] );

	return $values;
}

/**
 * This site's saved settings.
 *
 * @return array
 */
function nrds_site_settings() {
	return nrds_upgrade_settings( get_option( 'nrds_theme_settings_options', array() ) );
}

/**
 * Resolved value of a setting: the saved value, or the theme default.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function nrds_setting( $key ) {
	$site = nrds_site_settings();
	if ( isset( $site[ $key ] ) && '' !== $site[ $key ] ) {
		return $site[ $key ];
	}
	$defaults = nrds_setting_defaults();
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Sanitize settings, keeping existing values for keys not in the input.
 *
 * @param array $input    Raw input.
 * @param array $existing Current saved values.
 * @return array
 */
function nrds_sanitize_settings( $input, $existing ) {
	$input    = nrds_upgrade_settings( $input ); // A whole-option write may carry version 2 keys.
	$existing = nrds_upgrade_settings( $existing );
	$out      = array();
	$pick     = function ( $key ) use ( $input, $existing ) {
		if ( array_key_exists( $key, $input ) ) {
			return $input[ $key ];
		}
		return isset( $existing[ $key ] ) ? $existing[ $key ] : '';
	};

	foreach ( array_merge( nrds_color_fields(), nrds_extra_color_fields() ) as $key => $field ) {
		// Accept a color typed without the "#".
		$value = trim( (string) $pick( $key ) );
		$value = sanitize_hex_color( '' !== $value && '#' !== $value[0] ? '#' . $value : $value );
		if ( $value ) {
			$out[ $key ] = strtolower( $value );
		}
	}

	foreach ( nrds_choice_fields() as $key => $field ) {
		$value = (string) $pick( $key );
		if ( array_key_exists( $value, $field[0] ) ) {
			$out[ $key ] = $value;
		}
	}

	foreach ( nrds_text_fields() as $key => $field ) {
		$value = (string) $pick( $key );
		switch ( $field[2] ) {
			case 'textarea':
				$value = sanitize_textarea_field( $value );
				break;
			case 'url':
				$value = esc_url_raw( trim( $value ) );
				break;
			case 'email':
				$value = sanitize_email( $value );
				break;
			default:
				$value = sanitize_text_field( $value );
		}
		if ( '' !== $value ) {
			$out[ $key ] = $value;
		}
	}

	foreach ( nrds_image_fields() as $key => $field ) {
		$value = absint( $pick( $key ) );
		if ( $value && wp_attachment_is_image( $value ) ) {
			$out[ $key ] = $value;
		}
	}

	foreach ( nrds_number_fields() as $key => $field ) {
		$value = $pick( $key );
		if ( is_numeric( $value ) ) {
			$out[ $key ] = nrds_clamp_number( $key, $value );
		}
	}

	// Keep saved values this request doesn't know about, such as the shop
	// sidebar switches while the WooCommerce integration is off, so turning
	// an integration off and on again doesn't lose its settings.
	// $existing is empty when the whole option is written at once, so the
	// input's own values are kept then.
	foreach ( $existing + $input as $key => $value ) {
		if ( is_string( $key ) && '_tab' !== $key && ! array_key_exists( $key, $out ) && ! nrds_setting_type_known( $key ) && is_scalar( $value ) ) {
			$out[ sanitize_key( $key ) ] = is_string( $value ) ? sanitize_text_field( $value ) : $value;
		}
	}

	return $out;
}

/**
 * Whether a key is one of the settings registered on this request.
 *
 * @param string $key Setting key.
 * @return bool
 */
function nrds_setting_type_known( $key ) {
	return isset( nrds_color_fields()[ $key ] ) || isset( nrds_extra_color_fields()[ $key ] ) || isset( nrds_choice_fields()[ $key ] ) || isset( nrds_text_fields()[ $key ] ) || isset( nrds_image_fields()[ $key ] ) || isset( nrds_number_fields()[ $key ] );
}

/**
 * Sanitize callback for the option.
 *
 * A Theme Settings tab posts only its own fields plus a "_tab" marker, so
 * that save is merged into the stored values. Any other write (WP-CLI, code)
 * is taken as the complete value.
 *
 * @param array $input Raw input.
 * @return array
 */
function nrds_sanitize_site_settings( $input ) {
	if ( is_array( $input ) && isset( $input['_tab'] ) ) {
		unset( $input['_tab'] );
		return nrds_sanitize_settings( $input, get_option( 'nrds_theme_settings_options', array() ) );
	}
	return nrds_sanitize_settings( $input, array() );
}

/**
 * Register the option.
 */
function nrds_register_settings() {
	register_setting(
		'nrds_theme_settings',
		'nrds_theme_settings_options',
		array(
			'type'              => 'object',
			'sanitize_callback' => 'nrds_sanitize_site_settings',
			'default'           => array(),
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 'nrds_register_settings' );

/**
 * Hex color to [r, g, b].
 *
 * @param string $hex Hex color.
 * @return int[]
 */
function nrds_hex_to_rgb( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	$n = hexdec( $hex );
	return array( ( $n >> 16 ) & 255, ( $n >> 8 ) & 255, $n & 255 );
}

/**
 * Mix two hex colors.
 *
 * @param string $from   Hex color.
 * @param string $to     Hex color.
 * @param float  $amount How far to move from $from toward $to (0-1).
 * @return string Hex color.
 */
function nrds_mix_colors( $from, $to, $amount ) {
	$a   = nrds_hex_to_rgb( $from );
	$b   = nrds_hex_to_rgb( $to );
	$out = '#';
	for ( $i = 0; $i < 3; $i++ ) {
		$out .= sprintf( '%02x', (int) round( $a[ $i ] + ( $b[ $i ] - $a[ $i ] ) * $amount ) );
	}
	return $out;
}

/**
 * Whether a color is dark, meaning white text or a light logo reads better on
 * it than black (WCAG relative luminance below 0.179, where the contrast with
 * black and with white is equal).
 *
 * @param string $hex Hex color.
 * @return bool
 */
function nrds_is_dark_color( $hex ) {
	$channels = array_map(
		function ( $v ) {
			$v /= 255;
			return $v <= 0.03928 ? $v / 12.92 : pow( ( $v + 0.055 ) / 1.055, 2.4 );
		},
		nrds_hex_to_rgb( $hex )
	);
	return ( 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2] ) < 0.179;
}

/**
 * The four palette colors plus the shades derived from them.
 *
 * @return array CSS custom property => hex color
 */
function nrds_palette() {
	$colors = array();
	foreach ( nrds_color_fields() as $key => $field ) {
		$value          = sanitize_hex_color( nrds_setting( $key ) );
		$colors[ $key ] = $value ? $value : $field[1];
	}

	$dark  = $colors['color_dark'];
	$light = $colors['color_light'];

	return array(
		'--nrd-primary'       => $colors['color_primary'],
		'--nrd-primary-hover' => nrds_mix_colors( $colors['color_primary'], '#000000', 0.15 ),
		'--nrd-on-primary'    => $light,
		'--nrd-dark'          => $dark,
		'--nrd-secondary'     => $colors['color_secondary'],
		'--nrd-light'         => $light,
		'--nrd-text-muted'    => nrds_mix_colors( $dark, $light, 0.35 ),
		'--nrd-border'        => nrds_mix_colors( $dark, $light, 0.85 ),
		'--nrd-surface-alt'   => nrds_mix_colors( $dark, $light, 0.95 ),
		'--nrd-on-dark-muted' => nrds_mix_colors( $light, $dark, 0.25 ),
	);
}

/**
 * CSS for the palette and the content width.
 *
 * @return string
 */
function nrds_settings_css() {
	$vars = nrds_palette();

	$vars['--content-max-width'] = absint( nrds_setting( 'content_width' ) ) . 'px';

	// Typography.
	$vars['--nrd-font-body']     = nrds_font_stack( 'font_body' );
	$vars['--nrd-font-head']     = nrds_font_stack( 'font_heading' );
	$vars['--nrds-font-size']    = absint( nrds_setting( 'font_size_base' ) ) . 'px';
	$vars['--nrds-heading-case'] = 'none' === nrds_setting( 'heading_case' ) ? 'none' : 'uppercase';

	// Header and buttons.
	$vars['--nrds-logo-width'] = absint( nrds_setting( 'logo_width' ) ) . 'px';
	$vars['--nrds-btn-radius'] = absint( nrds_setting( 'button_radius' ) ) . 'px';

	// Post header defaults (a post or page can override these on its edit screen).
	$vars['--nrds-ph-height']        = absint( nrds_setting( 'post_header_height' ) ) . 'px';
	$vars['--nrds-ph-height-mobile'] = absint( nrds_setting( 'post_header_height_mobile' ) ) . 'px';
	$vars['--nrds-ph-overlay']       = round( absint( nrds_setting( 'post_header_overlay' ) ) / 100, 2 );
	$vars['--nrds-ph-position']      = 'center ' . nrds_setting( 'post_header_position' );

	$css = ':root{';
	foreach ( $vars as $property => $value ) {
		$css .= $property . ':' . $value . ';';
	}
	return $css . '}';
}
