<?php
/**
 * Minimal footer for checkout and funnel steps: copyright and the bottom bar
 * menu (policy links) only.
 *
 * @package NRDS
 */

?>
<footer id="colophon" class="site-footer nrds-footer nrds-footer--minimal">
	<div class="nrds-footer__bottom">
		<div class="nrds-footer__container">
			<p class="nrds-footer__copyright"><?php echo esc_html( nrds_copyright_text() ); ?></p>
			<?php
			wp_nav_menu(
				array(
					'theme_location'       => 'footer',
					'container'            => 'nav',
					'container_class'      => 'nrds-footer__legal-nav',
					'container_aria_label' => __( 'Footer', 'nrds-theme' ),
					'menu_class'           => 'nrds-footer__bottom-menu',
					'depth'                => 1,
					'fallback_cb'          => false,
				)
			);
			?>
		</div>
	</div>
</footer>
