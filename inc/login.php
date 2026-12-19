<?php
// Login page branding, managed in Appearance > Theme Settings > Logo & Login Page.
// Shows the Login Page Logo, or the site's Custom Logo if none is set, in place of the
// WordPress logo. If neither is set, or the logo is turned off, the WordPress default is kept.

// Width of the login form; the logo is never shown wider than this
define('NRDS_LOGIN_LOGO_MAX_WIDTH', 320);

// The attachment ID of the logo to show on the login page, or 0 for the WordPress default
function nrds_login_logo_id() {
    $options = get_option('nrds_theme_settings_options');
    if (isset($options['login_logo_enabled']) && !$options['login_logo_enabled']) {
        return 0;
    }
    if (!empty($options['login_logo'])) {
        return intval($options['login_logo']);
    }
    return intval(get_theme_mod('custom_logo'));
}

function nrds_login_styles() {
    $options    = get_option('nrds_theme_settings_options');
    $background = !empty($options['login_background']) ? sanitize_hex_color($options['login_background']) : '';
    $logo_id    = nrds_login_logo_id();
    $logo       = $logo_id ? wp_get_attachment_image_src($logo_id, 'full') : false;

    if (!$background && !$logo) {
        return;
    }

    if ($logo) {
        list($url, $width, $height) = $logo;

        $max_width = !empty($options['login_logo_width']) ? intval($options['login_logo_width']) : NRDS_LOGIN_LOGO_MAX_WIDTH;
        $max_width = max(80, min(NRDS_LOGIN_LOGO_MAX_WIDTH, $max_width));

        // Keep the logo's proportions; SVGs may report no size, so fall back to a 4:1 box
        if ($width > 0 && $height > 0) {
            $box_width  = min($width, $max_width);
            $box_height = round($box_width * $height / $width);
        } else {
            $box_width  = $max_width;
            $box_height = round($max_width / 4);
        }
    }
    ?>
    <style>
        <?php if ($background) : ?>
        body.login {
            background-color: <?php echo esc_html($background); ?>;
        }
        <?php endif; ?>
        <?php if ($logo) : ?>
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
        <?php endif; ?>
    </style>
    <?php
}
add_action('login_enqueue_scripts', 'nrds_login_styles');

// Link the logo to this site instead of wordpress.org (only when showing this site's logo)
function nrds_login_logo_url($url) {
    return nrds_login_logo_id() ? home_url('/') : $url;
}
add_filter('login_headerurl', 'nrds_login_logo_url');

// Use the site name as the logo's link text (read by screen readers)
function nrds_login_logo_text($text) {
    return nrds_login_logo_id() ? get_bloginfo('name') : $text;
}
add_filter('login_headertext', 'nrds_login_logo_text');
