<?php
/**
 * Front page builder: a hero banner and a list of sections, set up in
 * Appearance → Customize → Front Page (see inc/customize-front-page.php).
 *
 * Everything is stored in one option, nrds_front_page:
 *
 *     mode     'content' (the front page shows its editor content, as before)
 *              or 'sections' (the hero and sections below).
 *     hero     Hero settings, see nrds_fp_hero_fields().
 *     sections List of sections in display order. Each has a type (see
 *              nrds_fp_section_types()), its fields and, for types with
 *              repeating items such as cards, an items list.
 *
 * The fields of the hero and of every section type are defined once here;
 * the Customizer controls, sanitizing and defaults are all built from them.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* --------------------------------------------------------------------------
 * Field definitions
 * ----------------------------------------------------------------------- */

/**
 * Choices shared by several fields.
 *
 * @param string $set Choice set name.
 * @return array value => label
 */
function nrds_fp_choices( $set ) {
	switch ( $set ) {
		case 'show_hide':
			return array(
				'show' => __( 'Show', 'nrds-theme' ),
				'hide' => __( 'Hide', 'nrds-theme' ),
			);
		case 'on_off':
			return array(
				'on'  => __( 'On', 'nrds-theme' ),
				'off' => __( 'Off', 'nrds-theme' ),
			);
		case 'button_style':
			return array(
				'primary'   => __( 'Primary color', 'nrds-theme' ),
				'secondary' => __( 'Secondary color', 'nrds-theme' ),
				'light'     => __( 'Light (white)', 'nrds-theme' ),
				'dark'      => __( 'Dark', 'nrds-theme' ),
				'outline'   => __( 'Outline', 'nrds-theme' ),
			);
		case 'columns':
			return array(
				'2' => '2',
				'3' => '3',
				'4' => '4',
			);
		case 'side':
			return array(
				'left'  => __( 'Left', 'nrds-theme' ),
				'right' => __( 'Right', 'nrds-theme' ),
			);
	}
	return array();
}

/**
 * A pair of fields for one button: text, link and style.
 *
 * @param string $prefix  Key prefix, such as 'button1'.
 * @param string $label   Label prefix, such as 'Button 1'.
 * @param string $style   Default style.
 * @param string $group   Field group.
 * @param array  $show_if Optional condition for all three fields.
 * @return array
 */
function nrds_fp_button_fields( $prefix, $label, $style, $group, $show_if = null ) {
	$fields = array(
		$prefix . '_text'  => array(
			'type'        => 'text',
			/* translators: %s: button label, such as "Button 1". */
			'label'       => sprintf( __( '%s text', 'nrds-theme' ), $label ),
			'group'       => $group,
			'placeholder' => __( 'Book a Class', 'nrds-theme' ),
		),
		$prefix . '_url'   => array(
			'type'        => 'url',
			/* translators: %s: button label, such as "Button 1". */
			'label'       => sprintf( __( '%s link', 'nrds-theme' ), $label ),
			'group'       => $group,
			'placeholder' => 'https://',
		),
		$prefix . '_style' => array(
			'type'    => 'select',
			/* translators: %s: button label, such as "Button 1". */
			'label'   => sprintf( __( '%s style', 'nrds-theme' ), $label ),
			'group'   => $group,
			'choices' => nrds_fp_choices( 'button_style' ),
			'default' => $style,
		),
	);
	if ( $show_if ) {
		foreach ( $fields as $key => $field ) {
			$fields[ $key ]['show_if'] = $show_if;
		}
	}
	return $fields;
}

/**
 * Groups the hero fields are shown in (one Customizer section each).
 *
 * @return array group => label
 */
function nrds_fp_hero_groups() {
	return array(
		'content'    => __( 'Text', 'nrds-theme' ),
		'buttons'    => __( 'Buttons', 'nrds-theme' ),
		'background' => __( 'Background', 'nrds-theme' ),
		'layout'     => __( 'Layout and size', 'nrds-theme' ),
		'extras'     => __( 'Extras', 'nrds-theme' ),
	);
}

/**
 * Hero fields.
 *
 * Each field: type (text, textarea, html, url, select, number, image, video
 * or color), label, group, default, and as needed choices, min/max/step/unit,
 * placeholder, description, wide (spans the whole row) and show_if
 * ( [ field, [ values ] ]: shown only while that field has one of the values).
 *
 * @return array
 */
function nrds_fp_hero_fields() {
	$image_bg = array( 'background', array( 'image', 'video' ) );

	$fields = array(
		// Text.
		'enabled'        => array(
			'type'        => 'select',
			'label'       => __( 'Hero', 'nrds-theme' ),
			'group'       => 'content',
			'choices'     => nrds_fp_choices( 'show_hide' ),
			'default'     => 'show',
			'description' => __( 'The large banner at the top of the front page.', 'nrds-theme' ),
		),
		'heading_size'   => array(
			'type'    => 'select',
			'label'   => __( 'Heading size', 'nrds-theme' ),
			'group'   => 'content',
			'choices' => array(
				's'  => __( 'Small', 'nrds-theme' ),
				'm'  => __( 'Medium', 'nrds-theme' ),
				'l'  => __( 'Large', 'nrds-theme' ),
				'xl' => __( 'Extra large', 'nrds-theme' ),
			),
			'default' => 'l',
		),
		'eyebrow'        => array(
			'type'        => 'text',
			'label'       => __( 'Small text above the heading', 'nrds-theme' ),
			'group'       => 'content',
			'placeholder' => __( 'Colorado firearms & safety training', 'nrds-theme' ),
		),
		'heading'        => array(
			'type'        => 'text',
			'label'       => __( 'Heading', 'nrds-theme' ),
			'group'       => 'content',
			'placeholder' => __( 'Ready for anything.', 'nrds-theme' ),
			'description' => __( 'Leave blank to use the site title.', 'nrds-theme' ),
		),
		'heading_accent' => array(
			'type'        => 'text',
			'label'       => __( 'Highlighted line', 'nrds-theme' ),
			'group'       => 'content',
			'placeholder' => __( 'Trained for real life.', 'nrds-theme' ),
			'description' => __( 'Optional second line of the heading, in the Primary color.', 'nrds-theme' ),
		),
		'text'           => array(
			'type'        => 'textarea',
			'label'       => __( 'Text', 'nrds-theme' ),
			'group'       => 'content',
			'wide'        => true,
			'description' => __( 'Leave blank to use the tagline from Settings → General.', 'nrds-theme' ),
		),
	);

	// Buttons.
	$fields += nrds_fp_button_fields( 'button1', __( 'Button 1', 'nrds-theme' ), 'primary', 'buttons' );
	$fields += nrds_fp_button_fields( 'button2', __( 'Button 2', 'nrds-theme' ), 'light', 'buttons' );
	$fields += array(
		'button_size' => array(
			'type'        => 'select',
			'label'       => __( 'Button size', 'nrds-theme' ),
			'group'       => 'buttons',
			'choices'     => array(
				'normal' => __( 'Normal', 'nrds-theme' ),
				'large'  => __( 'Large', 'nrds-theme' ),
			),
			'default'     => 'large',
			'description' => __( 'A button shows when both its text and link are filled in.', 'nrds-theme' ),
		),

		// Background.
		'background'         => array(
			'type'    => 'select',
			'label'   => __( 'Background', 'nrds-theme' ),
			'group'   => 'background',
			'choices' => array(
				'image'    => __( 'Image', 'nrds-theme' ),
				'video'    => __( 'Video', 'nrds-theme' ),
				'color'    => __( 'Solid color', 'nrds-theme' ),
				'gradient' => __( 'Gradient', 'nrds-theme' ),
			),
			'default' => 'image',
		),
		'image'              => array(
			'type'        => 'image',
			'label'       => __( 'Image', 'nrds-theme' ),
			'group'       => 'background',
			'show_if'     => $image_bg,
			'description' => __( 'A wide photo of at least 1920px. For a video background it shows while the video loads and for visitors who turn off motion.', 'nrds-theme' ),
		),
		'image_mobile'       => array(
			'type'        => 'image',
			'label'       => __( 'Image on phones', 'nrds-theme' ),
			'group'       => 'background',
			'show_if'     => array( 'background', array( 'image' ) ),
			'description' => __( 'Optional. A taller crop for screens up to 700px wide.', 'nrds-theme' ),
		),
		'video'              => array(
			'type'        => 'video',
			'label'       => __( 'Video', 'nrds-theme' ),
			'group'       => 'background',
			'show_if'     => array( 'background', array( 'video' ) ),
			'description' => __( 'An MP4 or WebM from the Media Library. It plays muted and on a loop; keep it short and under about 10 MB.', 'nrds-theme' ),
		),
		'image_position'     => array(
			'type'        => 'select',
			'label'       => __( 'Image focus', 'nrds-theme' ),
			'group'       => 'background',
			'show_if'     => $image_bg,
			'choices'     => array(
				'center' => __( 'Center', 'nrds-theme' ),
				'top'    => __( 'Top', 'nrds-theme' ),
				'bottom' => __( 'Bottom', 'nrds-theme' ),
				'left'   => __( 'Left', 'nrds-theme' ),
				'right'  => __( 'Right', 'nrds-theme' ),
			),
			'default'     => 'center',
			'description' => __( 'Which part stays in view when the hero crops it.', 'nrds-theme' ),
		),
		'image_effect'       => array(
			'type'        => 'select',
			'label'       => __( 'Image effect', 'nrds-theme' ),
			'group'       => 'background',
			'show_if'     => array( 'background', array( 'image' ) ),
			'choices'     => array(
				'none'  => __( 'None', 'nrds-theme' ),
				'fixed' => __( 'Fixed (the page scrolls over the image)', 'nrds-theme' ),
				'zoom'  => __( 'Slow zoom', 'nrds-theme' ),
			),
			'default'     => 'none',
			'description' => __( 'Effects are turned off for visitors who ask their device for less motion, and Fixed is off on phones and tablets.', 'nrds-theme' ),
		),
		'bg_color'           => array(
			'type'        => 'color',
			'label'       => __( 'Color', 'nrds-theme' ),
			'group'       => 'background',
			'show_if'     => array( 'background', array( 'color', 'gradient' ) ),
			'description' => __( 'Blank uses the palette\'s Dark color.', 'nrds-theme' ),
		),
		'bg_color2'          => array(
			'type'        => 'color',
			'label'       => __( 'Second color', 'nrds-theme' ),
			'group'       => 'background',
			'show_if'     => array( 'background', array( 'gradient' ) ),
			'description' => __( 'Blank uses the palette\'s Primary color.', 'nrds-theme' ),
		),
		'gradient_direction' => array(
			'type'    => 'select',
			'label'   => __( 'Gradient direction', 'nrds-theme' ),
			'group'   => 'background',
			'show_if' => array( 'background', array( 'gradient' ) ),
			'choices' => array(
				'diagonal' => __( 'Diagonal', 'nrds-theme' ),
				'down'     => __( 'Top to bottom', 'nrds-theme' ),
				'across'   => __( 'Left to right', 'nrds-theme' ),
				'radial'   => __( 'From the center', 'nrds-theme' ),
			),
			'default' => 'diagonal',
		),
		'overlay_color'      => array(
			'type'        => 'color',
			'label'       => __( 'Darkening color', 'nrds-theme' ),
			'group'       => 'background',
			'show_if'     => $image_bg,
			'description' => __( 'A layer over the image or video so the text stays readable. Blank uses the palette\'s Dark color.', 'nrds-theme' ),
		),
		'overlay_opacity'    => array(
			'type'    => 'number',
			'label'   => __( 'Darkening strength', 'nrds-theme' ),
			'group'   => 'background',
			'show_if' => $image_bg,
			'min'     => 0,
			'max'     => 95,
			'step'    => 5,
			'unit'    => '%',
			'default' => 50,
		),
		'overlay_style'      => array(
			'type'    => 'select',
			'label'   => __( 'Darkening style', 'nrds-theme' ),
			'group'   => 'background',
			'show_if' => $image_bg,
			'choices' => array(
				'flat'   => __( 'Even', 'nrds-theme' ),
				'bottom' => __( 'Stronger at the bottom', 'nrds-theme' ),
				'top'    => __( 'Stronger at the top', 'nrds-theme' ),
				'side'   => __( 'Stronger behind the text side', 'nrds-theme' ),
			),
			'default' => 'flat',
		),

		// Layout and size.
		'layout'               => array(
			'type'    => 'select',
			'label'   => __( 'Layout', 'nrds-theme' ),
			'group'   => 'layout',
			'choices' => array(
				'overlay' => __( 'Text over the background', 'nrds-theme' ),
				'split'   => __( 'Text beside a picture', 'nrds-theme' ),
			),
			'default' => 'overlay',
		),
		'side_image'           => array(
			'type'        => 'image',
			'label'       => __( 'Picture beside the text', 'nrds-theme' ),
			'group'       => 'layout',
			'show_if'     => array( 'layout', array( 'split' ) ),
			'description' => __( 'For example a photo of a class or a product. On phones it shows under the text.', 'nrds-theme' ),
		),
		'side_image_side'      => array(
			'type'    => 'select',
			'label'   => __( 'Picture side', 'nrds-theme' ),
			'group'   => 'layout',
			'show_if' => array( 'layout', array( 'split' ) ),
			'choices' => nrds_fp_choices( 'side' ),
			'default' => 'right',
		),
		'height'               => array(
			'type'    => 'select',
			'label'   => __( 'Height on wide screens', 'nrds-theme' ),
			'group'   => 'layout',
			'choices' => array(
				'full'    => __( 'Full screen', 'nrds-theme' ),
				'large'   => __( 'Large (80% of the screen)', 'nrds-theme' ),
				'medium'  => __( 'Medium (60% of the screen)', 'nrds-theme' ),
				'small'   => __( 'Small (40% of the screen)', 'nrds-theme' ),
				'content' => __( 'Just fit the text', 'nrds-theme' ),
				'custom'  => __( 'Custom height', 'nrds-theme' ),
			),
			'default' => 'large',
		),
		'height_custom'        => array(
			'type'    => 'number',
			'label'   => __( 'Custom height', 'nrds-theme' ),
			'group'   => 'layout',
			'show_if' => array( 'height', array( 'custom' ) ),
			'min'     => 200,
			'max'     => 1400,
			'step'    => 10,
			'unit'    => 'px',
			'default' => 640,
		),
		'height_mobile'        => array(
			'type'        => 'select',
			'label'       => __( 'Height on phones', 'nrds-theme' ),
			'group'       => 'layout',
			'choices'     => array(
				'same'    => __( 'Same as wide screens', 'nrds-theme' ),
				'content' => __( 'Just fit the text', 'nrds-theme' ),
				'custom'  => __( 'Custom height', 'nrds-theme' ),
			),
			'default'     => 'same',
			'description' => __( 'Screens up to 700px wide. The hero always grows to fit its text.', 'nrds-theme' ),
		),
		'height_mobile_custom' => array(
			'type'    => 'number',
			'label'   => __( 'Custom height on phones', 'nrds-theme' ),
			'group'   => 'layout',
			'show_if' => array( 'height_mobile', array( 'custom' ) ),
			'min'     => 160,
			'max'     => 1000,
			'step'    => 10,
			'unit'    => 'px',
			'default' => 480,
		),
		'align'                => array(
			'type'    => 'select',
			'label'   => __( 'Text alignment', 'nrds-theme' ),
			'group'   => 'layout',
			'choices' => array(
				'left'   => __( 'Left', 'nrds-theme' ),
				'center' => __( 'Center', 'nrds-theme' ),
				'right'  => __( 'Right', 'nrds-theme' ),
			),
			'default' => 'center',
		),
		'valign'               => array(
			'type'    => 'select',
			'label'   => __( 'Text position', 'nrds-theme' ),
			'group'   => 'layout',
			'choices' => array(
				'top'    => __( 'Top', 'nrds-theme' ),
				'middle' => __( 'Middle', 'nrds-theme' ),
				'bottom' => __( 'Bottom', 'nrds-theme' ),
			),
			'default' => 'middle',
		),
		'content_width'        => array(
			'type'    => 'select',
			'label'   => __( 'Text width', 'nrds-theme' ),
			'group'   => 'layout',
			'choices' => array(
				'narrow' => __( 'Narrow', 'nrds-theme' ),
				'medium' => __( 'Medium', 'nrds-theme' ),
				'wide'   => __( 'Wide', 'nrds-theme' ),
			),
			'default' => 'medium',
		),
		'text_color'           => array(
			'type'        => 'select',
			'label'       => __( 'Text color', 'nrds-theme' ),
			'group'       => 'layout',
			'choices'     => array(
				'light' => __( 'Light (for dark backgrounds)', 'nrds-theme' ),
				'dark'  => __( 'Dark (for light backgrounds)', 'nrds-theme' ),
			),
			'default'     => 'light',
			'description' => __( 'Use Dark with a light background color or a light, faded image.', 'nrds-theme' ),
		),
		'bottom_edge'          => array(
			'type'        => 'select',
			'label'       => __( 'Bottom edge', 'nrds-theme' ),
			'group'       => 'layout',
			'choices'     => array(
				'straight' => __( 'Straight', 'nrds-theme' ),
				'curve'    => __( 'Curve', 'nrds-theme' ),
				'angle'    => __( 'Angle', 'nrds-theme' ),
				'wave'     => __( 'Wave', 'nrds-theme' ),
			),
			'default'     => 'straight',
			'description' => __( 'The shape takes the background of the first section under the hero.', 'nrds-theme' ),
		),

		// Extras.
		'below_buttons'        => array(
			'type'        => 'html',
			'label'       => __( 'Under the buttons', 'nrds-theme' ),
			'group'       => 'extras',
			'wide'        => true,
			'description' => __( 'Optional HTML or a shortcode shown under the buttons, for example a booking or sign-up form.', 'nrds-theme' ),
		),
		'scroll_hint'          => array(
			'type'        => 'select',
			'label'       => __( 'Scroll-down arrow', 'nrds-theme' ),
			'group'       => 'extras',
			'choices'     => nrds_fp_choices( 'show_hide' ),
			'default'     => 'hide',
			'description' => __( 'An arrow at the bottom of the hero that jumps to the first section.', 'nrds-theme' ),
		),
		'animate'              => array(
			'type'        => 'select',
			'label'       => __( 'Fade-in', 'nrds-theme' ),
			'group'       => 'extras',
			'choices'     => nrds_fp_choices( 'on_off' ),
			'default'     => 'on',
			'description' => __( 'The text fades and slides in when the page opens.', 'nrds-theme' ),
		),
	);

	/**
	 * Filter the hero fields.
	 *
	 * @param array $fields key => field.
	 */
	return apply_filters( 'nrds_fp_hero_fields', $fields );
}

/**
 * Groups the fields of a section are shown in, in the sections editor.
 *
 * @return array group => label
 */
function nrds_fp_section_groups() {
	return array(
		'heading' => __( 'Heading', 'nrds-theme' ),
		'content' => __( 'Content', 'nrds-theme' ),
		'style'   => __( 'Look', 'nrds-theme' ),
	);
}

/**
 * Fields every section has: visibility, heading and look.
 *
 * @return array
 */
function nrds_fp_section_common_fields() {
	return array(
		'visible'       => array(
			'type'    => 'select',
			'label'   => __( 'Section', 'nrds-theme' ),
			'group'   => 'heading',
			'choices' => nrds_fp_choices( 'show_hide' ),
			'default' => 'show',
		),
		'heading_align' => array(
			'type'    => 'select',
			'label'   => __( 'Heading alignment', 'nrds-theme' ),
			'group'   => 'heading',
			'choices' => array(
				'center' => __( 'Center', 'nrds-theme' ),
				'left'   => __( 'Left', 'nrds-theme' ),
			),
			'default' => 'center',
		),
		'eyebrow'       => array(
			'type'  => 'text',
			'label' => __( 'Small text above the heading', 'nrds-theme' ),
			'group' => 'heading',
		),
		'heading'       => array(
			'type'        => 'text',
			'label'       => __( 'Heading', 'nrds-theme' ),
			'group'       => 'heading',
			'description' => __( 'Put words between *asterisks* to show them in the Primary color.', 'nrds-theme' ),
		),
		'intro'         => array(
			'type'  => 'textarea',
			'label' => __( 'Intro text', 'nrds-theme' ),
			'group' => 'heading',
			'wide'  => true,
		),
		'background'    => array(
			'type'    => 'select',
			'label'   => __( 'Background', 'nrds-theme' ),
			'group'   => 'style',
			'choices' => array(
				'light'   => __( 'Light (page background)', 'nrds-theme' ),
				'alt'     => __( 'Light gray', 'nrds-theme' ),
				'dark'    => __( 'Dark', 'nrds-theme' ),
				'primary' => __( 'Primary color', 'nrds-theme' ),
				'image'   => __( 'Image', 'nrds-theme' ),
			),
			'default' => 'light',
		),
		'bg_image'      => array(
			'type'    => 'image',
			'label'   => __( 'Background image', 'nrds-theme' ),
			'group'   => 'style',
			'show_if' => array( 'background', array( 'image' ) ),
		),
		'bg_overlay'    => array(
			'type'        => 'number',
			'label'       => __( 'Image darkening', 'nrds-theme' ),
			'group'       => 'style',
			'show_if'     => array( 'background', array( 'image' ) ),
			'min'         => 0,
			'max'         => 95,
			'step'        => 5,
			'unit'        => '%',
			'default'     => 65,
			'description' => __( 'Text on an image background is light.', 'nrds-theme' ),
		),
		'padding'       => array(
			'type'    => 'select',
			'label'   => __( 'Space above and below', 'nrds-theme' ),
			'group'   => 'style',
			'choices' => array(
				'none'   => __( 'None', 'nrds-theme' ),
				'small'  => __( 'Small', 'nrds-theme' ),
				'medium' => __( 'Medium', 'nrds-theme' ),
				'large'  => __( 'Large', 'nrds-theme' ),
			),
			'default' => 'medium',
		),
		'hide_on'       => array(
			'type'    => 'select',
			'label'   => __( 'Show on', 'nrds-theme' ),
			'group'   => 'style',
			'choices' => array(
				'none'    => __( 'All screens', 'nrds-theme' ),
				'mobile'  => __( 'Tablets and computers only (hide on phones)', 'nrds-theme' ),
				'desktop' => __( 'Phones only', 'nrds-theme' ),
			),
			'default' => 'none',
		),
		'anchor'        => array(
			'type'        => 'text',
			'label'       => __( 'Link name', 'nrds-theme' ),
			'group'       => 'style',
			'placeholder' => 'faq',
			'description' => __( 'Optional. Lets a menu item or button jump here with a link ending in #name, for example /#faq.', 'nrds-theme' ),
		),
	);
}

/**
 * Category choices for the latest posts section.
 *
 * @return array term ID => name ('' for all)
 */
function nrds_fp_category_choices() {
	$choices = array( '' => __( 'All categories', 'nrds-theme' ) );
	$terms   = get_terms(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => false,
		)
	);
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$choices[ (string) $term->term_id ] = $term->name;
		}
	}
	return $choices;
}

/**
 * Section types.
 *
 * Each type: label, description, fields (its own, shown in the Content group
 * unless they say otherwise) and, for repeating content, items: label (one
 * item), max and fields.
 *
 * @return array type => definition
 */
function nrds_fp_section_types() {
	$text = array(
		'type'  => 'textarea',
		'label' => __( 'Text', 'nrds-theme' ),
	);

	$types = array(
		'content'      => array(
			'label'       => __( 'Page content', 'nrds-theme' ),
			'description' => __( 'The text and blocks of the page set as the front page, edited in the block editor.', 'nrds-theme' ),
			'fields'      => array(
				'width' => array(
					'type'    => 'select',
					'label'   => __( 'Width', 'nrds-theme' ),
					'choices' => array(
						'narrow' => __( 'Narrow (easy to read)', 'nrds-theme' ),
						'wide'   => __( 'Full content width', 'nrds-theme' ),
					),
					'default' => 'narrow',
				),
			),
		),
		'cards'        => array(
			'label'       => __( 'Cards', 'nrds-theme' ),
			'description' => __( 'A row of picture cards with a title, text and button, for example course categories.', 'nrds-theme' ),
			'fields'      => array(
				'columns'    => array(
					'type'    => 'select',
					'label'   => __( 'Columns', 'nrds-theme' ),
					'choices' => nrds_fp_choices( 'columns' ) + array( 'scroll' => __( 'One row that scrolls sideways', 'nrds-theme' ) ),
					'default' => '3',
				),
				'card_style' => array(
					'type'    => 'select',
					'label'   => __( 'Card style', 'nrds-theme' ),
					'choices' => array(
						'overlay' => __( 'Text over the picture', 'nrds-theme' ),
						'stacked' => __( 'Picture above the text', 'nrds-theme' ),
					),
					'default' => 'overlay',
				),
			),
			'items'       => array(
				'label'  => __( 'Card', 'nrds-theme' ),
				'max'    => 12,
				'fields' => array(
					'image'       => array(
						'type'  => 'image',
						'label' => __( 'Picture', 'nrds-theme' ),
					),
					'title'       => array(
						'type'  => 'text',
						'label' => __( 'Title', 'nrds-theme' ),
					),
					'text'        => $text,
					'button_text' => array(
						'type'  => 'text',
						'label' => __( 'Button text', 'nrds-theme' ),
					),
					'button_url'  => array(
						'type'        => 'url',
						'label'       => __( 'Button link', 'nrds-theme' ),
						'placeholder' => 'https://',
					),
				),
			),
		),
		'features'     => array(
			'label'       => __( 'Feature list', 'nrds-theme' ),
			'description' => __( 'Short points in a grid, numbered or plain, for example reasons to choose you.', 'nrds-theme' ),
			'fields'      => array(
				'layout'  => array(
					'type'    => 'select',
					'label'   => __( 'Layout', 'nrds-theme' ),
					'choices' => array(
						'stacked' => __( 'Heading above the grid', 'nrds-theme' ),
						'side'    => __( 'Heading beside the grid', 'nrds-theme' ),
					),
					'default' => 'stacked',
				),
				'columns' => array(
					'type'    => 'select',
					'label'   => __( 'Columns', 'nrds-theme' ),
					'choices' => nrds_fp_choices( 'columns' ),
					'default' => '3',
				),
				'marker'  => array(
					'type'    => 'select',
					'label'   => __( 'Markers', 'nrds-theme' ),
					'choices' => array(
						'numbers' => __( 'Numbers (01, 02, …)', 'nrds-theme' ),
						'check'   => __( 'Check marks', 'nrds-theme' ),
						'none'    => __( 'None', 'nrds-theme' ),
					),
					'default' => 'numbers',
				),
			),
			'items'       => array(
				'label'  => __( 'Point', 'nrds-theme' ),
				'max'    => 12,
				'fields' => array(
					'title' => array(
						'type'  => 'text',
						'label' => __( 'Title', 'nrds-theme' ),
					),
					'text'  => $text,
				),
			),
		),
		'cta'          => array(
			'label'       => __( 'Call to action', 'nrds-theme' ),
			'description' => __( 'A stand-out box or band with a message and buttons.', 'nrds-theme' ),
			'fields'      => array(
				'cta_style' => array(
					'type'    => 'select',
					'label'   => __( 'Style', 'nrds-theme' ),
					'choices' => array(
						'boxed' => __( 'Box in the Dark color', 'nrds-theme' ),
						'band'  => __( 'Plain (uses the section background)', 'nrds-theme' ),
					),
					'default' => 'boxed',
				),
				'text'      => $text + array( 'wide' => true ),
			) + nrds_fp_button_fields( 'button1', __( 'Button 1', 'nrds-theme' ), 'primary', 'content' )
				+ nrds_fp_button_fields( 'button2', __( 'Button 2', 'nrds-theme' ), 'outline', 'content' ),
		),
		'split'        => array(
			'label'       => __( 'Picture and text', 'nrds-theme' ),
			'description' => __( 'A picture on one side and the heading, text and a button on the other.', 'nrds-theme' ),
			'fields'      => array(
				'image'       => array(
					'type'  => 'image',
					'label' => __( 'Picture', 'nrds-theme' ),
				),
				'image_side'  => array(
					'type'    => 'select',
					'label'   => __( 'Picture side', 'nrds-theme' ),
					'choices' => nrds_fp_choices( 'side' ),
					'default' => 'left',
				),
				'image_style' => array(
					'type'    => 'select',
					'label'   => __( 'Picture style', 'nrds-theme' ),
					'choices' => array(
						'plain'  => __( 'Plain', 'nrds-theme' ),
						'framed' => __( 'With a Primary-color frame', 'nrds-theme' ),
					),
					'default' => 'framed',
				),
				'text'        => array(
					'type'        => 'html',
					'label'       => __( 'Text', 'nrds-theme' ),
					'wide'        => true,
					'description' => __( 'Blank lines start new paragraphs. Basic HTML and shortcodes work.', 'nrds-theme' ),
				),
			) + nrds_fp_button_fields( 'button', __( 'Button', 'nrds-theme' ), 'primary', 'content' ),
		),
		'posts'        => array(
			'label'       => __( 'Latest posts', 'nrds-theme' ),
			'description' => __( 'The newest blog posts as cards.', 'nrds-theme' ),
			'fields'      => array(
				'count'       => array(
					'type'    => 'number',
					'label'   => __( 'Number of posts', 'nrds-theme' ),
					'min'     => 1,
					'max'     => 12,
					'step'    => 1,
					'unit'    => '',
					'default' => 3,
				),
				'category'    => array(
					'type'    => 'select',
					'label'   => __( 'Category', 'nrds-theme' ),
					'choices' => 'nrds_fp_category_choices',
					'default' => '',
				),
				'columns'     => array(
					'type'    => 'select',
					'label'   => __( 'Columns', 'nrds-theme' ),
					'choices' => nrds_fp_choices( 'columns' ),
					'default' => '3',
				),
				'button_text' => array(
					'type'        => 'text',
					'label'       => __( '"See all" button text', 'nrds-theme' ),
					'placeholder' => __( 'See all posts', 'nrds-theme' ),
					'description' => __( 'Links to the blog page or the chosen category. Leave blank for no button.', 'nrds-theme' ),
				),
			),
		),
		'testimonials' => array(
			'label'       => __( 'Testimonials', 'nrds-theme' ),
			'description' => __( 'Quotes from students or customers.', 'nrds-theme' ),
			'fields'      => array(
				'columns' => array(
					'type'    => 'select',
					'label'   => __( 'Columns', 'nrds-theme' ),
					'choices' => array(
						'1' => '1',
						'2' => '2',
						'3' => '3',
					),
					'default' => '3',
				),
			),
			'items'       => array(
				'label'  => __( 'Quote', 'nrds-theme' ),
				'max'    => 12,
				'fields' => array(
					'quote'  => array(
						'type'  => 'textarea',
						'label' => __( 'Quote', 'nrds-theme' ),
					),
					'name'   => array(
						'type'  => 'text',
						'label' => __( 'Name', 'nrds-theme' ),
					),
					'detail' => array(
						'type'        => 'text',
						'label'       => __( 'Detail', 'nrds-theme' ),
						'placeholder' => __( 'Colorado CHP student', 'nrds-theme' ),
					),
				),
			),
		),
		'faq'          => array(
			'label'       => __( 'Questions and answers', 'nrds-theme' ),
			'description' => __( 'Questions that open to show their answer.', 'nrds-theme' ),
			'fields'      => array(
				'open_first' => array(
					'type'    => 'select',
					'label'   => __( 'First answer', 'nrds-theme' ),
					'choices' => array(
						'closed' => __( 'Closed', 'nrds-theme' ),
						'open'   => __( 'Open', 'nrds-theme' ),
					),
					'default' => 'closed',
				),
			),
			'items'       => array(
				'label'  => __( 'Question', 'nrds-theme' ),
				'max'    => 30,
				'fields' => array(
					'question' => array(
						'type'  => 'text',
						'label' => __( 'Question', 'nrds-theme' ),
					),
					'answer'   => array(
						'type'  => 'textarea',
						'label' => __( 'Answer', 'nrds-theme' ),
					),
				),
			),
		),
		'logos'        => array(
			'label'       => __( 'Logos', 'nrds-theme' ),
			'description' => __( 'A row of partner, sponsor or certification logos.', 'nrds-theme' ),
			'fields'      => array(
				'logo_height' => array(
					'type'    => 'number',
					'label'   => __( 'Logo height', 'nrds-theme' ),
					'min'     => 24,
					'max'     => 160,
					'step'    => 2,
					'unit'    => 'px',
					'default' => 60,
				),
				'grayscale'   => array(
					'type'    => 'select',
					'label'   => __( 'Colors', 'nrds-theme' ),
					'choices' => array(
						'gray'  => __( 'Gray until pointed at', 'nrds-theme' ),
						'color' => __( 'Full color', 'nrds-theme' ),
					),
					'default' => 'gray',
				),
			),
			'items'       => array(
				'label'  => __( 'Logo', 'nrds-theme' ),
				'max'    => 24,
				'fields' => array(
					'image' => array(
						'type'  => 'image',
						'label' => __( 'Logo', 'nrds-theme' ),
					),
					'name'  => array(
						'type'        => 'text',
						'label'       => __( 'Name', 'nrds-theme' ),
						'description' => __( 'Read out by screen readers.', 'nrds-theme' ),
					),
					'url'   => array(
						'type'        => 'url',
						'label'       => __( 'Link', 'nrds-theme' ),
						'placeholder' => 'https://',
					),
				),
			),
		),
		'custom'       => array(
			'label'       => __( 'Custom HTML or shortcode', 'nrds-theme' ),
			'description' => __( 'Anything else, such as an events calendar, booking form or newsletter sign-up shortcode from a plugin.', 'nrds-theme' ),
			'fields'      => array(
				'content' => array(
					'type'  => 'html',
					'label' => __( 'HTML or shortcode', 'nrds-theme' ),
					'wide'  => true,
				),
				'width'   => array(
					'type'    => 'select',
					'label'   => __( 'Width', 'nrds-theme' ),
					'choices' => array(
						'narrow' => __( 'Narrow', 'nrds-theme' ),
						'wide'   => __( 'Full content width', 'nrds-theme' ),
					),
					'default' => 'wide',
				),
			),
		),
	);

	foreach ( $types as $type => $definition ) {
		foreach ( $definition['fields'] as $key => $field ) {
			if ( empty( $field['group'] ) ) {
				$types[ $type ]['fields'][ $key ]['group'] = 'content';
			}
		}
	}

	/**
	 * Filter the section types.
	 *
	 * @param array $types type => definition.
	 */
	return apply_filters( 'nrds_fp_section_types', $types );
}

/**
 * All fields of a section type: the common ones, then the type's own.
 *
 * @param string $type Section type.
 * @return array
 */
function nrds_fp_section_fields( $type ) {
	$types = nrds_fp_section_types();
	return isset( $types[ $type ] ) ? nrds_fp_section_common_fields() + $types[ $type ]['fields'] : array();
}

/**
 * A field's choices (a list, or a function name that returns one).
 *
 * @param array $field Field.
 * @return array
 */
function nrds_fp_field_choices( $field ) {
	if ( empty( $field['choices'] ) ) {
		return array();
	}
	return is_string( $field['choices'] ) && is_callable( $field['choices'] ) ? call_user_func( $field['choices'] ) : (array) $field['choices'];
}

/**
 * A field's default value.
 *
 * @param array $field Field.
 * @return mixed
 */
function nrds_fp_field_default( $field ) {
	if ( isset( $field['default'] ) ) {
		return $field['default'];
	}
	return in_array( $field['type'], array( 'image', 'video', 'number' ), true ) ? 0 : '';
}

/* --------------------------------------------------------------------------
 * Saved settings
 * ----------------------------------------------------------------------- */

/**
 * The saved front page settings, with defaults filled in.
 *
 * @return array { mode, hero, sections }
 */
function nrds_fp_settings() {
	$saved = get_option( 'nrds_front_page', array() );
	$saved = is_array( $saved ) ? $saved : array();

	$hero = array();
	foreach ( nrds_fp_hero_fields() as $key => $field ) {
		$hero[ $key ] = isset( $saved['hero'][ $key ] ) ? $saved['hero'][ $key ] : nrds_fp_field_default( $field );
	}

	$sections = array();
	$types    = nrds_fp_section_types();
	foreach ( isset( $saved['sections'] ) && is_array( $saved['sections'] ) ? $saved['sections'] : array() as $section ) {
		if ( ! isset( $section['type'], $types[ $section['type'] ] ) ) {
			continue; // A type added by a plugin that is no longer active.
		}
		$sections[] = nrds_fp_fill_section( $section );
	}

	return array(
		'mode'     => isset( $saved['mode'] ) && 'sections' === $saved['mode'] ? 'sections' : 'content',
		'hero'     => $hero,
		'sections' => $sections,
	);
}

/**
 * A section with defaults filled in for missing fields.
 *
 * @param array $section Section with at least a type.
 * @return array
 */
function nrds_fp_fill_section( $section ) {
	$filled = array( 'type' => $section['type'] );
	foreach ( nrds_fp_section_fields( $section['type'] ) as $key => $field ) {
		$filled[ $key ] = isset( $section[ $key ] ) ? $section[ $key ] : nrds_fp_field_default( $field );
	}
	$types = nrds_fp_section_types();
	if ( ! empty( $types[ $section['type'] ]['items'] ) ) {
		$filled['items'] = array();
		foreach ( isset( $section['items'] ) && is_array( $section['items'] ) ? $section['items'] : array() as $item ) {
			$full = array();
			foreach ( $types[ $section['type'] ]['items']['fields'] as $key => $field ) {
				$full[ $key ] = isset( $item[ $key ] ) ? $item[ $key ] : nrds_fp_field_default( $field );
			}
			$filled['items'][] = $full;
		}
	}
	return $filled;
}

/**
 * Sanitize one field value.
 *
 * @param array $field Field.
 * @param mixed $value Raw value.
 * @return mixed
 */
function nrds_fp_sanitize_value( $field, $value ) {
	$value = is_scalar( $value ) ? (string) $value : '';

	switch ( $field['type'] ) {
		case 'select':
			return array_key_exists( $value, nrds_fp_field_choices( $field ) ) ? $value : nrds_fp_field_default( $field );
		case 'number':
			if ( ! is_numeric( $value ) ) {
				return nrds_fp_field_default( $field );
			}
			return (int) min( $field['max'], max( $field['min'], round( (float) $value ) ) );
		case 'image':
			$id = absint( $value );
			return $id && wp_attachment_is_image( $id ) ? $id : 0;
		case 'video':
			$id = absint( $value );
			return $id && wp_attachment_is( 'video', $id ) ? $id : 0;
		case 'color':
			return (string) sanitize_hex_color( trim( $value ) );
		case 'url':
			return esc_url_raw( trim( $value ) );
		case 'textarea':
			return sanitize_textarea_field( $value );
		case 'html':
			return current_user_can( 'unfiltered_html' ) ? trim( $value ) : wp_kses_post( trim( $value ) );
		case 'text':
		default:
			return sanitize_text_field( $value );
	}
}

/**
 * Sanitize a set of fields.
 *
 * @param array $fields key => field.
 * @param array $input  Raw values.
 * @return array
 */
function nrds_fp_sanitize_fields( $fields, $input ) {
	$out = array();
	foreach ( $fields as $key => $field ) {
		$out[ $key ] = nrds_fp_sanitize_value( $field, isset( $input[ $key ] ) ? $input[ $key ] : '' );
	}
	return $out;
}

/**
 * Sanitize the list of sections, keeping their order.
 *
 * @param array $sections Raw sections.
 * @return array
 */
function nrds_fp_sanitize_sections( $sections ) {
	$types = nrds_fp_section_types();
	$out   = array();

	foreach ( is_array( $sections ) ? $sections : array() as $section ) {
		if ( ! is_array( $section ) || ! isset( $section['type'] ) || ! is_string( $section['type'] ) || ! isset( $types[ $section['type'] ] ) ) {
			continue;
		}
		$type  = $section['type'];
		$clean = array( 'type' => $type ) + nrds_fp_sanitize_fields( nrds_fp_section_fields( $type ), $section );

		$clean['anchor'] = sanitize_title( $clean['anchor'] );

		if ( ! empty( $types[ $type ]['items'] ) ) {
			$items_def      = $types[ $type ]['items'];
			$clean['items'] = array();
			foreach ( isset( $section['items'] ) && is_array( $section['items'] ) ? $section['items'] : array() as $item ) {
				if ( ! is_array( $item ) || count( $clean['items'] ) >= $items_def['max'] ) {
					continue;
				}
				$item = nrds_fp_sanitize_fields( $items_def['fields'], $item );
				// Skip items left completely blank.
				if ( array_filter( $item ) ) {
					$clean['items'][] = $item;
				}
			}
		}
		$out[] = $clean;
	}

	return $out;
}

/**
 * Sanitize the whole option. Runs on every save, including the Customizer's,
 * which stores each hero field and the sections list into this one option.
 *
 * @param array $input Raw value.
 * @return array
 */
function nrds_fp_sanitize( $input ) {
	$input = is_array( $input ) ? $input : array();

	return array(
		'mode'     => isset( $input['mode'] ) && 'sections' === $input['mode'] ? 'sections' : 'content',
		'hero'     => nrds_fp_sanitize_fields( nrds_fp_hero_fields(), isset( $input['hero'] ) && is_array( $input['hero'] ) ? $input['hero'] : array() ),
		'sections' => nrds_fp_sanitize_sections( isset( $input['sections'] ) ? $input['sections'] : array() ),
	);
}
add_filter( 'sanitize_option_nrds_front_page', 'nrds_fp_sanitize' );

/**
 * A sample layout to start from: the hero and sections of the NRDS design.
 *
 * @return array Raw settings (sanitized by the caller).
 */
function nrds_fp_starter() {
	return array(
		'mode'     => 'sections',
		'hero'     => array(
			'heading'        => __( 'Ready for anything.', 'nrds-theme' ),
			'heading_accent' => __( 'Trained for real life.', 'nrds-theme' ),
			'text'           => __( 'Hands-on firearms, first aid, self-defense and preparedness training for individuals, families and communities.', 'nrds-theme' ),
			'button1_text'   => __( 'View Training Schedule', 'nrds-theme' ),
			'button1_url'    => home_url( '/' ),
			'button2_text'   => __( 'Explore Courses', 'nrds-theme' ),
			'button2_url'    => home_url( '/' ),
			'button2_style'  => 'light',
			'background'     => 'image',
			'bottom_edge'    => 'curve',
			'scroll_hint'    => 'show',
		),
		'sections' => array(
			array(
				'type'    => 'cards',
				'heading' => __( 'Real skills for *everyday people*', 'nrds-theme' ),
				'intro'   => __( 'Emergencies can happen to anyone, so our training works for everyone.', 'nrds-theme' ),
				'columns' => '4',
				'items'   => array(
					array(
						'title'       => __( 'Firearms & CCW', 'nrds-theme' ),
						'text'        => __( 'Concealed carry permit, basic pistol and defensive pistol courses.', 'nrds-theme' ),
						'button_text' => __( 'Firearms Courses', 'nrds-theme' ),
						'button_url'  => home_url( '/' ),
					),
					array(
						'title'       => __( 'First Aid & CPR', 'nrds-theme' ),
						'text'        => __( 'First Aid, CPR, AED and Stop the Bleed training.', 'nrds-theme' ),
						'button_text' => __( 'Medical Courses', 'nrds-theme' ),
						'button_url'  => home_url( '/' ),
					),
					array(
						'title'       => __( 'Self Defense', 'nrds-theme' ),
						'text'        => __( 'Personal safety at home, at work and on the go.', 'nrds-theme' ),
						'button_text' => __( 'Self-Defense Courses', 'nrds-theme' ),
						'button_url'  => home_url( '/' ),
					),
					array(
						'title'       => __( 'Preparedness', 'nrds-theme' ),
						'text'        => __( 'Go-bags, emergency kits, family plans and communication.', 'nrds-theme' ),
						'button_text' => __( 'Preparedness Courses', 'nrds-theme' ),
						'button_url'  => home_url( '/' ),
					),
				),
			),
			array(
				'type'       => 'features',
				'eyebrow'    => __( 'Why train with us', 'nrds-theme' ),
				'heading'    => __( 'Training that builds *confidence*', 'nrds-theme' ),
				'intro'      => __( 'Practical, hands-on training that is easy to understand at any experience level.', 'nrds-theme' ),
				'layout'     => 'side',
				'columns'    => '2',
				'background' => 'dark',
				'items'      => array(
					array(
						'title' => __( 'Certified Instructors', 'nrds-theme' ),
						'text'  => __( 'Classes are led by certified instructors who are also your neighbors.', 'nrds-theme' ),
					),
					array(
						'title' => __( 'Hands-On Learning', 'nrds-theme' ),
						'text'  => __( 'Less lecture, more practice, with real-world scenarios.', 'nrds-theme' ),
					),
					array(
						'title' => __( 'Life-Saving Skills', 'nrds-theme' ),
						'text'  => __( 'First aid, CPR/AED and Stop the Bleed, so you can act calmly when it counts.', 'nrds-theme' ),
					),
					array(
						'title' => __( 'Private Instruction', 'nrds-theme' ),
						'text'  => __( 'One-on-one or small-group sessions built around your goals.', 'nrds-theme' ),
					),
				),
			),
			array(
				'type'         => 'cta',
				'heading'      => __( 'Reserve your seat', 'nrds-theme' ),
				'text'         => __( 'Classes fill up quickly. Pick a date on the schedule and book online.', 'nrds-theme' ),
				'button1_text' => __( 'View the Schedule', 'nrds-theme' ),
				'button1_url'  => home_url( '/' ),
			),
			array(
				'type'        => 'split',
				'eyebrow'     => __( 'Who we are', 'nrds-theme' ),
				'heading'     => __( 'Your neighbors. *Your instructors.*', 'nrds-theme' ),
				'heading_align' => 'left',
				'text'        => __( 'We are everyday people who care about safety, preparedness and community, and we share one goal: helping others gain the knowledge and skills to protect themselves and their loved ones.', 'nrds-theme' ),
				'button_text' => __( 'Meet the Team', 'nrds-theme' ),
				'button_url'  => home_url( '/' ),
			),
			array(
				'type'       => 'faq',
				'eyebrow'    => __( 'Questions?', 'nrds-theme' ),
				'heading'    => __( 'FAQs', 'nrds-theme' ),
				'background' => 'alt',
				'anchor'     => 'faq',
				'items'      => array(
					array(
						'question' => __( 'I have never fired a gun. Is that okay?', 'nrds-theme' ),
						'answer'   => __( 'Absolutely. Many of our students are first-time shooters, and our beginner courses start with the fundamentals in a safe, supportive setting.', 'nrds-theme' ),
					),
					array(
						'question' => __( 'Do I need to bring my own firearm and ammunition?', 'nrds-theme' ),
						'answer'   => __( 'It depends on the course. Each class listing includes a "what to bring" section.', 'nrds-theme' ),
					),
					array(
						'question' => __( 'Can I book private or group instruction?', 'nrds-theme' ),
						'answer'   => __( 'Yes. We offer private lessons and custom sessions for families, churches, businesses and community groups.', 'nrds-theme' ),
					),
				),
			),
			array(
				'type' => 'content',
			),
		),
	);
}

/* --------------------------------------------------------------------------
 * Front end
 * ----------------------------------------------------------------------- */

/**
 * Whether the current view is the front page built from sections.
 *
 * Needs a static front page (Settings → Reading → "A static page").
 *
 * @return bool
 */
function nrds_fp_active() {
	return is_front_page() && ! is_home() && 'sections' === nrds_fp_settings()['mode'];
}

/**
 * The built front page runs edge to edge with no sidebars or title banner.
 *
 * @param bool $bare Whether the view renders bare content.
 * @return bool
 */
function nrds_fp_bare_content( $bare ) {
	return $bare || nrds_fp_active();
}
add_filter( 'nrds_bare_content', 'nrds_fp_bare_content' );

/**
 * Body class for the built front page.
 *
 * @param array $classes Body classes.
 * @return array
 */
function nrds_fp_body_class( $classes ) {
	if ( nrds_fp_active() ) {
		$classes[] = 'nrds-fp-page';
	}
	return $classes;
}
add_filter( 'body_class', 'nrds_fp_body_class' );

/**
 * Whether the hero shows a heading, which then is the page's main heading
 * (the header shows the site title as a paragraph instead of a heading).
 *
 * @return bool
 */
function nrds_fp_hero_has_heading() {
	return nrds_fp_active() && 'show' === nrds_fp_settings()['hero']['enabled'];
}

/**
 * Heading text with *starred* words shown in the Primary color.
 *
 * @param string $text Heading text.
 * @return string HTML.
 */
function nrds_fp_accent( $text ) {
	return preg_replace( '/\*([^*]+)\*/', '<span class="nrds-accent">$1</span>', esc_html( $text ) );
}

/**
 * Plain text with line breaks kept: paragraphs for blank lines, <br> for
 * single ones.
 *
 * @param string $text Text.
 * @return string HTML.
 */
function nrds_fp_text( $text ) {
	return wpautop( esc_html( $text ) );
}

/**
 * HTML field output: paragraphs, shortcodes and embeds.
 *
 * @param string $html Saved HTML.
 * @return string HTML.
 */
function nrds_fp_html( $html ) {
	return do_shortcode( wpautop( $html ) );
}

/**
 * A button link, if it has both text and a link.
 *
 * @param string $text  Button text.
 * @param string $url   Button link.
 * @param string $style Button style.
 * @param string $size  'normal' or 'large'.
 * @return string HTML.
 */
function nrds_fp_button( $text, $url, $style = 'primary', $size = 'normal' ) {
	if ( '' === trim( (string) $text ) || '' === trim( (string) $url ) ) {
		return '';
	}
	$classes = 'btn nrds-btn nrds-btn--' . sanitize_html_class( $style ) . ( 'large' === $size ? ' nrds-btn--lg' : '' );
	return '<a class="' . esc_attr( $classes ) . '" href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
}

/**
 * Buttons for a set of fields: prefix1_text, prefix1_url, prefix1_style, ….
 *
 * @param array  $values   Values.
 * @param array  $prefixes Button prefixes, such as [ 'button1', 'button2' ].
 * @param string $size     'normal' or 'large'.
 * @return string HTML of the buttons wrapper, or '' when none shows.
 */
function nrds_fp_buttons( $values, $prefixes, $size = 'normal' ) {
	$html = '';
	foreach ( $prefixes as $prefix ) {
		$html .= nrds_fp_button( $values[ $prefix . '_text' ], $values[ $prefix . '_url' ], $values[ $prefix . '_style' ], $size );
	}
	return $html ? '<div class="nrds-buttons">' . $html . '</div>' : '';
}

/**
 * Hex color with an opacity, as rgba().
 *
 * @param string $hex     Hex color.
 * @param int    $percent Opacity 0-100.
 * @return string
 */
function nrds_fp_rgba( $hex, $percent ) {
	list( $r, $g, $b ) = nrds_hex_to_rgb( $hex );
	return sprintf( 'rgba(%d,%d,%d,%s)', $r, $g, $b, round( $percent / 100, 2 ) );
}

/**
 * CSS custom properties as an inline style attribute value.
 *
 * @param array $vars Property => value.
 * @return string
 */
function nrds_fp_style_attr( $vars ) {
	$css = '';
	foreach ( $vars as $property => $value ) {
		if ( '' !== $value && null !== $value ) {
			$css .= $property . ':' . $value . ';';
		}
	}
	return $css;
}

/**
 * The CSS color behind a section, for the hero's bottom edge.
 *
 * @param array|null $section Section, or null when there is none.
 * @return string
 */
function nrds_fp_section_color( $section ) {
	$colors = array(
		'alt'     => 'var(--nrd-surface-alt)',
		'dark'    => 'var(--nrd-dark)',
		'primary' => 'var(--nrd-primary)',
		'image'   => 'var(--nrd-dark)',
	);
	return $section && isset( $colors[ $section['background'] ] ) ? $colors[ $section['background'] ] : 'var(--nrd-light)';
}

/**
 * The sections that show.
 *
 * @return array
 */
function nrds_fp_visible_sections() {
	return array_values(
		array_filter(
			nrds_fp_settings()['sections'],
			function ( $section ) {
				return 'show' === $section['visible'];
			}
		)
	);
}

/**
 * The hero banner.
 */
function nrds_fp_render_hero() {
	$hero = nrds_fp_settings()['hero'];
	if ( 'show' !== $hero['enabled'] ) {
		return;
	}

	$palette  = nrds_palette();
	$sections = nrds_fp_visible_sections();
	$bg       = $hero['background'];
	$image    = $hero['image'] ? wp_get_attachment_image_url( $hero['image'], 'full' ) : '';
	$mobile   = $hero['image_mobile'] ? wp_get_attachment_image_url( $hero['image_mobile'], 'large' ) : '';
	$video    = 'video' === $bg && $hero['video'] ? wp_get_attachment_url( $hero['video'] ) : '';

	// Without its image or video, the hero falls back to the solid color.
	if ( ( 'image' === $bg && ! $image ) || ( 'video' === $bg && ! $video ) ) {
		$bg = 'color';
	}

	$heights = array(
		'full'    => 'calc(100svh - var(--nrds-header-height, 0px))',
		'large'   => '80svh',
		'medium'  => '60svh',
		'small'   => '40svh',
		'content' => '0px',
		'custom'  => absint( $hero['height_custom'] ) . 'px',
	);
	$height  = $heights[ $hero['height'] ];
	$mobiles = array(
		'same'    => $height,
		'content' => '0px',
		'custom'  => absint( $hero['height_mobile_custom'] ) . 'px',
	);

	$color  = $hero['bg_color'] ? $hero['bg_color'] : $palette['--nrd-dark'];
	$color2 = $hero['bg_color2'] ? $hero['bg_color2'] : $palette['--nrd-primary'];
	$angles = array(
		'diagonal' => 'linear-gradient(135deg,%1$s,%2$s)',
		'down'     => 'linear-gradient(180deg,%1$s,%2$s)',
		'across'   => 'linear-gradient(90deg,%1$s,%2$s)',
		'radial'   => 'radial-gradient(circle at center,%2$s,%1$s)',
	);

	$overlay = nrds_fp_rgba( $hero['overlay_color'] ? $hero['overlay_color'] : $palette['--nrd-dark'], $hero['overlay_opacity'] );

	$vars = array(
		'--nrds-hero-height'        => $height,
		'--nrds-hero-height-mobile' => $mobiles[ $hero['height_mobile'] ],
		'--nrds-hero-bg'            => 'gradient' === $bg ? sprintf( $angles[ $hero['gradient_direction'] ], $color, $color2 ) : $color,
		'--nrds-hero-overlay'       => $overlay,
		'--nrds-hero-position'      => $hero['image_position'],
		'--nrds-hero-edge'          => nrds_fp_section_color( $sections ? $sections[0] : null ),
	);
	if ( 'image' === $bg && 'fixed' === $hero['image_effect'] ) {
		$vars['--nrds-hero-image'] = 'url("' . esc_url_raw( $image ) . '")';
		if ( $mobile ) {
			$vars['--nrds-hero-image-mobile'] = 'url("' . esc_url_raw( $mobile ) . '")';
		}
	}

	$classes = array(
		'nrds-hero',
		'nrds-hero--' . $hero['layout'],
		'nrds-hero--bg-' . $bg,
		'nrds-hero--align-' . $hero['align'],
		'nrds-hero--valign-' . $hero['valign'],
		'nrds-hero--width-' . $hero['content_width'],
		'nrds-hero--text-' . $hero['text_color'],
		'nrds-hero--heading-' . $hero['heading_size'],
		'nrds-hero--edge-' . $hero['bottom_edge'],
		'nrds-hero--overlay-' . $hero['overlay_style'],
	);
	if ( 'image' === $bg ) {
		$classes[] = 'nrds-hero--effect-' . $hero['image_effect'];
	}
	if ( 'split' === $hero['layout'] ) {
		$classes[] = 'nrds-hero--media-' . $hero['side_image_side'];
	}
	if ( 'on' === $hero['animate'] ) {
		$classes[] = 'nrds-hero--animate';
	}
	if ( 'show' === $hero['scroll_hint'] ) {
		$classes[] = 'nrds-hero--has-scroll';
	}

	$heading = '' !== $hero['heading'] ? $hero['heading'] : get_bloginfo( 'name', 'display' );
	$text    = '' !== $hero['text'] ? $hero['text'] : get_bloginfo( 'description', 'display' );
	$side    = 'split' === $hero['layout'] && $hero['side_image'] ? wp_get_attachment_image( $hero['side_image'], 'large', false, array( 'class' => 'nrds-hero__media-img' ) ) : '';
	?>
	<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" style="<?php echo esc_attr( nrds_fp_style_attr( $vars ) ); ?>">
		<?php if ( in_array( $bg, array( 'image', 'video' ), true ) ) : ?>
			<div class="nrds-hero__bg" aria-hidden="true">
				<?php if ( 'image' === $bg && 'fixed' !== $hero['image_effect'] ) : ?>
					<picture>
						<?php if ( $mobile ) : ?>
							<source media="(max-width: 700px)" srcset="<?php echo esc_url( $mobile ); ?>">
						<?php endif; ?>
						<?php
						echo wp_get_attachment_image(
							$hero['image'],
							'full',
							false,
							array(
								'class'         => 'nrds-hero__img',
								'alt'           => '',
								'loading'       => 'eager',
								'fetchpriority' => 'high',
								'sizes'         => '100vw',
							)
						);
						?>
					</picture>
				<?php elseif ( 'video' === $bg ) : ?>
					<?php if ( $image ) : ?>
						<img class="nrds-hero__img" src="<?php echo esc_url( $image ); ?>" alt="" fetchpriority="high">
					<?php endif; ?>
					<video class="nrds-hero__video" src="<?php echo esc_url( $video ); ?>" autoplay muted loop playsinline preload="auto"<?php echo $image ? ' poster="' . esc_url( $image ) . '"' : ''; ?>></video>
				<?php endif; ?>
				<div class="nrds-hero__overlay"></div>
			</div>
		<?php endif; ?>

		<div class="nrd-container nrds-hero__inner">
			<div class="nrds-hero__content">
				<?php if ( '' !== $hero['eyebrow'] ) : ?>
					<p class="nrds-eyebrow"><?php echo esc_html( $hero['eyebrow'] ); ?></p>
				<?php endif; ?>
				<h1 class="nrds-hero__title">
					<?php echo esc_html( $heading ); ?>
					<?php if ( '' !== $hero['heading_accent'] ) : ?>
						<span class="nrds-hero__accent"><?php echo esc_html( $hero['heading_accent'] ); ?></span>
					<?php endif; ?>
				</h1>
				<?php if ( '' !== $text ) : ?>
					<div class="nrds-hero__text"><?php echo wp_kses_post( nrds_fp_text( $text ) ); ?></div>
				<?php endif; ?>
				<?php echo nrds_fp_buttons( $hero, array( 'button1', 'button2' ), $hero['button_size'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in nrds_fp_button(). ?>
				<?php if ( '' !== trim( $hero['below_buttons'] ) ) : ?>
					<div class="nrds-hero__extra"><?php echo nrds_fp_html( $hero['below_buttons'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized on save (wp_kses_post for users without unfiltered_html). ?></div>
				<?php endif; ?>
			</div>
			<?php if ( $side ) : ?>
				<div class="nrds-hero__media"><?php echo $side; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?></div>
			<?php endif; ?>
		</div>

		<?php if ( 'show' === $hero['scroll_hint'] ) : ?>
			<a class="nrds-hero__scroll" href="#nrds-fp-start">
				<?php nrds_icon( 'chevron' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Scroll to the content', 'nrds-theme' ); ?></span>
			</a>
		<?php endif; ?>

		<?php nrds_fp_hero_edge( $hero['bottom_edge'] ); ?>
	</section>
	<?php
}

/**
 * The shape along the bottom of the hero.
 *
 * @param string $edge 'straight', 'curve', 'angle' or 'wave'.
 */
function nrds_fp_hero_edge( $edge ) {
	$paths = array(
		'curve' => 'M0,80 C360,0 1080,0 1440,80 L1440,80 L0,80 Z',
		'angle' => 'M0,80 L1440,0 L1440,80 Z',
		'wave'  => 'M0,40 C240,80 480,80 720,40 C960,0 1200,0 1440,40 L1440,80 L0,80 Z',
	);
	if ( ! isset( $paths[ $edge ] ) ) {
		return;
	}
	printf(
		'<svg class="nrds-hero__edge" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="%s"/></svg>',
		esc_attr( $paths[ $edge ] )
	);
}

/**
 * Heading block of a section: small text, heading and intro.
 *
 * @param array  $section Section.
 * @param string $class   Extra class.
 * @return string HTML, or '' when the section has no heading text.
 */
function nrds_fp_section_head( $section, $class = '' ) {
	if ( '' === $section['eyebrow'] && '' === $section['heading'] && '' === $section['intro'] ) {
		return '';
	}
	$html = '<header class="nrds-fp-head nrds-fp-head--' . esc_attr( $section['heading_align'] ) . ( $class ? ' ' . esc_attr( $class ) : '' ) . '">';
	if ( '' !== $section['eyebrow'] ) {
		$html .= '<p class="nrds-eyebrow">' . esc_html( $section['eyebrow'] ) . '</p>';
	}
	if ( '' !== $section['heading'] ) {
		$html .= '<h2 class="nrds-fp-head__title">' . nrds_fp_accent( $section['heading'] ) . '</h2>';
	}
	if ( '' !== $section['intro'] ) {
		$html .= '<div class="nrds-fp-head__intro">' . nrds_fp_text( $section['intro'] ) . '</div>';
	}
	return $html . '</header>';
}

/**
 * One section.
 *
 * @param array $section Section.
 * @param int   $index   Position among the visible sections, from 0.
 */
function nrds_fp_render_section( $section, $index ) {
	$type     = $section['type'];
	$renderer = 'nrds_fp_render_' . $type;
	$classes  = array(
		'nrds-fp-section',
		'nrds-fp-section--' . $type,
		'nrds-fp-bg--' . $section['background'],
		'nrds-fp-pad--' . $section['padding'],
	);
	if ( 'none' !== $section['hide_on'] ) {
		$classes[] = 'nrds-fp-hide-' . $section['hide_on'];
	}
	$vars = array();
	if ( 'image' === $section['background'] ) {
		$image = $section['bg_image'] ? wp_get_attachment_image_url( $section['bg_image'], 'full' ) : '';
		if ( $image ) {
			$vars['--nrds-fp-image'] = 'url("' . esc_url_raw( $image ) . '")';
		}
		$vars['--nrds-fp-overlay'] = round( $section['bg_overlay'] / 100, 2 );
	}

	/**
	 * Lets a plugin or child theme print a section type itself.
	 *
	 * @param bool  $done    Return true once the section has been printed.
	 * @param array $section Section.
	 */
	if ( apply_filters( 'nrds_fp_do_section', false, $section ) ) {
		return;
	}
	if ( ! function_exists( $renderer ) ) {
		return;
	}
	?>
	<section<?php echo $section['anchor'] ? ' id="' . esc_attr( $section['anchor'] ) . '"' : ''; ?> class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"<?php echo $vars ? ' style="' . esc_attr( nrds_fp_style_attr( $vars ) ) . '"' : ''; ?>>
		<?php if ( 0 === $index ) : ?>
			<span id="nrds-fp-start" class="nrds-fp-anchor"></span>
		<?php endif; ?>
		<div class="nrd-container nrds-fp-section__inner">
			<?php call_user_func( $renderer, $section ); ?>
		</div>
	</section>
	<?php
}

/**
 * The hero and all visible sections.
 */
function nrds_fp_render() {
	nrds_fp_render_hero();
	foreach ( nrds_fp_visible_sections() as $index => $section ) {
		nrds_fp_render_section( $section, $index );
	}
}

/* --------------------------------------------------------------------------
 * Section types
 * ----------------------------------------------------------------------- */

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- The helpers below (nrds_fp_section_head, nrds_fp_text, nrds_fp_accent, nrds_fp_button(s), nrds_fp_html) escape their own output.

/**
 * Page content section.
 *
 * @param array $section Section.
 */
function nrds_fp_render_content( $section ) {
	echo nrds_fp_section_head( $section );
	echo '<div class="entry-content nrds-fp-content nrds-fp-content--' . esc_attr( $section['width'] ) . '">';
	the_content();
	echo '</div>';
}

/**
 * Cards section.
 *
 * @param array $section Section.
 */
function nrds_fp_render_cards( $section ) {
	echo nrds_fp_section_head( $section );
	if ( ! $section['items'] ) {
		return;
	}
	$scroll = 'scroll' === $section['columns'];
	echo '<div class="nrds-fp-cards nrds-fp-cards--' . esc_attr( $section['card_style'] ) . ' ' . ( $scroll ? 'nrds-fp-scroll' : 'nrds-fp-grid nrds-fp-grid--' . esc_attr( $section['columns'] ) ) . '">';
	foreach ( $section['items'] as $item ) {
		$image = $item['image'] ? wp_get_attachment_image_url( $item['image'], 'overlay' === $section['card_style'] ? 'large' : 'nrds-card' ) : '';
		$style = $image && 'overlay' === $section['card_style'] ? ' style="' . esc_attr( '--nrds-card-image:url("' . esc_url_raw( $image ) . '")' ) . '"' : '';
		echo '<article class="nrds-fp-card' . ( $image ? ' has-image' : '' ) . '"' . $style . '>';
		if ( $image && 'stacked' === $section['card_style'] ) {
			echo wp_get_attachment_image( $item['image'], 'nrds-card', false, array( 'class' => 'nrds-fp-card__img' ) );
		}
		echo '<div class="nrds-fp-card__body">';
		if ( '' !== $item['title'] ) {
			echo '<h3 class="nrds-fp-card__title">' . esc_html( $item['title'] ) . '</h3>';
		}
		if ( '' !== $item['text'] ) {
			echo '<div class="nrds-fp-card__text">' . nrds_fp_text( $item['text'] ) . '</div>';
		}
		echo nrds_fp_button( $item['button_text'], $item['button_url'] );
		echo '</div></article>';
	}
	echo '</div>';
}

/**
 * Feature list section.
 *
 * @param array $section Section.
 */
function nrds_fp_render_features( $section ) {
	$side = 'side' === $section['layout'];
	echo '<div class="nrds-fp-features' . ( $side ? ' nrds-fp-features--side' : '' ) . '">';
	echo nrds_fp_section_head( $section, $side ? 'nrds-fp-features__intro' : '' );
	if ( $section['items'] ) {
		echo '<ol class="nrds-fp-grid nrds-fp-grid--' . esc_attr( $section['columns'] ) . ' nrds-fp-features__list nrds-fp-features--' . esc_attr( $section['marker'] ) . '">';
		foreach ( $section['items'] as $number => $item ) {
			echo '<li class="nrds-fp-feature">';
			if ( 'numbers' === $section['marker'] ) {
				echo '<span class="nrds-fp-feature__marker" aria-hidden="true">' . esc_html( sprintf( '%02d', $number + 1 ) ) . '</span>';
			} elseif ( 'check' === $section['marker'] ) {
				echo '<span class="nrds-fp-feature__marker" aria-hidden="true">&#10003;</span>';
			}
			if ( '' !== $item['title'] ) {
				echo '<h3 class="nrds-fp-feature__title">' . esc_html( $item['title'] ) . '</h3>';
			}
			if ( '' !== $item['text'] ) {
				echo '<div class="nrds-fp-feature__text">' . nrds_fp_text( $item['text'] ) . '</div>';
			}
			echo '</li>';
		}
		echo '</ol>';
	}
	echo '</div>';
}

/**
 * Call to action section.
 *
 * @param array $section Section.
 */
function nrds_fp_render_cta( $section ) {
	echo '<div class="nrds-fp-cta nrds-fp-cta--' . esc_attr( $section['cta_style'] ) . ' nrds-fp-cta--' . esc_attr( $section['heading_align'] ) . '">';
	echo nrds_fp_section_head( $section );
	if ( '' !== $section['text'] ) {
		echo '<div class="nrds-fp-cta__text">' . nrds_fp_text( $section['text'] ) . '</div>';
	}
	echo nrds_fp_buttons( $section, array( 'button1', 'button2' ), 'large' );
	echo '</div>';
}

/**
 * Picture and text section.
 *
 * @param array $section Section.
 */
function nrds_fp_render_split( $section ) {
	echo '<div class="nrds-fp-split nrds-fp-split--media-' . esc_attr( $section['image_side'] ) . '">';
	if ( $section['image'] ) {
		echo '<div class="nrds-fp-split__media nrds-fp-split__media--' . esc_attr( $section['image_style'] ) . '">' . wp_get_attachment_image( $section['image'], 'large' ) . '</div>';
	}
	echo '<div class="nrds-fp-split__text">';
	echo nrds_fp_section_head( $section );
	if ( '' !== trim( $section['text'] ) ) {
		echo '<div class="nrds-fp-split__body">' . nrds_fp_html( $section['text'] ) . '</div>';
	}
	echo nrds_fp_buttons( $section, array( 'button' ) );
	echo '</div></div>';
}

/**
 * Latest posts section.
 *
 * @param array $section Section.
 */
function nrds_fp_render_posts( $section ) {
	$args = array(
		'post_type'           => 'post',
		'posts_per_page'      => $section['count'],
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( $section['category'] ) {
		$args['cat'] = (int) $section['category'];
	}
	$query = new WP_Query( $args );

	echo nrds_fp_section_head( $section );
	if ( $query->have_posts() ) {
		echo '<div class="nrds-posts nrds-posts--cols-' . esc_attr( $section['columns'] ) . ' nrds-fp-posts">';
		while ( $query->have_posts() ) {
			$query->the_post();
			get_template_part( 'template-parts/content' );
		}
		echo '</div>';
		wp_reset_postdata();
	}

	if ( '' !== $section['button_text'] ) {
		$url = $section['category'] ? get_category_link( (int) $section['category'] ) : '';
		if ( ! $url ) {
			$url = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
		}
		echo '<div class="nrds-buttons nrds-fp-more">' . nrds_fp_button( $section['button_text'], $url, 'outline' ) . '</div>';
	}
}

/**
 * Testimonials section.
 *
 * @param array $section Section.
 */
function nrds_fp_render_testimonials( $section ) {
	echo nrds_fp_section_head( $section );
	if ( ! $section['items'] ) {
		return;
	}
	echo '<div class="nrds-fp-grid nrds-fp-grid--' . esc_attr( $section['columns'] ) . ' nrds-fp-quotes">';
	foreach ( $section['items'] as $item ) {
		echo '<figure class="nrds-fp-quote">';
		echo '<blockquote class="nrds-fp-quote__text">' . nrds_fp_text( $item['quote'] ) . '</blockquote>';
		if ( '' !== $item['name'] || '' !== $item['detail'] ) {
			echo '<figcaption class="nrds-fp-quote__who">';
			if ( '' !== $item['name'] ) {
				echo '<span class="nrds-fp-quote__name">' . esc_html( $item['name'] ) . '</span>';
			}
			if ( '' !== $item['detail'] ) {
				echo '<span class="nrds-fp-quote__detail">' . esc_html( $item['detail'] ) . '</span>';
			}
			echo '</figcaption>';
		}
		echo '</figure>';
	}
	echo '</div>';
}

/**
 * Questions and answers section.
 *
 * @param array $section Section.
 */
function nrds_fp_render_faq( $section ) {
	echo nrds_fp_section_head( $section );
	if ( ! $section['items'] ) {
		return;
	}
	echo '<div class="nrds-fp-faq">';
	foreach ( $section['items'] as $number => $item ) {
		$open = 0 === $number && 'open' === $section['open_first'];
		echo '<details class="nrds-fp-faq__item"' . ( $open ? ' open' : '' ) . '>';
		echo '<summary class="nrds-fp-faq__question">' . esc_html( $item['question'] ) . '</summary>';
		echo '<div class="nrds-fp-faq__answer">' . nrds_fp_text( $item['answer'] ) . '</div>';
		echo '</details>';
	}
	echo '</div>';
}

/**
 * Logos section.
 *
 * @param array $section Section.
 */
function nrds_fp_render_logos( $section ) {
	echo nrds_fp_section_head( $section );
	if ( ! $section['items'] ) {
		return;
	}
	echo '<ul class="nrds-fp-logos nrds-fp-logos--' . esc_attr( $section['grayscale'] ) . '" style="' . esc_attr( '--nrds-logo-height:' . absint( $section['logo_height'] ) . 'px' ) . '">';
	foreach ( $section['items'] as $item ) {
		if ( ! $item['image'] ) {
			continue;
		}
		$img = wp_get_attachment_image( $item['image'], 'medium', false, array( 'alt' => $item['name'] ) );
		echo '<li class="nrds-fp-logos__item">';
		echo $item['url'] ? '<a href="' . esc_url( $item['url'] ) . '">' . $img . '</a>' : $img;
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Custom HTML or shortcode section.
 *
 * @param array $section Section.
 */
function nrds_fp_render_custom( $section ) {
	echo nrds_fp_section_head( $section );
	echo '<div class="nrds-fp-custom nrds-fp-content--' . esc_attr( $section['width'] ) . '">' . nrds_fp_html( $section['content'] ) . '</div>';
}

// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
