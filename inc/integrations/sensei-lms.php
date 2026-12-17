<?php
/**
 * Sensei LMS integration.
 *
 * Hides two Sensei course notices that don't fit how NRDS runs courses; each
 * can be shown again in Theme Settings → Integrations → Sensei LMS.
 *
 * Loaded by inc/integrations/integrations.php only when Sensei LMS is active
 * and the integration is switched on.
 *
 * @package NRDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Apply the Sensei settings once the theme's settings can be read.
 */
function nrds_sensei_setup() {
	if ( 'hide' === nrds_setting( 'sensei_hide_no_lessons' ) ) {
		add_filter( 'gettext', 'nrds_hide_sensei_no_lessons_message', 20, 3 );
	}

	// "Please contact the course administrator to sign up for this course."
	// Sensei adds it at priority 20, so the same priority is needed to remove it.
	if ( 'hide' === nrds_setting( 'sensei_hide_self_enrollment' ) ) {
		remove_action( 'sensei_single_course_content_inside_before', array( 'Sensei_Course', 'self_enrollment_not_allowed_message' ), 20 );
	}
}
add_action( 'after_setup_theme', 'nrds_sensei_setup', 20 );

/**
 * Hide Sensei's "There are no published lessons in this course yet." notice
 * on courses that have no published lessons.
 *
 * @param string $translated_text Translated text.
 * @param string $text            Original text.
 * @param string $domain          Text domain.
 * @return string
 */
function nrds_hide_sensei_no_lessons_message( $translated_text, $text, $domain ) {
	if ( 'sensei-lms' === $domain && 'There are no published lessons in this course yet.' === $text ) {
		return ''; // An empty string instead of the notice.
	}
	return $translated_text;
}
