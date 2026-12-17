<?php
/**
 * Minimal, distraction-free header: logo only, no menu, icons or top bar.
 * Used on checkout and funnel steps when chosen in Theme Settings →
 * Integrations.
 *
 * @package NRDS
 */

?>
<header id="masthead" class="nrd-header nrd-header--minimal">
	<div class="nrd-container nrd-header__inner">
		<div class="site-branding">
			<?php nrds_site_brand( 'p' ); ?>
		</div>
		<?php if ( function_exists( 'is_checkout' ) && is_checkout() ) : ?>
			<span class="nrd-header__secure"><?php nrds_icon( 'lock' ); ?><?php esc_html_e( 'Secure checkout', 'nrds-theme' ); ?></span>
		<?php endif; ?>
	</div>
</header>
