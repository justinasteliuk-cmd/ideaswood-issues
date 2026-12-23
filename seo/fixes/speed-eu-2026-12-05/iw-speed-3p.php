<?php
/**
 * Plugin Name: IW speed – third-party scripts (.eu)
 * Description: reCAPTCHA v3 (Divi) and the WooCommerce Blocks filter stack load on first user interaction; Site Kit "Sign in with Google" only on account/checkout pages.
 * Version: 2026-12-05b
 */
if (!defined('ABSPATH')) exit;

/* 1) Scripts parked until the first user interaction (pointer, key, scroll, focus):
 *  a) Divi reCAPTCHA v3 api.js (~350 KB). Divi recaptcha.js checks window.grecaptcha only at
 *     submit time (interaction()), so forms still get a token once the user has touched the page.
 *  b) WooCommerce Blocks filter stack (React, wp-data, lodash, wc blocks: ~2 MB raw) used by the
 *     category sidebar filters. Only handles that no non-parked script depends on are parked
 *     (fixpoint over the dependency graph), and never on cart/checkout/account pages.
 * Parked tags are printed as type="text/plain" (LiteSpeed leaves them alone) and executed in
 * document order by the loader below. */
function iw_delay_lib_handles() {
    return array('react', 'react-dom', 'react-jsx-runtime', 'lodash', 'wc-sanitize',
        'wp-deprecated', 'wp-dom', 'wp-escape-html', 'wp-element', 'wp-is-shallow-equal', 'wp-keycodes',
        'wp-priority-queue', 'wp-compose', 'wp-private-apis', 'wp-redux-routine', 'wp-data', 'wp-data-controls',
        'wp-html-entities', 'wp-notices', 'wp-dom-ready', 'wp-a11y', 'wp-primitives', 'wp-warning', 'wp-style-engine');
}

function iw_delay_set() {
    static $set = null;
    if ($set !== null) return $set;
    $set = array();
    if (is_admin() || is_customize_preview()) return $set;
    if (function_exists('is_cart') && (is_cart() || is_checkout() || is_account_page())) return $set;
    global $wp_scripts;
    if (!($wp_scripts instanceof WP_Scripts)) return $set;
    $all = array();
    $walk = function ($h) use (&$walk, &$all, $wp_scripts) {
        if (isset($all[$h]) || !isset($wp_scripts->registered[$h])) return;
        $all[$h] = true;
        foreach ((array) $wp_scripts->registered[$h]->deps as $d) $walk($d);
    };
    foreach ((array) $wp_scripts->queue as $h) $walk($h);
    $lib = iw_delay_lib_handles();
    foreach (array_keys($all) as $h) {
        if (in_array($h, (array) $wp_scripts->done, true)) continue;
        $src = (string) $wp_scripts->registered[$h]->src;
        if (strpos($src, '/woocommerce/assets/client/blocks/') !== false || in_array($h, $lib, true)) $set[$h] = true;
    }
    do {
        $changed = false;
        foreach (array_keys($all) as $h) {
            if (isset($set[$h])) continue;
            foreach ((array) $wp_scripts->registered[$h]->deps as $d) {
                if (isset($set[$d])) { unset($set[$d]); $changed = true; }
            }
        }
    } while ($changed);
    return $set;
}

/* Decide once, right before footer scripts are printed (the queue is final by then). */
add_action('wp_print_footer_scripts', function () { iw_delay_set(); }, 1);

function iw_park_tag($tag) {
    return preg_replace_callback('#<script\b([^>]*)>#i', function ($m) {
        if (preg_match('#\ssrc=(["\'])(.*?)\1#i', $m[1], $s)) {
            return '<script type="text/plain" data-iw-delay-src="' . esc_attr(html_entity_decode($s[2])) . '">';
        }
        return '<script type="text/plain" data-iw-delay-inline="1">';
    }, $tag);
}

add_filter('script_loader_tag', function ($tag, $handle, $src) {
    if (is_admin()) return $tag;
    if ($handle === 'et-recaptcha-v3') return iw_park_tag($tag);
    if (did_action('wp_print_footer_scripts')) {
        $set = iw_delay_set();
        if (isset($set[$handle])) return iw_park_tag($tag);
    }
    return $tag;
}, 99, 3);

add_action('wp_footer', function () {
    if (is_admin()) return;
    ?>
<script id="iw-delay-loader">(function(){var d=false,ev=['pointerdown','keydown','touchstart','scroll','focusin','mousemove','wheel'];function run(l,i){if(i>=l.length){document.dispatchEvent(new Event('iw-delayed-loaded'));return;}var o=l[i],s=document.createElement('script');if(o.hasAttribute('data-iw-delay-src')){s.src=o.getAttribute('data-iw-delay-src');s.async=false;s.onload=s.onerror=function(){run(l,i+1);};document.body.appendChild(s);}else{s.text=o.textContent;document.body.appendChild(s);run(l,i+1);}}function go(){if(d)return;d=true;ev.forEach(function(e){removeEventListener(e,go,{passive:true});});run(document.querySelectorAll('script[data-iw-delay-src],script[data-iw-delay-inline]'),0);}ev.forEach(function(e){addEventListener(e,go,{passive:true});});})();</script>
    <?php
}, 1000);

/* 2) Site Kit "Sign in with Google": its footer output loads accounts.google.com/gsi/client
 * synchronously on every page. Keep it only where a customer can actually sign in.
 * The tag is registered on template_redirect (register_tag), so unhook before that. */
add_action('wp', function () {
    if (is_admin()) return;
    if (function_exists('is_account_page') && (is_account_page() || is_checkout())) return;
    global $wp_filter;
    foreach (array('template_redirect', 'wp_footer', 'wp_head', 'wp_enqueue_scripts', 'wp_print_footer_scripts') as $hook) {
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

/* 3) /shop/ had no H1 (Divi hides the WooCommerce archive title and the shop has no Theme Builder body). */
add_action('woocommerce_before_shop_loop', function () {
    if (function_exists('is_shop') && is_shop() && !is_paged()) {
        echo '<h1 class="iw-shop-h1" style="font-size:32px;margin:0 0 16px">Wooden Garden Buildings: All Products</h1>';
    }
}, 5);

/* 4) Product rich result: Rank Math outputs no brand (Google Merchant listings warning). Our own brand only. */
add_filter('rank_math/snippet/rich_snippet_product_entity', function ($entity) {
    if (empty($entity['brand'])) {
        $entity['brand'] = array('@type' => 'Brand', 'name' => 'IdeasWood');
    }
    return $entity;
});
