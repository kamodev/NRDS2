<?php
/**
 * Template helpers.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the current post or page renders only its own content: no title
 * banner, sidebars, post navigation or comments. Integrations turn this on
 * for page-builder layouts (Elementor) and funnel steps (FunnelKit).
 *
 * @return bool
 */
function nrds_is_bare_content() {
	/**
	 * Filter whether the current singular view renders bare content.
	 *
	 * @param bool $bare Default false.
	 */
	return is_singular() && (bool) apply_filters( 'nrds_bare_content', false );
}

/**
 * Whether to use the minimal, distraction-free header and footer (logo and
 * copyright only). Integrations turn this on for checkout and funnel steps.
 *
 * @return bool
 */
function nrds_is_minimal_header() {
	/**
	 * Filter whether to use the minimal header and footer.
	 *
	 * @param bool $minimal Default false.
	 */
	return (bool) apply_filters( 'nrds_minimal_header', false );
}

/**
 * Body classes for bare content and the minimal header.
 *
 * @param array $classes Body classes.
 * @return array
 */
function nrds_bare_body_class( $classes ) {
	if ( nrds_is_bare_content() ) {
		$classes[] = 'nrds-bare-page';
	}
	if ( nrds_is_minimal_header() ) {
		$classes[] = 'nrds-minimal-header';
	}
	return $classes;
}
add_filter( 'body_class', 'nrds_bare_body_class' );

/**
 * Site logo, or the site title when no logo is set.
 *
 * @param string $title_tag Tag for the site title text (h1 on the front page, p elsewhere).
 */
function nrds_site_brand( $title_tag = 'p' ) {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$title_tag = in_array( $title_tag, array( 'h1', 'p', 'span' ), true ) ? $title_tag : 'p';
	printf(
		'<%1$s class="site-title"><a href="%2$s" rel="home">%3$s</a></%1$s>',
		$title_tag, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- allowlisted above.
		esc_url( home_url( '/' ) ),
		esc_html( get_bloginfo( 'name' ) )
	);
}

/**
 * Footer logo that applies, after resolving "Automatic" and fallbacks.
 *
 * Automatic picks the light version on a dark footer and the dark version on
 * a light one (the footer background is the palette's Dark color). When the
 * chosen version hasn't been uploaded, the site logo is used, then the site
 * name as text.
 *
 * @return array { mode: 'image'|'title'|'none', id: int attachment ID for 'image' }
 */
function nrds_footer_logo_choice() {
	$mode = nrds_setting( 'footer_logo' );

	if ( 'none' === $mode || 'title' === $mode ) {
		return array(
			'mode' => $mode,
			'id'   => 0,
		);
	}
	if ( 'auto' === $mode ) {
		$palette = nrds_palette();
		$mode    = nrds_is_dark_color( $palette['--nrd-dark'] ) ? 'light' : 'dark';
	}

	$id = 0;
	if ( 'light' === $mode || 'dark' === $mode ) {
		$id = absint( nrds_setting( 'footer_logo_' . $mode ) );
	}
	if ( ! $id || ! wp_attachment_is_image( $id ) ) {
		$id = has_custom_logo() ? absint( get_theme_mod( 'custom_logo' ) ) : 0;
	}

	return $id ? array(
		'mode' => 'image',
		'id'   => $id,
	) : array(
		'mode' => 'title',
		'id'   => 0,
	);
}

/**
 * Footer logo, the site name as text, or nothing (Theme Settings → Footer).
 */
function nrds_footer_logo() {
	$logo = nrds_footer_logo_choice();

	if ( 'image' === $logo['mode'] ) {
		printf(
			'<a href="%1$s" class="custom-logo-link nrds-footer__logo" rel="home">%2$s</a>',
			esc_url( home_url( '/' ) ),
			wp_get_attachment_image(
				$logo['id'],
				'full',
				false,
				array(
					'class' => 'custom-logo',
					'alt'   => get_bloginfo( 'name', 'display' ),
				)
			)
		);
	} elseif ( 'title' === $logo['mode'] ) {
		printf( '<p class="site-title"><a href="%1$s" rel="home">%2$s</a></p>', esc_url( home_url( '/' ) ), esc_html( get_bloginfo( 'name' ) ) );
	}
}

/**
 * Whether the footer brand block is turned on and has something to show
 * (a logo or site name, the about text, or a social link).
 *
 * @return bool
 */
function nrds_footer_brand_has_content() {
	if ( 'show' !== nrds_setting( 'footer_brand' ) ) {
		return false;
	}
	if ( 'none' !== nrds_footer_logo_choice()['mode'] || nrds_setting( 'footer_about' ) ) {
		return true;
	}
	foreach ( array( 'facebook', 'instagram', 'x', 'youtube', 'linkedin', 'email' ) as $network ) {
		if ( nrds_setting( 'social_' . $network ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Whether any post detail (date, author, categories) is turned on in
 * Theme Settings → Blog.
 *
 * @return bool
 */
function nrds_has_post_meta() {
	foreach ( array( 'meta_date', 'meta_author', 'meta_categories' ) as $key ) {
		if ( 'show' === nrds_setting( $key ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Date, author and categories for a post, as turned on in Theme Settings → Blog.
 */
function nrds_posted_on() {
	$date   = 'show' === nrds_setting( 'meta_date' ) ? '<time datetime="' . esc_attr( get_the_date( DATE_W3C ) ) . '">' . esc_html( get_the_date() ) . '</time>' : '';
	$author = 'show' === nrds_setting( 'meta_author' ) && get_the_author() ? '<a href="' . esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a>' : '';

	if ( $date && $author ) {
		/* translators: 1: date, 2: author link. */
		printf( wp_kses_post( __( 'Posted on %1$s by %2$s', 'nrds-theme' ) ), $date, $author ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	} elseif ( $date ) {
		/* translators: %s: date. */
		printf( wp_kses_post( __( 'Posted on %s', 'nrds-theme' ) ), $date ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	} elseif ( $author ) {
		/* translators: %s: author link. */
		printf( wp_kses_post( __( 'By %s', 'nrds-theme' ) ), $author ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}

	$cats = 'show' === nrds_setting( 'meta_categories' ) && 'post' === get_post_type() ? get_the_category_list( ', ' ) : '';
	if ( $cats ) {
		echo ( $date || $author ? ' &middot; ' : '' ) . wp_kses_post( $cats );
	}
}

/**
 * Title and description for the blog, archives and search results.
 *
 * @return array { title: string, description: string (HTML) }
 */
function nrds_archive_heading() {
	if ( is_search() ) {
		return array(
			/* translators: %s: search query. */
			'title'       => sprintf( __( 'Search results for: %s', 'nrds-theme' ), get_search_query() ),
			'description' => '',
		);
	}
	if ( is_archive() ) {
		return array(
			'title'       => wp_strip_all_tags( get_the_archive_title() ),
			'description' => get_the_archive_description(),
		);
	}
	if ( is_home() && ! is_front_page() && get_option( 'page_for_posts' ) ) {
		return array(
			'title'       => get_the_title( get_option( 'page_for_posts' ) ),
			'description' => '',
		);
	}
	return array(
		'title'       => __( 'Latest posts', 'nrds-theme' ),
		'description' => '',
	);
}

/**
 * Page title block.
 *
 * @param string $title       Title (plain text).
 * @param string $description Optional description (HTML allowed).
 */
function nrds_page_header( $title, $description = '' ) {
	?>
	<header class="page-header">
		<h1 class="page-title"><?php echo esc_html( $title ); ?></h1>
		<?php if ( $description ) : ?>
			<div class="page-description"><?php echo wp_kses_post( wpautop( $description ) ); ?></div>
		<?php endif; ?>
	</header>
	<?php
}

/**
 * Classes for the post list wrapper, from Theme Settings → Blog.
 *
 * @return string
 */
function nrds_posts_classes() {
	$classes = array( 'nrds-posts' );
	if ( 'list' === nrds_setting( 'blog_layout' ) ) {
		$classes[] = 'nrds-posts--list';
	} elseif ( 'auto' !== nrds_setting( 'blog_columns' ) ) {
		$classes[] = 'nrds-posts--cols-' . absint( nrds_setting( 'blog_columns' ) );
	}
	return implode( ' ', $classes );
}

/**
 * Numbered pagination for post lists.
 */
function nrds_pagination() {
	the_posts_pagination(
		array(
			'class'     => 'nrds-pagination',
			'mid_size'  => 1,
			'prev_text' => '&larr;<span class="screen-reader-text">' . esc_html__( 'Previous', 'nrds-theme' ) . '</span>',
			'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Next', 'nrds-theme' ) . '</span>&rarr;',
		)
	);
}

/**
 * Social icon links from Theme Settings → Footer.
 */
function nrds_social_links() {
	$networks = array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'x'         => 'X',
		'youtube'   => 'YouTube',
		'linkedin'  => 'LinkedIn',
		'email'     => __( 'Email', 'nrds-theme' ),
	);
	$links    = array();
	foreach ( $networks as $network => $label ) {
		$value = nrds_setting( 'social_' . $network );
		if ( ! $value ) {
			continue;
		}
		$links[] = sprintf(
			'<a href="%1$s"%2$s><span class="screen-reader-text">%3$s</span>%4$s</a>',
			'email' === $network ? 'mailto:' . antispambot( sanitize_email( $value ) ) : esc_url( $value ),
			'email' === $network ? '' : ' target="_blank" rel="noopener"',
			esc_html( $label ),
			nrds_get_icon( $network )
		);
	}
	if ( $links ) {
		echo '<div class="nrds-social">' . implode( '', $links ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
}

/**
 * Copyright line used when none is set.
 *
 * @return string
 */
function nrds_default_copyright() {
	/* translators: 1: year, 2: site name. */
	return sprintf( __( '© %1$s %2$s. All rights reserved.', 'nrds-theme' ), gmdate( 'Y' ), get_bloginfo( 'name' ) );
}

/**
 * Copyright line from Theme Settings → Footer, with {year} filled in.
 *
 * @return string Plain text.
 */
function nrds_copyright_text() {
	$text = nrds_setting( 'footer_copyright' );
	return $text ? str_replace( '{year}', gmdate( 'Y' ), $text ) : nrds_default_copyright();
}

/**
 * Footer columns that have something to show.
 *
 * A column shows when it has a menu in its "Footer Column N" location,
 * widgets in its "Footer Column N" area, or a callback on the
 * nrds_footer_column_N action. Column 1 also shows the brand block when it
 * is turned on in Theme Settings → Footer and has something to show.
 *
 * @return array column number => { brand, menu_location, sidebar_id, action }
 */
function nrds_footer_columns() {
	$columns = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$column = array(
			'brand'         => 1 === $i && nrds_footer_brand_has_content(),
			'menu_location' => 'footer-column-' . $i,
			'sidebar_id'    => 'footer-widget-' . $i,
			'action'        => 'nrds_footer_column_' . $i,
		);
		if ( $column['brand'] || has_nav_menu( $column['menu_location'] ) || is_active_sidebar( $column['sidebar_id'] ) || has_action( $column['action'] ) ) {
			$columns[ $i ] = $column;
		}
	}
	return $columns;
}
