<?php
defined('ABSPATH') || exit;
define('SUNSEED_THEME_VER', '1.0.0');

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_image_size('card', 520, 520, false);
});

// CSS order is fixed: tokens -> base -> chrome -> components -> pages. The parent stylesheet is not loaded
// because this theme renders its own header/footer and templates; GeneratePress stays as the update channel.
add_action('wp_enqueue_scripts', function () {
    $u = get_stylesheet_directory_uri() . '/assets/';
    wp_dequeue_style('generate-style'); wp_dequeue_style('generate-main');
    $prev = [];
    foreach (['tokens', 'base', 'chrome', 'components', 'pages'] as $f) {
        wp_enqueue_style("sunseed-$f", $u . "css/$f.css", $prev, SUNSEED_THEME_VER);
        $prev = ["sunseed-$f"];
    }
    wp_enqueue_script('sunseed-site', $u . 'js/site.js', [], SUNSEED_THEME_VER, ['strategy' => 'defer', 'in_footer' => true]);
    // Remove block library CSS on pages that do not use blocks (products, taxonomy, home).
    if (!is_singular(['post', 'page'])) { wp_dequeue_style('wp-block-library'); wp_dequeue_style('global-styles'); wp_dequeue_style('classic-theme-styles'); }
}, 20);

add_action('wp_head', function () {
    foreach (['plus-jakarta-sans-latin-var', 'fraunces-600-latin'] as $font) {
        echo '<link rel="preload" href="' . esc_url(get_stylesheet_directory_uri() . "/assets/fonts/$font.woff2") . '" as="font" type="font/woff2" crossorigin>' . "\n";
    }
    echo '<link rel="icon" href="' . esc_url(get_stylesheet_directory_uri() . '/assets/media/favicon.png') . '" type="image/png">' . "\n";
    echo '<meta name="theme-color" content="#FAF7F2">' . "\n";
}, 1);

// Remove emoji scripts (performance).
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

/** Site-level presentation data in template-parts/data/{name}.php */
function sunseed_data(string $name) {
    static $cache = [];
    return $cache[$name] ??= require get_stylesheet_directory() . "/template-parts/data/$name.php";
}

/** Render a template part with args (thin wrapper). */
function sunseed_part(string $slug, array $args = []) { get_template_part("template-parts/$slug", null, $args); }

/** Image tag for an attachment with sizes, lazy by default. */
function sunseed_img(int $id, string $size = 'large', array $attr = []) {
    if (!$id) return '';
    return wp_get_attachment_image($id, $size, false, array_merge(['loading' => 'lazy', 'decoding' => 'async'], $attr));
}

// ACF Local JSON lives in this theme (acf-json/). ACF loads it automatically; keep field names stable.
add_filter('acf/settings/save_json', fn() => get_stylesheet_directory() . '/acf-json');
