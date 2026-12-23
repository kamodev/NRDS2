<?php
/**
 * Appearance → Theme Settings → Integrations.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin status, with an install or activate button when it is missing.
 *
 * @param string $slug Integration slug.
 */
function nrds_render_plugin_status( $slug ) {
	$integration = nrds_integrations()[ $slug ];
	$file        = $integration['plugin'];

	if ( nrds_integration_plugin_active( $slug ) ) {
		echo '<span class="nrds-status nrds-status--published">' . esc_html__( 'Plugin active', 'nrds-theme' ) . '</span>';
		return;
	}
	if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	if ( array_key_exists( $file, get_plugins() ) ) {
		echo '<span class="nrds-status">' . esc_html__( 'Installed, not active', 'nrds-theme' ) . '</span>';
		if ( current_user_can( 'activate_plugins' ) ) {
			$url = wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $file ) ), 'activate-plugin_' . $file );
			echo ' <a class="button button-small" href="' . esc_url( $url ) . '">' . esc_html__( 'Activate', 'nrds-theme' ) . '</a>';
		}
		return;
	}
	echo '<span class="nrds-status">' . esc_html__( 'Not installed', 'nrds-theme' ) . '</span>';
	if ( ! empty( $integration['url'] ) ) {
		echo ' <a class="button button-small" href="' . esc_url( $integration['url'] ) . '" target="_blank" rel="noopener">' . esc_html__( 'Download', 'nrds-theme' ) . '</a>';
		return;
	}
	if ( current_user_can( 'install_plugins' ) ) {
		$url = self_admin_url( 'plugin-install.php?tab=search&type=term&s=' . rawurlencode( $integration['search'] ) );
		echo ' <a class="button button-small" href="' . esc_url( $url ) . '">' . esc_html__( 'Install', 'nrds-theme' ) . '</a>';
	}
}

/**
 * Integrations tab: one card per integration with its switch and options.
 *
 * @param array $values Saved values.
 */
function nrds_render_integrations_tab( $values ) {
	echo '<p>' . esc_html__( 'The theme works with these plugins. Each integration can be switched off for the whole site; when it is off, or its plugin is not active, the theme leaves that plugin exactly as it would be with any other theme.', 'nrds-theme' ) . '</p>';
	echo '<div class="nrds-integrations">';
	foreach ( nrds_integrations() as $slug => $integration ) {
		$switch  = 'integration_' . $slug;
		$running = nrds_integration_enabled( $slug );
		?>
		<section class="nrds-integration<?php echo $running ? ' is-running' : ''; ?>" aria-labelledby="nrds-card-<?php echo esc_attr( $slug ); ?>">
			<header>
				<h2 id="nrds-card-<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $integration['name'] ); ?></h2>
				<?php nrds_render_plugin_status( $slug ); ?>
			</header>
			<p><?php echo esc_html( $integration['summary'] ); ?></p>
			<div class="nrds-integration__switch">
				<?php nrds_render_choice_field( $switch, $values, __( 'Theme integration', 'nrds-theme' ) ); ?>
				<span class="description">
					<?php
					if ( $running ) {
						esc_html_e( 'Running.', 'nrds-theme' );
					} elseif ( 'off' === nrds_setting( $switch ) ) {
						esc_html_e( 'Switched off: the theme leaves this plugin alone.', 'nrds-theme' );
					} else {
						esc_html_e( 'Starts working once the plugin is active.', 'nrds-theme' );
					}
					?>
				</span>
			</div>
			<?php foreach ( $integration['options'] as $key => $option ) : ?>
				<div class="nrds-integration__option">
					<?php nrds_render_choice_field( $key, $values, $option[0] ); ?>
					<?php if ( $option[1] ) : ?>
						<p class="description"><?php echo esc_html( $option[1] ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
			<?php
			/**
			 * Extra content for an integration's card (only while it runs).
			 *
			 * @param array $values Saved values.
			 */
			do_action( 'nrds_integration_panel_' . $slug, $values );
			?>
		</section>
		<?php
	}
	echo '</div>';
}
