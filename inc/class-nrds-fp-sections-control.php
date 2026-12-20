<?php
/**
 * Customizer control for the front page sections: the list of sections with
 * their fields and items. assets/js/customize-front-page.js copies what is
 * entered into the nrds_front_page[sections] setting.
 *
 * Loaded from nrds_fp_customize_register(), once WP_Customize_Control exists.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Front page sections editor.
 */
class NRDS_FP_Sections_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'nrds_fp_sections';

	/**
	 * The sections editor.
	 */
	public function render_content() {
		$types    = nrds_fp_section_types();
		$sections = array();
		$value    = $this->value();
		foreach ( is_array( $value ) ? $value : array() as $section ) {
			if ( isset( $section['type'], $types[ $section['type'] ] ) ) {
				$sections[] = nrds_fp_fill_section( $section );
			}
		}
		?>
		<div class="nrds-fp-builder">
			<div class="nrds-fp-sections">
				<?php
				foreach ( $sections as $index => $section ) {
					nrds_fp_admin_section( $section, (string) $index );
				}
				?>
			</div>
			<p class="nrds-fp-empty"<?php echo $sections ? ' hidden' : ''; ?>><?php esc_html_e( 'No sections yet.', 'nrds-theme' ); ?></p>

			<div class="nrds-fp-add">
				<label for="nrds-fp-add-type"><?php esc_html_e( 'Add a section', 'nrds-theme' ); ?></label>
				<select id="nrds-fp-add-type">
					<?php foreach ( $types as $type => $def ) : ?>
						<option value="<?php echo esc_attr( $type ); ?>"><?php echo esc_html( $def['label'] ); ?></option>
					<?php endforeach; ?>
				</select>
				<button type="button" class="button nrds-fp-add-section"><?php esc_html_e( 'Add section', 'nrds-theme' ); ?></button>
			</div>
		</div>
		<?php
	}
}
