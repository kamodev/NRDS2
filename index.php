<?php
/**
 * Main template: the blog, archives and search results.
 *
 * @package NRDS
 */

get_header();
?>
<main id="main" class="site-main">
	<?php
	/**
	 * Lets an integration print the whole list instead, such as an Elementor
	 * Pro Theme Builder archive template. Return true once printed.
	 *
	 * @param bool   $done     Default false.
	 * @param string $location 'archive'.
	 */
	if ( ! apply_filters( 'nrds_do_content_location', false, 'archive' ) ) :
		$nrds_heading = nrds_archive_heading();
		nrds_page_header( $nrds_heading['title'], $nrds_heading['description'] );
		?>

		<?php if ( have_posts() ) : ?>
			<div class="<?php echo esc_attr( nrds_posts_classes() ); ?>">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', get_post_type() );
				endwhile;
				?>
			</div>
			<?php nrds_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	<?php endif; ?>
</main>
<?php
get_footer();
