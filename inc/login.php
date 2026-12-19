<?php
// Login page branding: show the site's Custom Logo (Appearance > Customize > Site Identity)
// in place of the WordPress logo. If no logo is set, the WordPress default is kept.

// Width of the login form; the logo is scaled to fit it
define('NRDS_LOGIN_LOGO_MAX_WIDTH', 320);

function nrds_login_logo() {
    $logo_id = get_theme_mod('custom_logo');
    if (!$logo_id) {
        return;
    }

    $logo = wp_get_attachment_image_src($logo_id, 'full');
    if (!$logo) {
        return;
    }

    list($url, $width, $height) = $logo;

    // Keep the logo's proportions; SVGs may report no size, so fall back to a 4:1 box
    if ($width > 0 && $height > 0) {
        $box_width  = min($width, NRDS_LOGIN_LOGO_MAX_WIDTH);
        $box_height = round($box_width * $height / $width);
    } else {
        $box_width  = NRDS_LOGIN_LOGO_MAX_WIDTH;
        $box_height = round(NRDS_LOGIN_LOGO_MAX_WIDTH / 4);
    }
    ?>
    <style>
        #login h1 a,
        .login h1 a {
            background-image: url('<?php echo esc_url($url); ?>');
            background-position: center;
            background-repeat: no-repeat;
            background-size: contain;
            height: <?php echo intval($box_height); ?>px;
            max-width: 100%;
            width: <?php echo intval($box_width); ?>px;
        }
    </style>
    <?php
}
add_action('login_enqueue_scripts', 'nrds_login_logo');

// Link the logo to this site instead of wordpress.org
function nrds_login_logo_url() {
    return home_url('/');
}
add_filter('login_headerurl', 'nrds_login_logo_url');

// Use the site name as the logo's link text (read by screen readers)
function nrds_login_logo_text() {
    return get_bloginfo('name');
}
add_filter('login_headertext', 'nrds_login_logo_text');
