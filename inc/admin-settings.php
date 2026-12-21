<?php
/**
 * Appearance → Theme Settings: Layout & Sidebars, Header, Typography, Colors,
 * Blog, Post Header, Footer, Login Page and Integrations tabs (and Store,
 * while the WooCommerce integration runs).
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the settings page.
 */
function nrds_add_settings_page() {
	$GLOBALS['nrds_settings_hook'] = add_theme_page(
		__( 'Theme Settings', 'nrds-theme' ),
		__( 'Theme Settings', 'nrds-theme' ),
		'edit_theme_options',
		'nrds-theme-settings',
		'nrds_render_settings_page'
	);
}
add_action( 'admin_menu', 'nrds_add_settings_page' );

/**
 * Link to the settings page from the Themes screen.
 *
 * @param array $links Action links.
 * @return array
 */
function nrds_settings_action_link( $links ) {
	$links[] = '<a href="' . esc_url( admin_url( 'themes.php?page=nrds-theme-settings' ) ) . '">' . esc_html__( 'Theme Settings', 'nrds-theme' ) . '</a>';
	return $links;
}
add_filter( 'theme_action_links_' . get_template(), 'nrds_settings_action_link' );

/**
 * Assets for the settings page.
 *
 * @param string $hook Current admin page hook.
 */
function nrds_settings_assets( $hook ) {
	if ( empty( $GLOBALS['nrds_settings_hook'] ) || $hook !== $GLOBALS['nrds_settings_hook'] ) {
		return;
	}
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_media();
	wp_enqueue_style( 'nrds-admin-settings', NRDS_URI . '/assets/css/admin/settings.css', array( 'wp-color-picker' ), NRDS_VERSION );
	wp_enqueue_script( 'nrds-admin-settings', NRDS_URI . '/assets/js/admin-settings.js', array( 'jquery', 'wp-color-picker' ), NRDS_VERSION, true );
	wp_localize_script(
		'nrds-admin-settings',
		'nrdsSettings',
		array(
			'ok'      => __( 'Readable', 'nrds-theme' ),
			'large'   => __( 'OK for large or bold text such as buttons and headings; too low for body text.', 'nrds-theme' ),
			'low'     => __( 'Low contrast: hard to read for many people.', 'nrds-theme' ),
			'pick'    => __( 'Choose image', 'nrds-theme' ),
			'use'     => __( 'Use this image', 'nrds-theme' ),
			'replace' => __( 'Replace', 'nrds-theme' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'nrds_settings_assets' );

/**
 * A select for one choice setting.
 *
 * @param string $key    Setting key.
 * @param array  $values Saved values.
 * @param string $label  Field label (for screen readers when $inline is true).
 * @param bool   $inline Whether to show the label above the select.
 */
function nrds_render_choice_field( $key, $values, $label, $inline = true ) {
	$fields  = nrds_choice_fields();
	$id      = 'nrds-' . str_replace( '_', '-', $key );
	$current = isset( $values[ $key ] ) ? $values[ $key ] : $fields[ $key ][1];
	?>
	<label class="nrds-inline-field" for="<?php echo esc_attr( $id ); ?>">
		<span<?php echo $inline ? '' : ' class="screen-reader-text"'; ?>><?php echo esc_html( $label ); ?></span>
		<select id="<?php echo esc_attr( $id ); ?>" name="nrds_theme_settings_options[<?php echo esc_attr( $key ); ?>]">
			<?php foreach ( $fields[ $key ][0] as $value => $choice ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $current, $value ); ?>><?php echo esc_html( $choice ); ?></option>
			<?php endforeach; ?>
		</select>
	</label>
	<?php
}

/**
 * Kind of setting a key is: color, choice, number, text or image.
 *
 * @param string $key Setting key.
 * @return string
 */
function nrds_setting_type( $key ) {
	foreach ( array(
		'color'  => array_merge( nrds_color_fields(), nrds_extra_color_fields() ),
		'choice' => nrds_choice_fields(),
		'number' => nrds_number_fields(),
		'text'   => nrds_text_fields(),
		'image'  => nrds_image_fields(),
	) as $type => $fields ) {
		if ( isset( $fields[ $key ] ) ) {
			return $type;
		}
	}
	return '';
}

/**
 * A number input for one number setting, with its unit.
 *
 * @param string $key    Setting key.
 * @param array  $values Saved values.
 */
function nrds_render_number_field( $key, $values ) {
	$field   = nrds_number_fields()[ $key ];
	$current = isset( $values[ $key ] ) ? (int) $values[ $key ] : $field[1];
	$id      = 'nrds-' . str_replace( '_', '-', $key );
	?>
	<input type="number" id="<?php echo esc_attr( $id ); ?>" class="small-text" name="nrds_theme_settings_options[<?php echo esc_attr( $key ); ?>]"
		min="<?php echo esc_attr( $field[2] ); ?>" max="<?php echo esc_attr( $field[3] ); ?>" step="<?php echo esc_attr( $field[4] ); ?>"
		value="<?php echo esc_attr( $current ); ?>"> <?php echo esc_html( $field[5] ); ?>
	<span class="nrds-range-hint">
		<?php
		/* translators: 1: minimum, 2: maximum, 3: unit, 4: default. */
		echo esc_html( sprintf( __( '(%1$s–%2$s %3$s, default %4$s)', 'nrds-theme' ), $field[2], $field[3], $field[5], $field[1] ) );
		?>
	</span>
	<?php
}

/**
 * A text, link or textarea input for one text setting.
 *
 * @param string $key         Setting key.
 * @param array  $values      Saved values.
 * @param string $placeholder Placeholder text.
 */
function nrds_render_text_field( $key, $values, $placeholder = '' ) {
	$field   = nrds_text_fields()[ $key ];
	$current = isset( $values[ $key ] ) ? $values[ $key ] : '';
	$id      = 'nrds-' . str_replace( '_', '-', $key );
	$name    = 'nrds_theme_settings_options[' . $key . ']';
	if ( 'textarea' === $field[2] ) {
		printf( '<textarea id="%1$s" class="large-text" rows="3" name="%2$s" placeholder="%3$s">%4$s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_attr( $placeholder ), esc_textarea( $current ) );
		return;
	}
	printf(
		'<input type="%1$s" id="%2$s" class="regular-text" name="%3$s" value="%4$s" placeholder="%5$s">',
		esc_attr( 'url' === $field[2] || 'email' === $field[2] ? $field[2] : 'text' ),
		esc_attr( $id ),
		esc_attr( $name ),
		esc_attr( $current ),
		esc_attr( $placeholder )
	);
}

/**
 * Settings rows for a form table.
 *
 * Each row is key => args: label (defaults to the field's own label),
 * description, placeholder (text fields) and background (image preview).
 *
 * @param array $rows   key => args.
 * @param array $values Saved values.
 */
function nrds_render_rows( $rows, $values ) {
	$numbers = nrds_number_fields();
	$texts   = nrds_text_fields();
	$images  = nrds_image_fields();
	?>
	<table class="form-table" role="presentation">
		<tbody>
		<?php
		foreach ( $rows as $key => $args ) :
			$type  = nrds_setting_type( $key );
			$label = isset( $args['label'] ) ? $args['label'] : '';
			if ( ! $label ) {
				$label = 'number' === $type ? $numbers[ $key ][0] : ( 'text' === $type ? $texts[ $key ][0] : ( 'image' === $type ? $images[ $key ][0] : $key ) );
			}
			$id = 'nrds-' . str_replace( '_', '-', $key );
			?>
			<tr>
				<th scope="row">
					<?php if ( 'image' === $type ) : ?>
						<?php echo esc_html( $label ); ?>
					<?php else : ?>
						<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
					<?php endif; ?>
				</th>
				<td>
					<?php
					switch ( $type ) {
						case 'choice':
							nrds_render_choice_field( $key, $values, $label, false );
							break;
						case 'number':
							nrds_render_number_field( $key, $values );
							break;
						case 'text':
							nrds_render_text_field( $key, $values, isset( $args['placeholder'] ) ? $args['placeholder'] : '' );
							break;
						case 'image':
							nrds_render_image_field( $key, $values, isset( $args['background'] ) ? $args['background'] : '#1a1a1a' );
							break;
					}
					?>
					<?php if ( ! empty( $args['description'] ) ) : ?>
						<p class="description"><?php echo wp_kses_post( $args['description'] ); ?></p>
					<?php endif; ?>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Sections of a settings tab built from rows: [ heading, intro, rows ].
 *
 * @param string $tab Tab slug.
 * @return array
 */
function nrds_settings_sections( $tab ) {
	$palette = nrds_palette();

	switch ( $tab ) {
		case 'layout':
			return array(
				array(
					__( 'Buttons', 'nrds-theme' ),
					'',
					array(
						'button_style'  => array(
							'label'       => __( 'Button corners', 'nrds-theme' ),
							'description' => __( 'Applies to theme, block, form and WooCommerce buttons.', 'nrds-theme' ),
						),
						'button_radius' => array( 'description' => __( 'How round the corners are when Button corners is Rounded.', 'nrds-theme' ) ),
					),
				),
				array(
					__( 'Extras', 'nrds-theme' ),
					'',
					array(
						'back_to_top' => array(
							'label'       => __( 'Back-to-top button', 'nrds-theme' ),
							'description' => __( 'A round button in the bottom corner that appears after scrolling down and jumps back to the top.', 'nrds-theme' ),
						),
					),
				),
			);

		case 'header':
			return array(
				array(
					__( 'Header bar', 'nrds-theme' ),
					'',
					array(
						'sticky_header' => array(
							'label'       => __( 'Sticky header', 'nrds-theme' ),
							'description' => __( 'On: the header stays at the top of the window while scrolling. Off: it scrolls away with the page.', 'nrds-theme' ),
						),
						'top_bar'       => array(
							'label'       => __( 'Top bar', 'nrds-theme' ),
							'description' => __( 'The thin strip in the Primary color above the header.', 'nrds-theme' ),
						),
						'logo_width'    => array(
							'description' => sprintf(
								/* translators: %s: link to Site Identity in the Customizer. */
								__( 'Largest width the header logo is shown at. Set the logo itself in <a href="%s">Customize → Site Identity</a>.', 'nrds-theme' ),
								esc_url( admin_url( 'customize.php?autofocus[section]=title_tagline' ) )
							),
						),
					),
				),
				array(
					__( 'Header button', 'nrds-theme' ),
					__( 'An optional call-to-action button at the right of the header, for example "Book a Class". It shows when both boxes are filled in, and hides on phones to leave room for the menu.', 'nrds-theme' ),
					array(
						'header_button_text' => array( 'placeholder' => __( 'Book a Class', 'nrds-theme' ) ),
						'header_button_url'  => array( 'placeholder' => 'https://' ),
					),
				),
			);

		case 'typography':
			return array(
				array(
					__( 'Fonts', 'nrds-theme' ),
					__( 'The body font is used for text; the heading font for titles, headings, the menu and buttons.', 'nrds-theme' ),
					array(
						'font_body'      => array( 'label' => __( 'Body font', 'nrds-theme' ) ),
						'font_heading'   => array( 'label' => __( 'Heading font', 'nrds-theme' ) ),
						'font_size_base' => array( 'description' => __( 'Size of body text. Headings and other text scale with it.', 'nrds-theme' ) ),
						'heading_case'   => array(
							'label'       => __( 'Heading letters', 'nrds-theme' ),
							'description' => __( 'Whether page, post, card and widget titles are shown in capitals.', 'nrds-theme' ),
						),
						'google_fonts'   => array(
							'label'       => __( 'Font loading', 'nrds-theme' ),
							'description' => __( 'Only the two fonts chosen above are loaded. Turning loading off avoids requests to Google; text then uses a similar font installed on the visitor\'s device.', 'nrds-theme' ),
						),
					),
				),
			);

		case 'blog':
			return array(
				array(
					__( 'Blog, archive and search lists', 'nrds-theme' ),
					'',
					array(
						'blog_layout'         => array( 'label' => __( 'Layout', 'nrds-theme' ) ),
						'blog_columns'        => array(
							'label'       => __( 'Columns', 'nrds-theme' ),
							'description' => __( 'For the grid layout. Tablets show at most 2 columns and phones 1.', 'nrds-theme' ),
						),
						'blog_thumbnails'     => array( 'label' => __( 'Featured images', 'nrds-theme' ) ),
						'blog_excerpt_length' => array( 'description' => __( 'How many words of each post the list shows, when the post has no hand-written excerpt.', 'nrds-theme' ) ),
						'blog_read_more'      => array( 'placeholder' => __( 'Read more', 'nrds-theme' ) ),
					),
				),
				array(
					__( 'Post details', 'nrds-theme' ),
					__( 'Shown under post titles in lists and on single posts.', 'nrds-theme' ),
					array(
						'meta_date'       => array( 'label' => __( 'Date', 'nrds-theme' ) ),
						'meta_author'     => array( 'label' => __( 'Author', 'nrds-theme' ) ),
						'meta_categories' => array( 'label' => __( 'Categories', 'nrds-theme' ) ),
					),
				),
				array(
					__( 'Single posts', 'nrds-theme' ),
					'',
					array(
						'single_tags'     => array( 'label' => __( 'Tags', 'nrds-theme' ) ),
						'single_post_nav' => array( 'label' => __( 'Previous / next post links', 'nrds-theme' ) ),
					),
				),
			);

		case 'post-header':
			$where = array(
				'post_header_image' => array( 'label' => __( 'Posts', 'nrds-theme' ) ),
				'page_header_image' => array( 'label' => __( 'Pages', 'nrds-theme' ) ),
			);
			// Full-width Elementor layouts have their own default (see inc/integrations/elementor.php).
			if ( function_exists( 'nrds_elementor_full_width_layout' ) ) {
				$where['elementor_page_header'] = array(
					'label'       => __( 'Elementor pages', 'nrds-theme' ),
					'description' => 'on' === nrds_setting( 'elementor_full_width' )
						? __( 'Pages and posts built with Elementor, shown full width, and pages using Elementor\'s "Elementor Full Width" template. The banner sits above the Elementor layout, full width, with the title over the page\'s featured image. Set the featured image in the page\'s Featured Image box (in Elementor: the gear icon → Featured Image). Pages on the "Elementor Canvas" template never show it.', 'nrds-theme' )
						: sprintf(
							/* translators: %s: Integrations tab link. */
							__( 'Applies only to pages using Elementor\'s "Elementor Full Width" template: other Elementor pages are set to show inside the theme layout on the <a href="%s">Integrations</a> tab, so they follow the Pages setting above.', 'nrds-theme' ),
							esc_url( admin_url( 'themes.php?page=nrds-theme-settings&tab=integrations' ) )
						),
				);
			}
			return array(
				array(
					__( 'Where it shows', 'nrds-theme' ),
					__( 'The post header is a banner with the title over an image at the top of a post or page. Each post and page can override these defaults in the "Header Image" box on its edit screen.', 'nrds-theme' ),
					$where + array(
						'post_header_default_image' => array(
							'background'  => $palette['--nrd-dark'],
							'description' => __( 'The banner uses, in order: the post\'s featured image, this image, then the header image from Customize → Header Image.', 'nrds-theme' ),
						),
						'post_header_fallback'      => array( 'label' => __( 'With no image at all', 'nrds-theme' ) ),
					),
				),
				array(
					__( 'Banner size and look', 'nrds-theme' ),
					'',
					array(
						'post_header_height'        => array(),
						'post_header_height_mobile' => array( 'description' => __( 'Screens up to 700px wide.', 'nrds-theme' ) ),
						'post_header_overlay'       => array( 'description' => __( 'A dark layer over the image so the title stays readable. 0% shows the image as it is.', 'nrds-theme' ) ),
						'post_header_position'      => array(
							'label'       => __( 'Image focus', 'nrds-theme' ),
							'description' => __( 'Which part of the image stays in view when the banner crops it.', 'nrds-theme' ),
						),
						'post_header_align'         => array( 'label' => __( 'Title alignment', 'nrds-theme' ) ),
						'post_header_valign'        => array( 'label' => __( 'Title position', 'nrds-theme' ) ),
						'post_header_meta'          => array(
							'label'       => __( 'Post details in the banner', 'nrds-theme' ),
							'description' => __( 'Date, author and categories under the title, as turned on in the Blog tab.', 'nrds-theme' ),
						),
					),
				),
				array(
					__( 'Header image size', 'nrds-theme' ),
					__( 'WordPress makes a copy of each uploaded image at this size, named "Post header", and the banner uses it. A size close to the banner keeps pages fast. Images uploaded before you change the size keep the old size until their thumbnails are regenerated, for example with the Regenerate Thumbnails plugin.', 'nrds-theme' ),
					array(
						'post_header_size_width'  => array(),
						'post_header_size_height' => array(),
						'post_header_size_crop'   => array( 'label' => __( 'Cropping', 'nrds-theme' ) ),
					),
				),
			);

		case 'login':
			return array(
				array(
					__( 'Login page', 'nrds-theme' ),
					__( 'The WordPress sign-in page, which also handles password resets. Members, staff and customers see it when they sign in.', 'nrds-theme' ),
					array(
						'login_style' => array(
							'label'       => __( 'Look', 'nrds-theme' ),
							'description' => sprintf(
								/* translators: %s: login page URL. */
								__( 'Branded uses the logo, colors, fonts and button style of the site. <a href="%s" target="_blank" rel="noopener">Open the login page</a> to see it (opens in a new tab).', 'nrds-theme' ),
								esc_url( wp_login_url() )
							),
						),
					),
				),
				array(
					__( 'Logo', 'nrds-theme' ),
					'',
					array(
						'login_logo'       => array( 'background' => $palette['--nrd-dark'] ),
						'login_logo_width' => array(),
					),
				),
				array(
					__( 'Background', 'nrds-theme' ),
					'',
					array(
						'login_background'       => array( 'label' => __( 'Background', 'nrds-theme' ) ),
						'login_background_image' => array( 'background' => $palette['--nrd-dark'] ),
						'login_overlay'          => array( 'description' => __( 'A dark layer over the background image so the form and links stay readable.', 'nrds-theme' ) ),
					),
				),
				array(
					__( 'Text', 'nrds-theme' ),
					'',
					array(
						'login_message'     => array( 'description' => __( 'Shown above the sign-in form, for example "Members: sign in to see your courses and bookings."', 'nrds-theme' ) ),
						'login_footer_text' => array( 'description' => __( 'Shown under the form, for example who to contact for help signing in.', 'nrds-theme' ) ),
					),
				),
			);
	}
	return array();
}

/**
 * Render a tab, or part of one, made of row sections.
 *
 * @param string $tab    Tab slug.
 * @param array  $values Saved values.
 */
function nrds_render_sections_tab( $tab, $values ) {
	foreach ( nrds_settings_sections( $tab ) as $section ) {
		echo '<h2>' . esc_html( $section[0] ) . '</h2>';
		if ( $section[1] ) {
			echo '<p>' . esc_html( $section[1] ) . '</p>';
		}
		nrds_render_rows( $section[2], $values );
	}
}

/**
 * Layout tab: site width, sidebars, buttons and extras.
 *
 * @param array $values Saved values.
 */
function nrds_render_layout_tab( $values ) {
	list( $min, $max, $default ) = nrds_content_width_range();

	$site_width = isset( $values['site_width'] ) ? $values['site_width'] : 'sized';
	$width      = isset( $values['content_width'] ) ? (int) $values['content_width'] : $default;
	$choices    = nrds_choice_fields();
	?>
	<h2><?php esc_html_e( 'Site width', 'nrds-theme' ); ?></h2>
	<table class="form-table" role="presentation">
		<tbody>
			<tr>
				<th scope="row"><?php esc_html_e( 'Layout', 'nrds-theme' ); ?></th>
				<td>
					<fieldset class="nrds-site-width">
						<legend class="screen-reader-text"><?php esc_html_e( 'Layout', 'nrds-theme' ); ?></legend>
						<?php foreach ( $choices['site_width'][0] as $value => $label ) : ?>
							<label>
								<input type="radio" name="nrds_theme_settings_options[site_width]" value="<?php echo esc_attr( $value ); ?>" <?php checked( $site_width, $value ); ?>>
								<?php echo esc_html( $label ); ?>
							</label><br>
						<?php endforeach; ?>
					</fieldset>
					<p class="description"><?php esc_html_e( 'Sized keeps the header, content and footer within the content width below. Full screen runs them across the whole window.', 'nrds-theme' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="nrds-content-width"><?php esc_html_e( 'Content width', 'nrds-theme' ); ?></label></th>
				<td>
					<input type="range" id="nrds-content-width" name="nrds_theme_settings_options[content_width]"
						min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" step="10"
						value="<?php echo esc_attr( $width ); ?>" <?php disabled( 'full', $site_width ); ?>>
					<output for="nrds-content-width" id="nrds-content-width-output"><?php echo esc_html( $width ); ?></output> px
					<p class="description"><?php esc_html_e( 'Maximum width of the site when the layout is Sized.', 'nrds-theme' ); ?></p>
				</td>
			</tr>
		</tbody>
	</table>

	<h2><?php esc_html_e( 'Sidebars', 'nrds-theme' ); ?></h2>
	<p><?php esc_html_e( 'Turn the left and right sidebars on or off for each kind of page.', 'nrds-theme' ); ?></p>
	<table class="form-table nrds-sidebar-table" role="presentation">
		<tbody>
		<?php foreach ( nrds_sidebar_contexts() as $context => $label ) : ?>
			<tr>
				<th scope="row"><?php echo esc_html( $label ); ?></th>
				<td>
					<fieldset>
						<legend class="screen-reader-text"><?php echo esc_html( $label ); ?></legend>
						<?php
						nrds_render_choice_field( $context . '_left_sidebar', $values, __( 'Left sidebar', 'nrds-theme' ) );
						nrds_render_choice_field( $context . '_right_sidebar', $values, __( 'Right sidebar', 'nrds-theme' ) );
						?>
					</fieldset>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	<p class="description">
		<?php
		$empty = array();
		foreach ( array_keys( nrds_sidebar_contexts() ) as $context ) {
			foreach ( nrds_sidebar_areas( $context ) as $area ) {
				if ( ! is_active_sidebar( $area ) && isset( $GLOBALS['wp_registered_sidebars'][ $area ] ) ) {
					$empty[ $area ] = $GLOBALS['wp_registered_sidebars'][ $area ]['name'];
				}
			}
		}
		esc_html_e( 'A sidebar only appears when its widget area has widgets.', 'nrds-theme' );
		if ( $empty ) {
			/* translators: %s: widget area names. */
			echo ' <strong>' . esc_html( sprintf( __( 'No widgets yet in: %s.', 'nrds-theme' ), implode( ', ', $empty ) ) ) . '</strong>';
		}
		echo ' <a href="' . esc_url( admin_url( 'widgets.php' ) ) . '">' . esc_html__( 'Manage widgets', 'nrds-theme' ) . '</a>.';
		echo ' ' . esc_html__( 'Single posts and pages can override this in the "Sidebars" box on their edit screen. The Full Width page template never shows sidebars.', 'nrds-theme' );
		?>
	</p>

	<?php nrds_render_sections_tab( 'layout', $values ); ?>
	<p class="description">
		<?php
		printf(
			/* translators: %s: Post Header tab link. */
			wp_kses_post( __( 'The header image banner on posts and pages is set on the <a href="%s">Post Header</a> tab.', 'nrds-theme' ) ),
			esc_url( admin_url( 'themes.php?page=nrds-theme-settings&tab=post-header' ) )
		);
		?>
	</p>
	<?php
}

/**
 * Text/background pairs checked for contrast on the Colors tab.
 *
 * @return array
 */
function nrds_contrast_pairs() {
	return array(
		array( __( 'Button text on primary', 'nrds-theme' ), 'color_light', 'color_primary' ),
		array( __( 'Text on page background', 'nrds-theme' ), 'color_dark', 'color_light' ),
		array( __( 'Links on page background', 'nrds-theme' ), 'color_primary', 'color_light' ),
		array( __( 'Footer text', 'nrds-theme' ), 'color_light', 'color_dark' ),
		array( __( 'Footer links on hover', 'nrds-theme' ), 'color_primary', 'color_dark' ),
		array( __( 'Text on secondary', 'nrds-theme' ), 'color_light', 'color_secondary' ),
	);
}

/**
 * Colors tab: color themes, the four palette colors, a live preview and
 * contrast checks.
 *
 * @param array $values Saved values.
 */
function nrds_render_colors_tab( $values ) {
	?>
	<p><?php esc_html_e( 'The palette has four colors. Pick a color theme to fill them in, then fine-tune any color. Leave a color blank to use the default. Nothing changes on the site until you save.', 'nrds-theme' ); ?></p>
	<div class="nrds-colors">
		<div class="nrds-colors__main">
			<div class="nrds-presets">
				<h2><?php esc_html_e( 'Color themes', 'nrds-theme' ); ?></h2>
				<div class="nrds-presets__list">
					<?php foreach ( nrds_color_presets() as $slug => $preset ) : ?>
						<button type="button" class="button nrds-preset" data-colors="<?php echo esc_attr( wp_json_encode( $preset[1] ) ); ?>">
							<span class="nrds-preset__swatches" aria-hidden="true">
								<?php foreach ( array_keys( nrds_color_fields() ) as $k ) : ?>
									<span style="background:<?php echo esc_attr( $preset[1][ $k ] ); ?>"></span>
								<?php endforeach; ?>
							</span>
							<?php echo esc_html( $preset[0] ); ?>
						</button>
					<?php endforeach; ?>
					<button type="button" class="button-link nrds-clear-colors"><?php esc_html_e( 'Clear all (use defaults)', 'nrds-theme' ); ?></button>
				</div>
			</div>

			<table class="form-table nrds-color-table" role="presentation">
				<tbody>
				<?php
				foreach ( nrds_color_fields() as $key => $field ) :
					$id      = 'nrds-' . str_replace( '_', '-', $key );
					$current = isset( $values[ $key ] ) ? $values[ $key ] : '';
					?>
					<tr>
						<th scope="row">
							<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field[0] ); ?></label>
							<p class="description"><?php echo esc_html( $field[3] ); ?></p>
						</th>
						<td>
							<input type="text" class="nrds-color-field" id="<?php echo esc_attr( $id ); ?>"
								name="nrds_theme_settings_options[<?php echo esc_attr( $key ); ?>]"
								value="<?php echo esc_attr( $current ); ?>"
								data-key="<?php echo esc_attr( $key ); ?>"
								data-var="<?php echo esc_attr( $field[2] ); ?>"
								data-default="<?php echo esc_attr( $field[1] ); ?>">
							<p class="nrds-inherit">
								<span class="nrds-swatch" style="background:<?php echo esc_attr( $field[1] ); ?>" aria-hidden="true"></span>
								<?php
								/* translators: %s: color hex. */
								echo esc_html( sprintf( __( 'Blank uses %s', 'nrds-theme' ), $field[1] ) );
								?>
							</p>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<aside class="nrds-colors__side" aria-label="<?php esc_attr_e( 'Preview', 'nrds-theme' ); ?>">
			<h2><?php esc_html_e( 'Preview', 'nrds-theme' ); ?></h2>
			<div class="nrds-preview">
				<div class="nrds-preview__bar"></div>
				<div class="nrds-preview__header">
					<span class="nrds-preview__logo"><b>N</b>ational <b>R</b>eadiness <b>D</b>efense</span>
					<span class="nrds-preview__nav"><span class="is-active"><?php esc_html_e( 'Home', 'nrds-theme' ); ?></span> <?php esc_html_e( 'Courses', 'nrds-theme' ); ?></span>
				</div>
				<div class="nrds-preview__body">
					<strong class="nrds-preview__title"><?php esc_html_e( 'Ready for anything', 'nrds-theme' ); ?></strong>
					<p><?php esc_html_e( 'Body text with a', 'nrds-theme' ); ?> <a href="#" onclick="return false;"><?php esc_html_e( 'link', 'nrds-theme' ); ?></a>.</p>
					<span class="nrds-preview__btns">
						<span class="nrds-preview__btn"><?php esc_html_e( 'Book a class', 'nrds-theme' ); ?></span>
						<span class="nrds-preview__btn nrds-preview__btn--secondary"><?php esc_html_e( 'Details', 'nrds-theme' ); ?></span>
					</span>
					<div class="nrds-preview__alt"><?php esc_html_e( 'Sidebar and alternate sections', 'nrds-theme' ); ?></div>
				</div>
				<div class="nrds-preview__footer">
					<span class="nrds-preview__heading"><?php esc_html_e( 'Explore', 'nrds-theme' ); ?></span>
					<span><?php esc_html_e( 'Footer link', 'nrds-theme' ); ?> · <span class="nrds-preview__hover"><?php esc_html_e( 'Hovered link', 'nrds-theme' ); ?></span></span>
				</div>
				<div class="nrds-preview__bottom">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?></div>
			</div>
			<h3><?php esc_html_e( 'Readability', 'nrds-theme' ); ?></h3>
			<ul class="nrds-contrast" data-pairs="<?php echo esc_attr( wp_json_encode( nrds_contrast_pairs() ) ); ?>"></ul>
		</aside>
	</div>
	<?php
}

/**
 * A Media Library image picker for one image setting.
 *
 * @param string $key        Setting key.
 * @param array  $values     Saved values.
 * @param string $background Preview background color, so the logo shows on
 *                           the kind of background it is meant for.
 */
function nrds_render_image_field( $key, $values, $background ) {
	$fields = nrds_image_fields();
	$id     = isset( $values[ $key ] ) ? absint( $values[ $key ] ) : 0;
	$url    = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
	$id     = $url ? $id : 0;
	?>
	<div class="nrds-image-field">
		<div class="nrds-image-field__preview" style="background-color:<?php echo esc_attr( $background ); ?>">
			<img src="<?php echo esc_url( $url ); ?>" alt=""<?php echo $url ? '' : ' hidden'; ?>>
			<span class="nrds-image-field__empty"<?php echo $url ? ' hidden' : ''; ?>><?php esc_html_e( 'No image chosen', 'nrds-theme' ); ?></span>
		</div>
		<input type="hidden" class="nrds-image-field__id" name="nrds_theme_settings_options[<?php echo esc_attr( $key ); ?>]" value="<?php echo $id ? esc_attr( $id ) : ''; ?>">
		<button type="button" class="button nrds-image-field__select" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: image setting, e.g. "Light version". */ __( 'Choose %s', 'nrds-theme' ), $fields[ $key ][0] ) ); ?>"><?php echo $id ? esc_html__( 'Replace', 'nrds-theme' ) : esc_html__( 'Choose image', 'nrds-theme' ); ?></button>
		<button type="button" class="button-link button-link-delete nrds-image-field__remove"<?php echo $id ? '' : ' hidden'; ?>><?php esc_html_e( 'Remove', 'nrds-theme' ); ?></button>
		<p class="description"><?php echo esc_html( $fields[ $key ][1] ); ?></p>
	</div>
	<?php
}

/**
 * Footer tab: brand column, social links, disclaimer and copyright.
 *
 * @param array $values Saved values.
 */
function nrds_render_footer_tab( $values ) {
	$text = nrds_text_fields();
	$get  = function ( $key ) use ( $values ) {
		return isset( $values[ $key ] ) ? $values[ $key ] : '';
	};
	?>
	<p>
		<?php
		printf(
			/* translators: 1: menus screen link, 2: widgets screen link. */
			wp_kses_post( __( 'The footer has four columns. Fill each one with a menu assigned to "Footer Column 1–4" in <a href="%1$s">Menus</a>, and/or widgets in the "Footer Column 1–4" areas in <a href="%2$s">Widgets</a> (text, images, buttons, contact details, any block). Empty columns are skipped. A "Footer Newsletter Band" widget area spans the top of the footer for a sign-up form, and the "Footer Bottom Bar" area sits next to the copyright line.', 'nrds-theme' ) ),
			esc_url( admin_url( 'nav-menus.php?action=locations' ) ),
			esc_url( admin_url( 'widgets.php' ) )
		);
		?>
	</p>

	<h2><?php esc_html_e( 'Brand column', 'nrds-theme' ); ?></h2>
	<table class="form-table" role="presentation">
		<tbody>
			<tr>
				<th scope="row"><?php esc_html_e( 'Logo, about text and social icons', 'nrds-theme' ); ?></th>
				<td>
					<?php nrds_render_choice_field( 'footer_brand', $values, __( 'Brand column', 'nrds-theme' ), false ); ?>
					<p class="description"><?php esc_html_e( 'Shown at the top of footer column 1.', 'nrds-theme' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="nrds-footer-logo"><?php esc_html_e( 'Footer logo', 'nrds-theme' ); ?></label></th>
				<td>
					<?php nrds_render_choice_field( 'footer_logo', $values, __( 'Footer logo', 'nrds-theme' ), false ); ?>
					<p class="description">
						<?php
						$palette = nrds_palette();
						$is_dark = nrds_is_dark_color( $palette['--nrd-dark'] );
						echo esc_html(
							$is_dark
								/* translators: %s: footer background color hex. */
								? sprintf( __( 'The footer background (%s, the palette\'s Dark color) is dark, so Automatic uses the light version.', 'nrds-theme' ), $palette['--nrd-dark'] )
								/* translators: %s: footer background color hex. */
								: sprintf( __( 'The footer background (%s, the palette\'s Dark color) is light, so Automatic uses the dark version.', 'nrds-theme' ), $palette['--nrd-dark'] )
						);
						echo ' ' . esc_html__( 'If the version used hasn\'t been uploaded, the footer shows the site logo (Appearance → Customize → Site Identity), or the site name when there is no logo. Off hides the logo but keeps the about text and social icons.', 'nrds-theme' );
						?>
					</p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Light version', 'nrds-theme' ); ?></th>
				<td><?php nrds_render_image_field( 'footer_logo_light', $values, $is_dark ? $palette['--nrd-dark'] : '#1a1a1a' ); ?></td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Dark version', 'nrds-theme' ); ?></th>
				<td><?php nrds_render_image_field( 'footer_logo_dark', $values, $is_dark ? '#ffffff' : $palette['--nrd-dark'] ); ?></td>
			</tr>
			<tr>
				<th scope="row"><label for="nrds-footer-about"><?php echo esc_html( $text['footer_about'][0] ); ?></label></th>
				<td><textarea id="nrds-footer-about" class="large-text" rows="3" name="nrds_theme_settings_options[footer_about]"><?php echo esc_textarea( $get( 'footer_about' ) ); ?></textarea></td>
			</tr>
		</tbody>
	</table>

	<h2><?php esc_html_e( 'Social links', 'nrds-theme' ); ?></h2>
	<p class="description"><?php esc_html_e( 'Icons appear in the brand column for every link you fill in.', 'nrds-theme' ); ?></p>
	<table class="form-table" role="presentation">
		<tbody>
		<?php
		foreach ( $text as $key => $field ) :
			if ( 0 !== strpos( $key, 'social_' ) ) {
				continue;
			}
			$id = 'nrds-' . str_replace( '_', '-', $key );
			?>
			<tr>
				<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field[0] ); ?></label></th>
				<td>
					<input type="<?php echo esc_attr( $field[2] ); ?>" id="<?php echo esc_attr( $id ); ?>" class="regular-text"
						name="nrds_theme_settings_options[<?php echo esc_attr( $key ); ?>]"
						value="<?php echo esc_attr( $get( $key ) ); ?>"
						placeholder="<?php echo 'email' === $field[2] ? 'info@example.com' : 'https://'; ?>">
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>

	<h2><?php esc_html_e( 'Below the columns', 'nrds-theme' ); ?></h2>
	<table class="form-table" role="presentation">
		<tbody>
			<tr>
				<th scope="row"><label for="nrds-footer-disclaimer"><?php echo esc_html( $text['footer_disclaimer'][0] ); ?></label></th>
				<td>
					<textarea id="nrds-footer-disclaimer" class="large-text" rows="3" name="nrds_theme_settings_options[footer_disclaimer]"><?php echo esc_textarea( $get( 'footer_disclaimer' ) ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Optional small print shown in its own band, for example a legal notice.', 'nrds-theme' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="nrds-footer-copyright"><?php echo esc_html( $text['footer_copyright'][0] ); ?></label></th>
				<td>
					<input type="text" id="nrds-footer-copyright" class="large-text" name="nrds_theme_settings_options[footer_copyright]" value="<?php echo esc_attr( $get( 'footer_copyright' ) ); ?>" placeholder="<?php echo esc_attr( nrds_default_copyright() ); ?>">
					<p class="description"><?php esc_html_e( 'Leave blank for the line shown in the box. {year} is replaced with the current year.', 'nrds-theme' ); ?></p>
				</td>
			</tr>
		</tbody>
	</table>
	<?php
}

/**
 * Appearance → Theme Settings.
 */
function nrds_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$tabs = array(
		'layout'       => __( 'Layout & Sidebars', 'nrds-theme' ),
		'header'       => __( 'Header', 'nrds-theme' ),
		'typography'   => __( 'Typography', 'nrds-theme' ),
		'colors'       => __( 'Colors', 'nrds-theme' ),
		'blog'         => __( 'Blog', 'nrds-theme' ),
		'post-header'  => __( 'Post Header', 'nrds-theme' ),
		'footer'       => __( 'Footer', 'nrds-theme' ),
		'login'        => __( 'Login Page', 'nrds-theme' ),
		'integrations' => __( 'Integrations', 'nrds-theme' ),
	);
	if ( function_exists( 'nrds_render_store_tab' ) ) {
		$tabs['store'] = __( 'Store', 'nrds-theme' );
	}
	$tab    = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'layout'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$tab    = array_key_exists( $tab, $tabs ) ? $tab : 'layout';
	$values = nrds_site_settings();
	?>
	<div class="wrap nrds-settings">
		<h1><?php esc_html_e( 'Theme Settings', 'nrds-theme' ); ?></h1>
		<?php settings_errors(); ?>

		<nav class="nav-tab-wrapper" aria-label="<?php esc_attr_e( 'Settings sections', 'nrds-theme' ); ?>">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<a href="<?php echo esc_url( admin_url( 'themes.php?page=nrds-theme-settings&tab=' . $slug ) ); ?>" class="nav-tab<?php echo $tab === $slug ? ' nav-tab-active' : ''; ?>"<?php echo $tab === $slug ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>

		<?php if ( 'store' === $tab ) : ?>
			<?php nrds_render_store_tab(); ?>
		<?php else : ?>
			<?php
			// novalidate: the browser would block saving over a number between the
			// arrow-key steps or a link such as /contact; saving clamps and cleans
			// every value instead (nrds_sanitize_settings()).
			?>
		<form method="post" action="options.php" novalidate>
			<?php
			settings_fields( 'nrds_theme_settings' );
			// Marks this save as one tab's fields, to merge with the other tabs' stored values.
			echo '<input type="hidden" name="nrds_theme_settings_options[_tab]" value="' . esc_attr( $tab ) . '">';

			if ( 'colors' === $tab ) {
				nrds_render_colors_tab( $values );
			} elseif ( 'footer' === $tab ) {
				nrds_render_footer_tab( $values );
			} elseif ( 'layout' === $tab ) {
				nrds_render_layout_tab( $values );
			} elseif ( 'integrations' === $tab ) {
				nrds_render_integrations_tab( $values );
			} else {
				nrds_render_sections_tab( $tab, $values );
			}
			submit_button();
			?>
		</form>
		<?php endif; ?>
	</div>
	<?php
}
