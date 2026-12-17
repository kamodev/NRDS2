<?php
/**
 * Single post.
 *
 * The title area is template-parts/post-header.php: a banner with the
 * title over the header image (Appearance → Theme Settings → Post Header,
 * and the post's own "Header Image" box), or the plain title.
 *
 * @package NRDS
 */

get_header();
?>
<main id="main" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();

		// Page-builder layouts and funnel steps render only their own content.
		if ( nrds_is_bare_content() ) {
			get_template_part( 'template-parts/content', 'bare' );
			continue;
		}
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<?php get_template_part( 'template-parts/post-header' ); ?>

			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'nrds-theme' ) . '">' . esc_html__( 'Pages:', 'nrds-theme' ),
						'after'  => '</nav>',
					)
				);
				?>
			</div>

			<footer class="entry-footer">
				<?php
				if ( 'show' === nrds_setting( 'single_tags' ) ) {
					the_tags( '<p class="entry-tags">' . esc_html__( 'Tags: ', 'nrds-theme' ), ', ', '</p>' );
				}
				?>
				<?php edit_post_link( __( 'Edit this post', 'nrds-theme' ), '<p class="edit-link">', '</p>' ); ?>
			</footer>
		</article>

		<?php
		if ( 'show' === nrds_setting( 'single_post_nav' ) ) {
			the_post_navigation(
				array(
					'prev_text' => '&larr; %title',
					'next_text' => '%title &rarr;',
				)
			);
		}

		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</main>
<?php
get_footer();
