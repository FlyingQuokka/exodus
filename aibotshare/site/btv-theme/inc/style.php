<?php
/**
 * The look of the site. A style is one file in assets/css/styles/ named after the style, such as nightshift.css.
 * pleasant-pink.css is the default and holds every style variable. It always loads first.
 * The chosen style loads after the other stylesheets, so it can change variables and add its own rules.
 * The name is set on the html tag as data-style and the files scope their rules to it.
 *
 * The site owner chooses the style with the option btv_style. Visitors cannot change it.
 * An unknown or missing name falls back to the default.
 */

if (!defined('ABSPATH')) {
    exit;
}

const BTV_DEFAULT_STYLE = 'pleasant-pink';

/** The chosen style name, or the default when it is unset or the file is missing. */
function btv_style_name()
{
    $name = preg_replace('/[^a-z0-9-]/', '', strtolower((string) get_option('btv_style', BTV_DEFAULT_STYLE)));
    if ($name === '' || !is_readable(get_template_directory() . '/assets/css/styles/' . $name . '.css')) {
        return BTV_DEFAULT_STYLE;
    }
    return $name;
}

/** Print data-style on the html tag of the site and the login screens. No script and no flash. */
add_filter('language_attributes', function ($output) {
    if (is_admin()) {
        return $output;
    }
    return $output . ' data-style="' . esc_attr(btv_style_name()) . '"';
});

/** The default style loads before every theme stylesheet. */
function btv_enqueue_default_style()
{
    $rel = 'css/styles/' . BTV_DEFAULT_STYLE . '.css';
    wp_enqueue_style('btv-style', btv_asset($rel), [], btv_asset_version($rel));
}

/** The chosen style loads after the other stylesheets. Nothing extra loads for the default. */
function btv_enqueue_active_style($after = [])
{
    $name = btv_style_name();
    if ($name === BTV_DEFAULT_STYLE) {
        return;
    }
    $rel = 'css/styles/' . $name . '.css';
    wp_enqueue_style('btv-style-active', btv_asset($rel), array_merge(['btv-style'], $after), btv_asset_version($rel));
}

add_action('wp_enqueue_scripts', 'btv_enqueue_default_style', 5);
add_action('wp_enqueue_scripts', function () {
    btv_enqueue_active_style(['btv-theme']);
}, 110);

add_action('login_enqueue_scripts', function () {
    btv_enqueue_default_style();
    btv_enqueue_active_style();
}, 5);
