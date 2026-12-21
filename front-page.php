<?php
/**
 * Front page.
 *
 * Built from sections (Appearance → Theme Settings → Front Page): the hero
 * banner and the sections set up there, which can include the page's own
 * content. Otherwise the page shows its content without a title, so it can
 * start with a full-width hero built in the editor. When the front page shows
 * the latest posts, the blog template is used instead.
 *
 * @package NRDS
 */

if ( is_home() ) {
	get_template_part( 'index' );
	return;
}

get_header();

if ( nrds_fp_active() ) :
	?>
	<main id="main" class="site-main nrds-fp">
		<?php
		while ( have_posts() ) :
			the_post();
			nrds_fp_render();
		endwhile;
		?>
	</main>
	<?php
	get_footer();
	return;
endif;
?>
<main id="main" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'nrds-front' ); ?>>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer();
