<?php
/**
 * Site footer. Closes the content area opened in header.php after the
 * right sidebar.
 *
 * @package NRDS
 */

?>
		<?php get_sidebar( 'right' ); ?>
	</div><!-- #site-content -->

	<?php
	/**
	 * Lets an integration print its own footer instead, such as an Elementor
	 * Pro Theme Builder footer. Return true once a footer has been printed.
	 *
	 * @param bool $done Default false.
	 */
	if ( ! apply_filters( 'nrds_do_footer_location', false ) ) {
		get_template_part( 'template-parts/footer/' . ( nrds_is_minimal_header() ? 'minimal' : 'site-footer' ) );
	}
	?>
</div><!-- .site-container -->

<?php if ( 'show' === nrds_setting( 'back_to_top' ) ) : ?>
	<button type="button" class="nrds-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'nrds-theme' ); ?>" hidden><?php nrds_icon( 'up' ); ?></button>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
