<?php
/**
 * Plugin Name: IW speed – third-party scripts (.eu)
 * Description: reCAPTCHA v3 (Divi) loads on first user interaction; Site Kit "Sign in with Google" only on account/checkout pages.
 * Version: 2026-12-05
 */
if (!defined('ABSPATH')) exit;

/* 1) Divi reCAPTCHA v3 api.js (~350 KB): park it, load on first interaction.
 * Divi recaptcha.js only checks window.grecaptcha at submit time (interaction()),
 * so forms keep working once the user has touched the page. */
add_filter('script_loader_tag', function ($tag, $handle, $src) {
    if (is_admin() || $handle !== 'et-recaptcha-v3') return $tag;
    return '<script type="text/plain" id="et-recaptcha-v3-js" data-iw-delay-src="' . esc_url($src) . '"></script>' . "\n";
}, 99, 3);

add_action('wp_footer', function () {
    if (is_admin()) return;
    ?>
<script id="iw-delay-loader">(function(){var d=false,ev=['pointerdown','keydown','touchstart','scroll','focusin','mousemove','wheel'];function go(){if(d)return;d=true;ev.forEach(function(e){removeEventListener(e,go,{passive:true});});document.querySelectorAll('script[data-iw-delay-src]').forEach(function(o){var s=document.createElement('script');s.src=o.getAttribute('data-iw-delay-src');s.async=true;document.head.appendChild(s);});}ev.forEach(function(e){addEventListener(e,go,{passive:true});});})();</script>
    <?php
}, 1000);

/* 2) Site Kit "Sign in with Google": its footer output loads accounts.google.com/gsi/client
 * synchronously on every page. Keep it only where a customer can actually sign in. */
add_action('wp', function () {
    if (is_admin()) return;
    if (function_exists('is_account_page') && (is_account_page() || is_checkout())) return;
    global $wp_filter;
    foreach (array('wp_footer', 'wp_head', 'wp_enqueue_scripts', 'wp_print_footer_scripts') as $hook) {
        if (empty($wp_filter[$hook])) continue;
        foreach ($wp_filter[$hook]->callbacks as $prio => $cbs) {
            foreach ($cbs as $cb) {
                $f = $cb['function'];
                $obj = null;
                if (is_array($f) && is_object($f[0])) {
                    $obj = $f[0];
                } elseif ($f instanceof Closure) {
                    try { $obj = (new ReflectionFunction($f))->getClosureThis(); } catch (Throwable $e) { $obj = null; }
                }
                if (is_object($obj) && stripos(get_class($obj), 'Sign_In_With_Google') !== false) {
                    remove_action($hook, $f, $prio);
                }
            }
        }
    }
}, 99);
