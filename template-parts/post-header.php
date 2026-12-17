<?php
/**
 * Title area of a single post or page: the header image banner when it
 * applies (see inc/post-header.php), otherwise the plain title.
 *
 * @package NRDS
 */

$nrds_ph        = nrds_post_header();
$nrds_post_meta = 'post' === get_post_type() && nrds_has_post_meta();
?>
<?php if ( $nrds_ph ) : ?>
	<header class="<?php echo esc_attr( implode( ' ', $nrds_ph['classes'] ) ); ?>"<?php echo $nrds_ph['style'] ? ' style="' . esc_attr( $nrds_ph['style'] ) . '"' : ''; ?>>
		<div class="post-header-overlay">
			<h1 class="post-title entry-title"><?php the_title(); ?></h1>
			<?php if ( $nrds_post_meta && 'show' === nrds_setting( 'post_header_meta' ) ) : ?>
				<div class="post-meta"><?php nrds_posted_on(); ?></div>
			<?php endif; ?>
		</div>
	</header>
<?php else : ?>
	<header class="entry-header">
		<h1 class="post-title entry-title"><?php the_title(); ?></h1>
		<?php if ( $nrds_post_meta ) : ?>
			<div class="post-meta entry-meta"><?php nrds_posted_on(); ?></div>
		<?php endif; ?>
	</header>
<?php endif; ?>
