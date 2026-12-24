<?php
function launchweb_enqueue_assets()
{
    // 1. Google Font
    wp_enqueue_style(
        'launchweb-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
        [],
        null
    );

    // 2. Main style.css (auto cache-busting)
    $style_path = get_stylesheet_directory() . '/style.css';
    $style_ver = file_exists($style_path) ? filemtime($style_path) : '1.0';
    wp_enqueue_style('launchweb-style', get_stylesheet_uri(), [], $style_ver);

}
add_action('wp_enqueue_scripts', 'launchweb_enqueue_assets');
// Sirf LocalWP par Gmail SSL certificate verify error fix karne ke liye
add_filter('wp_mail_smtp_custom_options', function ($phpmailer) {
    $phpmailer->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true,
        ),
    );
    return $phpmailer;
});
