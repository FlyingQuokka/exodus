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

/** The styles that exist: every file in assets/css/styles, as name => label (the label is the file's "Style:" line). */
function btv_style_list()
{
    $list = [];
    foreach (glob(get_template_directory() . '/assets/css/styles/*.css') ?: [] as $file) {
        $name = basename($file, '.css');
        $head = (string) file_get_contents($file, false, null, 0, 400);
        $label = preg_match('/Style:\s*([^.\n]+)/', $head, $m) ? trim($m[1]) : ucwords(str_replace('-', ' ', $name));
        $list[$name] = $label;
    }
    ksort($list);
    return $list;
}

/**
 * Appearance > Site Style: the owner chooses the style for the whole site and the emails.
 */
add_action('admin_init', function () {
    register_setting('btv_site_style', 'btv_style', [
        'type' => 'string',
        'default' => BTV_DEFAULT_STYLE,
        'sanitize_callback' => function ($value) {
            $value = sanitize_key((string) $value);
            return array_key_exists($value, btv_style_list()) ? $value : BTV_DEFAULT_STYLE;
        },
    ]);
});

add_action('admin_menu', function () {
    add_theme_page('Site Style', 'Site Style', 'manage_options', 'btv-site-style', function () {
        if (!current_user_can('manage_options')) {
            return;
        }
        $current = btv_style_name();
        $emailDir = WP_PLUGIN_DIR . '/btv-sync/templates/email-styles/';
        ?>
        <div class="wrap">
            <h1>Site Style</h1>
            <p>The style sets the look of every page and of the emails. Visitors see the one chosen here.</p>
            <form method="post" action="options.php">
                <?php settings_fields('btv_site_style'); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="btv_style">Style</label></th>
                        <td>
                            <select name="btv_style" id="btv_style">
                                <?php foreach (btv_style_list() as $name => $label) : ?>
                                    <option value="<?php echo esc_attr($name); ?>" <?php selected($current, $name); ?>><?php echo esc_html($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description">A new style appears here once its file is added to the theme's assets/css/styles folder.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Emails</th>
                        <td>
                            <?php foreach (btv_style_list() as $name => $label) :
                                $has = is_readable($emailDir . $name . '.css'); ?>
                                <p><?php echo esc_html($label); ?>: <?php echo $has ? 'has its own email style.' : 'no email style yet, so emails use ' . esc_html(btv_style_list()[BTV_DEFAULT_STYLE] ?? 'the default') . '.'; ?></p>
                            <?php endforeach; ?>
                            <p class="description">Emails already sent keep the look they had.</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button('Save Style'); ?>
            </form>
        </div>
        <?php
    });
});
