<?php
/**
 * Post header: the banner with the title over an image at the top of single
 * posts (and of pages, when turned on).
 *
 * Theme Settings → Post Header sets the defaults: whether it shows, the
 * default image, the banner height, darkening, text position and the size
 * WordPress crops header images to. Each post and page can override the
 * display, height and image focus in its "Header Image" box.
 *
 * The image comes from, in order: the post's featured image, the default
 * header image from Theme Settings, the custom header image (Appearance →
 * Customize → Header Image). With none of those, the banner shows in the
 * palette's Dark color, or the plain title if that is chosen instead.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the post header image size from Theme Settings → Post Header.
 *
 * WordPress makes this size when an image is uploaded, so images uploaded
 * before a size change keep their old crop until thumbnails are regenerated.
 */
function nrds_post_header_image_size() {
	add_image_size(
		'nrds-post-header',
		absint( nrds_setting( 'post_header_size_width' ) ),
		absint( nrds_setting( 'post_header_size_height' ) ),
		'crop' === nrds_setting( 'post_header_size_crop' )
	);
}
add_action( 'after_setup_theme', 'nrds_post_header_image_size', 11 );

/**
 * Name the size in the block editor's image size menu.
 *
 * @param array $sizes size => label.
 * @return array
 */
function nrds_post_header_size_name( $sizes ) {
	$sizes['nrds-post-header'] = __( 'Post header', 'nrds-theme' );
	return $sizes;
}
add_filter( 'image_size_names_choose', 'nrds_post_header_size_name' );

/**
 * Post types that get the post header, with the setting that turns it on.
 *
 * @return array post type => setting key
 */
function nrds_post_header_types() {
	return apply_filters(
		'nrds_post_header_types',
		array(
			'post' => 'post_header_image',
			'page' => 'page_header_image',
		)
	);
}

/**
 * Whether a post shows the banner when its "Header Image" box is left on
 * the theme default.
 *
 * @param WP_Post $post Post.
 * @return string 'show' or 'hide'.
 */
function nrds_post_header_default_display( $post ) {
	$types   = nrds_post_header_types();
	$display = isset( $types[ $post->post_type ] ) ? nrds_setting( $types[ $post->post_type ] ) : 'hide';
	if ( 'featured' === $display ) {
		$display = has_post_thumbnail( $post ) ? 'show' : 'hide';
	}

	/**
	 * Filter the default banner display for a post, for example for pages
	 * built with a page builder (see inc/integrations/elementor.php).
	 *
	 * @param string  $display 'show' or 'hide'.
	 * @param WP_Post $post    The post.
	 */
	return 'show' === apply_filters( 'nrds_post_header_display', $display, $post ) ? 'show' : 'hide';
}

/**
 * Whether bare content (a page-builder layout, see template-parts/content-bare.php)
 * prints the header banner above it. Off unless an integration turns it on.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function nrds_bare_post_header( $post_id ) {
	/**
	 * Filter whether bare content shows the header banner.
	 *
	 * @param bool $show    Default false.
	 * @param int  $post_id Post ID.
	 */
	return (bool) apply_filters( 'nrds_bare_post_header', false, $post_id );
}

/**
 * Everything needed to draw a post's header banner.
 *
 * @param int|WP_Post|null $post Post (defaults to the current one).
 * @return array|null Null when the post shows the plain title instead, else
 *                    { image: string URL or '', classes: string[], style: string }.
 */
function nrds_post_header( $post = null ) {
	$post  = get_post( $post );
	$types = nrds_post_header_types();
	if ( ! $post || ! isset( $types[ $post->post_type ] ) ) {
		return null;
	}

	// Display: the post's own choice, else the theme default for it.
	$display = get_post_meta( $post->ID, '_nrds_ph_display', true );
	if ( 'show' !== $display && 'hide' !== $display ) {
		$display = nrds_post_header_default_display( $post );
	}
	if ( 'show' !== $display ) {
		return null;
	}

	// Image: featured image, then the default header image, then the custom header.
	$image = '';
	foreach ( array( get_post_thumbnail_id( $post ), absint( nrds_setting( 'post_header_default_image' ) ) ) as $attachment_id ) {
		if ( $attachment_id && wp_attachment_is_image( $attachment_id ) ) {
			$image = (string) wp_get_attachment_image_url( $attachment_id, 'nrds-post-header' );
			break;
		}
	}
	if ( ! $image && get_header_image() ) {
		$image = get_header_image();
	}
	if ( ! $image && 'title' === nrds_setting( 'post_header_fallback' ) ) {
		return null;
	}

	$classes = array(
		'post-header-image',
		'is-align-' . nrds_setting( 'post_header_align' ),
		'is-valign-' . nrds_setting( 'post_header_valign' ),
	);
	if ( ! $image ) {
		$classes[] = 'post-header-image--plain';
	}

	// Inline overrides: the image, then this post's own height and focus.
	$style = array();
	if ( $image ) {
		$style[] = "background-image:url('" . esc_url( $image ) . "')";
	}
	foreach ( array(
		'_nrds_ph_height'        => array( '--nrds-ph-height', 'post_header_height' ),
		'_nrds_ph_height_mobile' => array( '--nrds-ph-height-mobile', 'post_header_height_mobile' ),
	) as $meta => $target ) {
		$value = get_post_meta( $post->ID, $meta, true );
		if ( is_numeric( $value ) && $value > 0 ) {
			$style[] = $target[0] . ':' . nrds_clamp_number( $target[1], $value ) . 'px';
		}
	}
	$position = get_post_meta( $post->ID, '_nrds_ph_position', true );
	if ( array_key_exists( $position, nrds_post_header_positions_field()[0] ) ) {
		$style[] = '--nrds-ph-position:center ' . $position;
	}

	/**
	 * Filter a post's header banner. Return null to show the plain title.
	 *
	 * @param array   $header { image, classes, style }.
	 * @param WP_Post $post   The post.
	 */
	return apply_filters(
		'nrds_post_header',
		array(
			'image'   => $image,
			'classes' => $classes,
			'style'   => implode( ';', $style ),
		),
		$post
	);
}

/**
 * Body class when the current post or page shows a header banner.
 *
 * @param array $classes Body classes.
 * @return array
 */
function nrds_post_header_body_class( $classes ) {
	// The front page and the Full Width template never show the banner, and
	// bare content only when an integration prints it.
	$post_id = get_queried_object_id();
	if ( nrds_is_bare_content() && ! nrds_bare_post_header( $post_id ) ) {
		return $classes;
	}
	if ( is_singular() && ! is_front_page() && ! is_page_template( 'page-full-width.php' ) && nrds_post_header( $post_id ) ) {
		$classes[] = 'has-post-header-image';
	}
	return $classes;
}
add_filter( 'body_class', 'nrds_post_header_body_class' );

/**
 * "Header Image" box on posts and pages.
 */
function nrds_add_post_header_meta_box() {
	add_meta_box( 'nrds-post-header', __( 'Header Image', 'nrds-theme' ), 'nrds_render_post_header_meta_box', array_keys( nrds_post_header_types() ), 'side', 'default' );
}
add_action( 'add_meta_boxes', 'nrds_add_post_header_meta_box' );

/**
 * Render the "Header Image" box.
 *
 * @param WP_Post $post Post being edited.
 */
function nrds_render_post_header_meta_box( $post ) {
	$default   = 'show' === nrds_post_header_default_display( $post ) ? __( 'show', 'nrds-theme' ) : __( 'hide', 'nrds-theme' );
	$display   = get_post_meta( $post->ID, '_nrds_ph_display', true );
	$height    = get_post_meta( $post->ID, '_nrds_ph_height', true );
	$height_m  = get_post_meta( $post->ID, '_nrds_ph_height_mobile', true );
	$position  = get_post_meta( $post->ID, '_nrds_ph_position', true );
	$numbers   = nrds_number_fields();
	$positions = nrds_post_header_positions_field()[0];

	wp_nonce_field( 'nrds_post_header_meta', 'nrds_post_header_nonce' );
	?>
	<p>
		<label for="nrds-ph-display"><strong><?php esc_html_e( 'Banner', 'nrds-theme' ); ?></strong></label>
		<select id="nrds-ph-display" name="nrds_ph_display" style="width:100%">
			<option value="" <?php selected( $display, '' ); ?>>
				<?php
				/* translators: %s: show or hide. */
				echo esc_html( sprintf( __( 'Theme default (%s)', 'nrds-theme' ), $default ) );
				?>
			</option>
			<option value="show" <?php selected( $display, 'show' ); ?>><?php esc_html_e( 'Show the header image banner', 'nrds-theme' ); ?></option>
			<option value="hide" <?php selected( $display, 'hide' ); ?>><?php esc_html_e( 'Plain title, no banner', 'nrds-theme' ); ?></option>
		</select>
	</p>
	<p class="description"><?php esc_html_e( 'The banner uses the featured image. Leave the boxes below blank to use the theme defaults.', 'nrds-theme' ); ?></p>
	<?php
	foreach ( array(
		'nrds_ph_height'        => array( $height, 'post_header_height' ),
		'nrds_ph_height_mobile' => array( $height_m, 'post_header_height_mobile' ),
	) as $name => $field ) :
		$def = $numbers[ $field[1] ];
		$id  = str_replace( '_', '-', $name );
		?>
		<p>
			<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $def[0] ); ?></label><br>
			<input type="number" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" class="small-text"
				min="<?php echo esc_attr( $def[2] ); ?>" max="<?php echo esc_attr( $def[3] ); ?>" step="<?php echo esc_attr( $def[4] ); ?>"
				value="<?php echo esc_attr( $field[0] ); ?>" placeholder="<?php echo esc_attr( nrds_setting( $field[1] ) ); ?>"> <?php echo esc_html( $def[5] ); ?>
		</p>
	<?php endforeach; ?>
	<p>
		<label for="nrds-ph-position"><?php esc_html_e( 'Image focus', 'nrds-theme' ); ?></label>
		<select id="nrds-ph-position" name="nrds_ph_position" style="width:100%">
			<option value="" <?php selected( $position, '' ); ?>>
				<?php
				/* translators: %s: default image focus, e.g. "Center". */
				echo esc_html( sprintf( __( 'Theme default (%s)', 'nrds-theme' ), $positions[ nrds_setting( 'post_header_position' ) ] ) );
				?>
			</option>
			<?php foreach ( $positions as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $position, $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php if ( current_user_can( 'edit_theme_options' ) ) : ?>
		<p class="description">
			<?php
			printf(
				/* translators: %s: settings page link. */
				wp_kses_post( __( 'Change the defaults in <a href="%s">Theme Settings</a>.', 'nrds-theme' ) ),
				esc_url( admin_url( 'themes.php?page=nrds-theme-settings&tab=post-header' ) )
			);
			?>
		</p>
	<?php endif; ?>
	<?php
}

/**
 * Save the "Header Image" box.
 *
 * @param int $post_id Post ID.
 */
function nrds_save_post_header_meta( $post_id ) {
	if ( ! isset( $_POST['nrds_post_header_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nrds_post_header_nonce'] ) ), 'nrds_post_header_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$display = isset( $_POST['nrds_ph_display'] ) ? sanitize_key( wp_unslash( $_POST['nrds_ph_display'] ) ) : '';
	$display = in_array( $display, array( 'show', 'hide' ), true ) ? $display : '';

	$position = isset( $_POST['nrds_ph_position'] ) ? sanitize_key( wp_unslash( $_POST['nrds_ph_position'] ) ) : '';
	$position = array_key_exists( $position, nrds_post_header_positions_field()[0] ) ? $position : '';

	$values = array(
		'_nrds_ph_display'  => $display,
		'_nrds_ph_position' => $position,
	);
	foreach ( array(
		'nrds_ph_height'        => 'post_header_height',
		'nrds_ph_height_mobile' => 'post_header_height_mobile',
	) as $field => $setting ) {
		$raw                    = isset( $_POST[ $field ] ) ? trim( sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) ) : '';
		$values[ '_' . $field ] = is_numeric( $raw ) && $raw > 0 ? nrds_clamp_number( $setting, $raw ) : '';
	}

	foreach ( $values as $meta => $value ) {
		if ( '' === $value ) {
			delete_post_meta( $post_id, $meta );
		} else {
			update_post_meta( $post_id, $meta, $value );
		}
	}
}
add_action( 'save_post', 'nrds_save_post_header_meta' );
