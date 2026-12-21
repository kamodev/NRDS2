<?php
/**
 * Content without the theme's sidebars, post navigation or comments, and
 * without the title banner unless an integration turns it on:
 * page-builder layouts (Elementor) and funnel steps (FunnelKit).
 *
 * Layouts that set their own widths, such as Elementor's, run edge to edge.
 * Other content (for example a funnel step written in the block editor)
 * keeps a centered column so it doesn't touch the screen edges.
 *
 * @package NRDS
 */

/**
 * Filter whether this bare content runs edge to edge.
 *
 * @param bool $full_width Default false.
 * @param int  $post_id    Post ID.
 */
$nrds_full_width = (bool) apply_filters( 'nrds_bare_full_width', false, get_the_ID() );

/**
 * Lets an integration print the whole single view instead, such as an
 * Elementor Pro Theme Builder single template. Return true once printed.
 *
 * @param bool   $done     Default false.
 * @param string $location 'single'.
 */
if ( apply_filters( 'nrds_do_content_location', false, 'single' ) ) {
	return;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'nrds-bare' ); ?>>
	<?php
	// The header image banner, when an integration turns it on for this
	// layout (Theme Settings → Post Header → Elementor pages).
	if ( nrds_bare_post_header( get_the_ID() ) && nrds_post_header() ) {
		get_template_part( 'template-parts/post-header' );
	}
	?>
	<?php if ( $nrds_full_width ) : ?>
		<?php the_content(); ?>
	<?php else : ?>
		<div class="entry-content nrds-bare__content"><?php the_content(); ?></div>
	<?php endif; ?>
</article>
