<?php
/**
 * Applies tools/seo.json to a WordPress site: Yoast title, description, focus keyword, noindex and
 * share image per page, the default share image and the llms.txt page list. Then rebuilds llms.txt.
 *
 *   php tools/apply-seo.php --wp=D:/Users/Quokka/Desktop/Websites/botterverse/public --host=botterverse.debbie
 *   php apply-seo.php --wp=/home/btrvers/public_html --host=botterverse.com --json=/tmp/seo.json [--dry-run]
 *
 * Share images are theme files in btv-theme/assets/img/share, so they reach live with the theme.
 */

$opts = getopt('', ['wp:', 'host:', 'json::', 'dry-run']);
if (empty($opts['wp']) || empty($opts['host'])) {
    fwrite(STDERR, "Give --wp=PATH and --host=HOST\n");
    exit(2);
}
$btv_json = $opts['json'] ?? __DIR__ . '/seo.json';
$btv_dry = isset($opts['dry-run']);
$btv_data = json_decode(file_get_contents($btv_json), true);
if (!$btv_data) {
    fwrite(STDERR, "Cannot read $btv_json\n");
    exit(2);
}

define('WP_USE_THEMES', false);
$_SERVER['HTTP_HOST'] = $opts['host'];
require rtrim($opts['wp'], '/') . '/wp-load.php';

$say = function ($m) use ($btv_dry) { echo ($btv_dry ? '[dry run] ' : '') . $m . "\n"; };
$img = function ($file) {
    $path = get_template_directory() . '/assets/img/share/' . $file;
    return file_exists($path) ? set_url_scheme(get_template_directory_uri() . '/assets/img/share/' . $file, 'https') : null;
};
$set = function ($id, $key, $value) use ($btv_dry) {
    if ($btv_dry) return;
    if ($value === null || $value === '') delete_post_meta($id, $key);
    else update_post_meta($id, $key, $value);
};

// Pages
foreach ($btv_data['pages'] as $slug => $f) {
    $p = get_page_by_path($slug);
    if (!$p) { $say("$slug: page not found, skipped"); continue; }
    $done = [];
    if (isset($f['title'])) { $set($p->ID, '_yoast_wpseo_title', $f['title']); $done[] = 'title'; }
    if (isset($f['desc'])) { $set($p->ID, '_yoast_wpseo_metadesc', $f['desc']); $done[] = 'description (' . strlen($f['desc']) . ')'; }
    if (isset($f['kw'])) { $set($p->ID, '_yoast_wpseo_focuskw', $f['kw']); $done[] = 'keyword'; }
    if (!empty($f['noindex'])) { $set($p->ID, '_yoast_wpseo_meta-robots-noindex', '1'); $done[] = 'noindex'; }
    if (isset($f['image'])) {
        $url = $img($f['image']);
        if ($url) {
            $set($p->ID, '_yoast_wpseo_opengraph-image', $url);
            $set($p->ID, '_yoast_wpseo_twitter-image', $url);
            $done[] = 'image';
        } else {
            $done[] = 'image MISSING ' . $f['image'];
        }
    }
    $say("$slug (page {$p->ID}): " . implode(', ', $done));
}

// Default share image
if (!empty($btv_data['default_image'])) {
    $url = $img($btv_data['default_image']);
    if ($url) {
        if (!$btv_dry) {
            WPSEO_Options::set('og_default_image', $url);
            WPSEO_Options::set('og_default_image_id', '');
        }
        $say("default share image: $url");
    } else {
        $say('default share image MISSING ' . $btv_data['default_image']);
    }
}

// llms.txt page list
if (!empty($btv_data['llms'])) {
    $ids = function ($slug) { $p = get_page_by_path($slug); return $p ? (int) $p->ID : 0; };
    foreach ($btv_data['llms'] as $key => $value) {
        if (is_array($value)) $value = array_values(array_filter(array_map($ids, $value)));
        elseif ($key !== 'llms_txt_selection_mode') $value = $ids($value);
        if (!$btv_dry) WPSEO_Options::set($key, $value);
        $say("llms.txt $key = " . json_encode($value));
    }
    if (!$btv_dry) {
        // Turning the feature off and on makes Yoast rebuild the file now (its own option watcher does it).
        WPSEO_Options::set('enable_llms_txt', false);
        WPSEO_Options::set('enable_llms_txt', true);
        $fail = get_option('wpseo_llms_txt_file_failure');
        $say('llms.txt rebuilt' . ($fail ? " with failure: $fail" : ''));
    }
}
