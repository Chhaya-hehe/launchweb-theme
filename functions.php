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

    // 3. GSAP & ScrollTrigger (scroll animation engine)
    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', [], '3.12.5', true);
    wp_enqueue_script('gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', ['gsap'], '3.12.5', true);

    // 4. Custom 3D Scroll JS (main.js)
    $js_path = get_stylesheet_directory() . '/main.js';
    $js_ver = file_exists($js_path) ? filemtime($js_path) : '1.0';
    wp_enqueue_script('launchweb-main', get_template_directory_uri() . '/main.js', ['gsap', 'gsap-scrolltrigger'], $js_ver, true);
}
add_action('wp_enqueue_scripts', 'launchweb_enqueue_assets');
