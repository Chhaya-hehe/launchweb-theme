<?php
/**
 * Plugin Name: LaunchWeb Voice Greeter
 * Description: Adds a configurable waving character and voice greeting shortcode.
 * Version: 1.0.0
 * Author: LaunchWeb Digital
 * Text Domain: lw-voice-greeter
 */

if (!defined('ABSPATH')) {
    exit;
}

const LW_GREETER_OPTION = 'lw_greeter_settings';

function lw_greeter_defaults()
{
    return [
        'image_url' => 'http://launchweb.local/wp-content/uploads/2026/12/Gemini_Generated_Image_27086e87904987fc.png',
        'greeting_text' => 'Hello, welcome to LaunchWeb!',
        'audio_url' => '',
        'voice_pitch' => 1.1,
        'voice_rate' => 1.0,
    ];
}

function lw_greeter_get_settings()
{
    return wp_parse_args(get_option(LW_GREETER_OPTION, []), lw_greeter_defaults());
}

function lw_greeter_sanitize_settings($input)
{
    $input = is_array($input) ? $input : [];
    $defaults = lw_greeter_defaults();
    $pitch = isset($input['voice_pitch']) ? (float) $input['voice_pitch'] : $defaults['voice_pitch'];
    $rate = isset($input['voice_rate']) ? (float) $input['voice_rate'] : $defaults['voice_rate'];

    return [
        'image_url' => esc_url_raw($input['image_url'] ?? $defaults['image_url']),
        'greeting_text' => sanitize_text_field($input['greeting_text'] ?? $defaults['greeting_text']),
        'audio_url' => esc_url_raw($input['audio_url'] ?? ''),
        'voice_pitch' => min(2.0, max(0.5, $pitch)),
        'voice_rate' => min(2.0, max(0.5, $rate)),
    ];
}

function lw_greeter_register_settings()
{
    register_setting('lw_greeter_settings_group', LW_GREETER_OPTION, [
        'type' => 'array',
        'sanitize_callback' => 'lw_greeter_sanitize_settings',
        'default' => lw_greeter_defaults(),
    ]);

    add_settings_section(
        'lw_greeter_main',
        'Greeting settings',
        '__return_false',
        'lw-voice-greeter'
    );

    $fields = [
        'image_url' => ['Character Image / GIF / WebP URL', 'url'],
        'greeting_text' => ['Greeting Text', 'text'],
        'audio_url' => ['Optional Custom MP3 Audio URL', 'url'],
        'voice_pitch' => ['Voice Pitch (0.5–2.0)', 'number'],
        'voice_rate' => ['Voice Speed / Rate (0.5–2.0)', 'number'],
    ];

    foreach ($fields as $key => [$label, $type]) {
        add_settings_field(
            'lw_greeter_' . $key,
            $label,
            'lw_greeter_render_field',
            'lw-voice-greeter',
            'lw_greeter_main',
            ['key' => $key, 'type' => $type]
        );
    }
}
add_action('admin_init', 'lw_greeter_register_settings');

function lw_greeter_render_field($args)
{
    $settings = lw_greeter_get_settings();
    $key = $args['key'];
    $type = $args['type'];
    $name = LW_GREETER_OPTION . '[' . $key . ']';
    $value = $settings[$key] ?? '';
    $attributes = '';

    if ($type === 'number') {
        $attributes = ' min="0.5" max="2.0" step="0.1"';
    }

    printf(
        '<input class="regular-text" id="%1$s" name="%2$s" type="%3$s" value="%4$s"%5$s>',
        esc_attr('lw_greeter_' . $key),
        esc_attr($name),
        esc_attr($type),
        esc_attr($value),
        $attributes
    );

    if ($key === 'audio_url') {
        echo '<p class="description">Leave blank to use the browser voice greeting.</p>';
    }
}

function lw_greeter_admin_menu()
{
    add_menu_page(
        'LaunchWeb Voice Greeter',
        'LW Greeter',
        'manage_options',
        'lw-voice-greeter',
        'lw_greeter_render_settings_page',
        'dashicons-microphone',
        59
    );
}
add_action('admin_menu', 'lw_greeter_admin_menu');

function lw_greeter_render_settings_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1>LaunchWeb Voice Greeter</h1>
        <p>Set the character image and greeting used by the <code>[lw_greeter]</code> shortcode.</p>
        <form action="options.php" method="post">
            <?php
            settings_fields('lw_greeter_settings_group');
            do_settings_sections('lw-voice-greeter');
            submit_button('Save Greeter Settings');
            ?>
        </form>
    </div>
    <?php
}

function lw_greeter_enqueue_assets()
{
    static $loaded = false;
    if ($loaded) {
        return;
    }
    $loaded = true;

    wp_register_style('lw-voice-greeter', false, [], '1.0.0');
    wp_enqueue_style('lw-voice-greeter');
    wp_add_inline_style('lw-voice-greeter', '
        .lw-hero-character-wrap{width:min(100%,520px);display:flex;align-items:center;justify-content:center;margin-inline:auto;cursor:pointer;outline-offset:8px}
        .lw-hero-character-img{max-width:100%;height:auto;display:block;transform-origin:70% 80%;animation:lwWaveIntro 1.4s ease-in-out 2}
        .lw-hero-character-img.is-waving{animation:lwWaveIntro 1.2s ease-in-out 2}
        @keyframes lwWaveIntro{0%,100%{transform:rotate(0deg)}25%{transform:rotate(6deg) translateY(-6px)}50%{transform:rotate(-4deg) translateY(-4px)}75%{transform:rotate(4deg) translateY(-6px)}}
        @media(prefers-reduced-motion:reduce){.lw-hero-character-img,.lw-hero-character-img.is-waving{animation:none!important}}
    ');

    wp_register_script('lw-voice-greeter', false, [], '1.0.0', true);
    wp_enqueue_script('lw-voice-greeter');
    wp_add_inline_script('lw-voice-greeter', '
        (() => {
            "use strict";
            const playedKey = "lw_greeter_played";
            const boxes = Array.from(document.querySelectorAll(".lw-hero-character-wrap"));
            if (!boxes.length) return;
            let fallbackActive = false;

            const hasPlayed = () => {
                try { return window.sessionStorage.getItem(playedKey) === "1"; }
                catch (error) { return false; }
            };
            const markPlayed = () => {
                try { window.sessionStorage.setItem(playedKey, "1"); }
                catch (error) { /* Greeting still works without storage. */ }
            };
            const removeFallback = () => {
                if (!fallbackActive) return;
                window.removeEventListener("click", onFirstInteraction);
                window.removeEventListener("touchstart", onFirstInteraction);
                fallbackActive = false;
            };
            const speak = (box, replay = false) => {
                if (!replay && hasPlayed()) return false;
                const text = box.dataset.greeting || "Hello, welcome to LaunchWeb!";
                const audioUrl = box.dataset.audio || "";
                if (audioUrl) {
                    const audio = new Audio(audioUrl);
                    const playback = audio.play();
                    if (playback && typeof playback.then === "function") {
                        playback.then(() => { markPlayed(); removeFallback(); }).catch(() => {});
                    } else {
                        markPlayed();
                        removeFallback();
                    }
                    return true;
                }
                if (!("speechSynthesis" in window) || !("SpeechSynthesisUtterance" in window)) return false;
                window.speechSynthesis.cancel();
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.pitch = Number(box.dataset.pitch || 1.1);
                utterance.rate = Number(box.dataset.rate || 1.0);
                utterance.onstart = () => { markPlayed(); removeFallback(); };
                window.speechSynthesis.speak(utterance);
                return true;
            };
            function onFirstInteraction() {
                removeFallback();
                const box = boxes[0];
                if (box) speak(box);
            }
            const replay = (box) => {
                removeFallback();
                const image = box.querySelector(".lw-hero-character-img");
                if (image) {
                    image.classList.remove("is-waving");
                    void image.offsetWidth;
                    image.classList.add("is-waving");
                }
                speak(box, true);
            };
            boxes.forEach((box) => {
                box.addEventListener("click", () => replay(box));
                box.addEventListener("keydown", (event) => {
                    if (event.key === "Enter" || event.key === " ") {
                        event.preventDefault();
                        replay(box);
                    }
                });
            });
            const start = () => {
                if (hasPlayed()) return;
                const attempted = speak(boxes[0]);
                if (!attempted || hasPlayed()) return;
                fallbackActive = true;
                window.addEventListener("click", onFirstInteraction, { once: true });
                window.addEventListener("touchstart", onFirstInteraction, { once: true, passive: true });
            };
            if (document.readyState === "complete") start();
            else window.addEventListener("load", start, { once: true });
        })();
    ');
}
add_action('wp_enqueue_scripts', 'lw_greeter_enqueue_assets');

function lw_greeter_shortcode()
{
    $settings = lw_greeter_get_settings();
    $image_url = $settings['image_url'] ?: lw_greeter_defaults()['image_url'];
    lw_greeter_enqueue_assets();

    return sprintf(
        '<div class="lw-hero-character-wrap" role="button" tabindex="0" aria-label="Replay welcome greeting" data-greeting="%1$s" data-audio="%2$s" data-pitch="%3$s" data-rate="%4$s"><img src="%5$s" alt="LaunchWeb Welcome Character" class="lw-hero-character-img"></div>',
        esc_attr($settings['greeting_text']),
        esc_url($settings['audio_url']),
        esc_attr($settings['voice_pitch']),
        esc_attr($settings['voice_rate']),
        esc_url($image_url)
    );
}
add_shortcode('lw_greeter', 'lw_greeter_shortcode');
