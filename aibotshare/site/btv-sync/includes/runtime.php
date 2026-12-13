<?php
/**
 * Runs on every request. It holds: the email codes ({{domain}} and {{cpn_dateend_CODE}} and {{deal_block_NAME}}), the Botterverse email design
 * template, the branding of FluentCart emails and the buy button route (/?btv_add=ID). The coupon-on-a-link code (?cpn=CODE) was removed on 18 November 2026: the app applies it in btv_checkout_guard.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * The base domain of this site with any www. removed. It is the value of the {{domain}} token.
 */
function btv_base_domain()
{
    $host = wp_parse_url(home_url(), PHP_URL_HOST);
    return preg_replace('/^www\./', '', (string) $host);
}

/**
 * The end date of a FluentCart coupon, read from the coupon so nobody types it into an email or a page.
 * Copy writes {{cpn_dateend_COUPONCODE}}, for example {{cpn_dateend_founder50}}, and any coupon can be used the same way.
 * The coupon end date is saved as a UTC time that stands for the end of a day in US Eastern time, so five hours come off before the date is read.
 * Returns the date as "1st December". When the coupon is missing or has no end date it returns "a date to be confirmed", so a sentence such as "closes on {{cpn_dateend_founder50}}" still reads well.
 */
if (!function_exists('btv_coupon_date_end')) {
    function btv_coupon_date_end($code)
    {
        static $cache = [];
        $key = strtolower((string) $code);
        if (isset($cache[$key])) {
            return $cache[$key];
        }
        global $wpdb;
        $cache[$key] = 'a date to be confirmed';
        $end = $wpdb->get_var($wpdb->prepare("SELECT end_date FROM {$wpdb->prefix}fct_coupons WHERE LOWER(code) = %s AND status = 'active' LIMIT 1", $key));
        if ($end && strpos((string) $end, '0000') !== 0) {
            $time = strtotime($end . ' UTC');
            if ($time) {
                $cache[$key] = gmdate('jS F', $time - 5 * HOUR_IN_SECONDS);
            }
        }
        return $cache[$key];
    }
}

/** Replace every {{cpn_dateend_CODE}} in a string. */
if (!function_exists('btv_replace_coupon_dates')) {
    function btv_replace_coupon_dates($text)
    {
        if (!is_string($text) || strpos($text, '{{cpn_dateend_') === false) {
            return $text;
        }
        return preg_replace_callback('/\{\{cpn_dateend_([A-Za-z0-9_-]+)\}\}/', function ($m) {
            return btv_coupon_date_end($m[1]);
        }, $text);
    }
}

/**
 * FluentCRM only parses codes written group.key. It hands any other code to this filter.
 */
add_filter('fluentcrm_smartcode_fallback', function ($code, $subscriber = null) {
    if ($code === '{{domain}}') {
        return btv_base_domain();
    }
    if (strpos($code, '{{cpn_dateend_') === 0) {
        return btv_replace_coupon_dates($code);
    }
    return $code;
}, 10, 2);

/**
 * Add the Botterverse design template to the list FluentCRM offers.
 */
add_filter('fluent_crm/email_design_templates', function ($templates) {
    $templates['botterverse'] = [
        'id'            => 'botterverse',
        'label'         => 'Botterverse',
        'image'         => '',
        'config'        => [],
        'use_gutenberg' => false,
        'template_type' => 'raw_text_box',
        'template_info' => '<h3>Botterverse</h3><p>The branded wrapper. Write the body only. The logo and footer are added.</p>',
    ];
    return $templates;
});

/**
 * Email styles. Each style has one fixed CSS file in templates/email-styles/ named after the site style
 * (the option btv_style). Email apps do not read CSS variables, so the file holds plain values.
 * A style with no email file uses pleasant-pink.css. When an email is sent, the file goes into the
 * layout's {{style_css}} block and its rules are also written inline, so apps that drop <style> keep the look.
 */
function btv_email_style_file()
{
    $dir = BTV_SYNC_DIR . '/templates/email-styles/';
    $name = preg_replace('/[^a-z0-9-]/', '', strtolower((string) get_option('btv_style', 'pleasant-pink')));
    return ($name !== '' && is_readable($dir . $name . '.css')) ? $dir . $name . '.css' : $dir . 'pleasant-pink.css';
}

/**
 * The logo for the email header. A style can have its own logo next to its CSS file (for example
 * nightshift-logo.png, a light logo for a dark header). Otherwise the logo chosen in the media library is used.
 * PNG only: most email apps do not show SVG.
 */
function btv_email_logo_url()
{
    $own = substr(btv_email_style_file(), 0, -4) . '-logo.png';
    if (is_readable($own)) {
        return set_url_scheme(plugins_url('btv-sync/templates/email-styles/' . basename($own)), 'https');
    }
    $logo = wp_get_attachment_url((int) get_option('btv_email_logo_id'));
    return $logo ? $logo : 'https://' . btv_base_domain() . '/wp-content/uploads/btv-logo-transparent.png';
}

/** The named colours of the email style (its .bv-c-* rules). */
function btv_email_palette()
{
    static $palette = null;
    if ($palette === null) {
        $palette = [];
        $css = (string) @file_get_contents(btv_email_style_file());
        if (preg_match_all('/\.bv-c-([a-z0-9-]+)\s*\{\s*color:\s*(#[0-9a-fA-F]{3,8})\s*;?\s*\}/', $css, $m, PREG_SET_ORDER)) {
            foreach ($m as $row) {
                $palette[$row[1]] = $row[2];
            }
        }
    }
    return $palette;
}

function btv_email_colour($name)
{
    $palette = btv_email_palette();
    return isset($palette[$name]) ? $palette[$name] : '#000000';
}

/** Fill the style into a whole email, then write its rules inline on each element. */
function btv_email_finish($html)
{
    // Comments are for people editing the file, so they stay out of the email.
    $css = preg_replace('~/\*.*?\*/~s', '', (string) @file_get_contents(btv_email_style_file()));
    $html = str_replace('{{style_css}}', trim($css), $html);
    $html = preg_replace_callback('/\{\{c\.([a-z0-9-]+)\}\}/', function ($m) {
        return btv_email_colour($m[1]);
    }, $html);
    return btv_email_inline($html);
}

/**
 * Write the CSS of the <style> blocks inline, using the inliner FluentCRM ships. The <style> blocks stay for the
 * apps that read them (dark mode and phone sizes). Without the inliner the email still has its <style> blocks.
 */
function btv_email_inline($html)
{
    $class = '\FluentEmogrifier\Vendor\TijsVerkoyen\CssToInlineStyles\CssToInlineStyles';
    if (!class_exists($class)) {
        $autoload = WP_PLUGIN_DIR . '/fluent-crm/app/Services/Libs/Emogrifier/scoped-vendor/autoload.php';
        if (is_readable($autoload)) {
            require_once $autoload;
        }
    }
    if (!class_exists($class) || !preg_match_all('/<style[^>]*>(.*?)<\/style>/si', $html, $m)) {
        return $html;
    }
    // Smart codes such as {{contact.first_name}} and ##crm.unsubscribe_url## must come through untouched.
    $tokens = [];
    $html = preg_replace_callback('/\{\{[^{}]*\}\}|##[^#\s"<>]+##/', function ($t) use (&$tokens) {
        $key = 'btvtoken' . count($tokens) . 'x';
        $tokens[$key] = $t[0];
        return $key;
    }, $html);
    try {
        $out = (new $class())->convert($html, implode("\n", $m[1]));
    } catch (\Throwable $e) {
        $out = $html;
    }
    return strtr($out, $tokens);
}

/**
 * Wrap the email body in the branded HTML. The filter name ends with the template key.
 */
add_filter('fluent_crm/email-design-template-botterverse', function ($emailBody, $templateData = [], $campaign = null, $subscriber = null) {
    $file = BTV_SYNC_DIR . '/templates/email.html';
    $html = is_readable($file) ? file_get_contents($file) : '{{crm.email_body}}';
    $html = str_replace('{{crm.email_body}}', $emailBody, $html);
    $html = str_replace('{{domain}}', btv_base_domain(), $html);
    $html = str_replace('{{logo_url}}', btv_email_logo_url(), $html);
    return btv_email_finish($html);
}, 10, 4);

/**
 * Make it the default for every new campaign and automation email.
 */
add_filter('fluent_crm/default_email_design_template', function () {
    return 'botterverse';
});

/**
 * WordPress's own emails (new user and password and admin notices) arrive as plain text. Put them in
 * the Botterverse layout. An email that is already HTML is left alone.
 */
add_filter('wp_mail', function ($args) {
    $headers = isset($args['headers']) ? $args['headers'] : [];
    $joined = is_array($headers) ? implode("\n", $headers) : (string) $headers;
    $message = isset($args['message']) ? (string) $args['message'] : '';
    if (preg_match('/content-type\s*:/i', $joined) || preg_match('/<(html|body|p|div|table|br|a|h[1-6]|ul|ol)\b/i', $message)) {
        return $args;
    }
    if (stripos((string) apply_filters('wp_mail_content_type', 'text/plain'), 'text/plain') === false) {
        return $args;
    }
    $file = BTV_SYNC_DIR . '/templates/wp-email.html';
    if (!is_readable($file)) {
        return $args;
    }
    $text = preg_replace('~<(https?://[^>\s]+)>~', '$1', $message);
    $text = esc_html(str_replace(["\r\n", "\r"], "\n", $text));
    $text = preg_replace_callback('~https?://[^\s<]+~', function ($m) {
        $url = rtrim($m[0], '.,;:)');
        $tail = substr($m[0], strlen($url));
        return '<a class="bv-link" href="' . $url . '">' . $url . '</a>' . $tail;
    }, $text);
    $paragraphs = [];
    foreach (preg_split('/\n{2,}/', trim($text)) as $block) {
        $paragraphs[] = '<p style="margin:0 0 16px;">' . nl2br(trim($block), false) . '</p>';
    }
    $html = file_get_contents($file);
    $html = str_replace('{{body}}', implode("\n", $paragraphs), $html);
    $html = str_replace('{{domain}}', btv_base_domain(), $html);
    $html = str_replace('{{logo_url}}', btv_email_logo_url(), $html);
    $args['message'] = btv_email_finish($html);
    $type = 'Content-Type: text/html; charset=UTF-8';
    $args['headers'] = is_array($headers) ? array_merge($headers, [$type]) : trim($joined . "\n" . $type);
    return $args;
});

/**
 * FluentCRM writes its two subscription link emails (confirm unsubscribe and email preferences) from its own
 * views with no template. Its action fires just before the send, so the next wp_mail() is that email.
 */
function btv_brand_next_subscription_email($subscriber, $subject, array $lines, $button, $url)
{
    $brand = function ($args) use (&$brand, $subscriber, $subject, $lines, $button, $url) {
        remove_filter('wp_mail', $brand, 20);
        $file = BTV_SYNC_DIR . '/templates/wp-email.html';
        if (!is_readable($file)) {
            return $args;
        }
        $name = trim((string) $subscriber->first_name);
        $p = '<p style="margin:0 0 16px;">';
        $body = $p . 'Hi ' . esc_html($name !== '' ? $name : 'there') . ',</p>'
            . $p . esc_html($lines[0]) . '</p>'
            . '<p style="margin:0 0 20px;"><a class="bv-btn" href="' . esc_url($url) . '">' . esc_html($button) . '</a></p>'
            . $p . esc_html($lines[1]) . '</p>'
            . $p . 'Your Botter Support Team</p>';
        $html = str_replace('{{body}}', $body, file_get_contents($file));
        $html = str_replace('{{domain}}', btv_base_domain(), $html);
        $args['message'] = btv_email_finish(str_replace('{{logo_url}}', btv_email_logo_url(), $html));
        $args['subject'] = $subject;
        return $args;
    };
    add_filter('wp_mail', $brand, 20);
}

add_action('fluent_crm/before_unsubscribe_request_email', function ($subscriber, $data) {
    btv_brand_next_subscription_email(
        $subscriber,
        '[Botterverse] Confirm your unsubscribe request',
        ['We received a request to stop our emails to this address. Press the button to confirm it.', 'If you did not ask for this, ignore this email and nothing changes.'],
        'Unsubscribe Me',
        $data['unsubscribe_url']
    );
}, 10, 2);

add_action('fluent_crm/before_manage_sub_request_email', function ($subscriber, $data) {
    btv_brand_next_subscription_email(
        $subscriber,
        '[Botterverse] Your email preferences link',
        ['Here is your link to choose which emails you receive from us.', 'If you did not ask for this, ignore this email and nothing changes.'],
        'Manage My Emails',
        $data['manage_subscription_url']
    );
}, 10, 2);

/**
 * Brand colours for the inline colours that FluentCart and Fluent Forms write into their emails.
 */
function btv_brand_email_colours($html)
{
    $c = 'btv_email_colour';
    $map = [
        '17,24,39' => $c('heading'), '75,85,99' => $c('subtle'), '55,65,81' => $c('text'),
        '243,244,246' => $c('tint'), '238,240,243' => $c('line'), '229,231,235' => $c('line'),
        '209,213,219' => $c('line-strong'), '241,243,246' => $c('page'), '248,249,250' => $c('page'),
        '248,250,252' => $c('soft'), '238,242,255' => $c('tint'), '224,231,255' => $c('accent-soft'),
        '67,56,202' => $c('action'), '30,58,138' => $c('heading'),
    ];
    $html = preg_replace_callback('~rgb\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)\s*\)~', function ($m) use ($map) {
        $key = $m[1] . ',' . $m[2] . ',' . $m[3];
        return isset($map[$key]) ? $map[$key] : $m[0];
    }, $html);
    return str_ireplace(
        ['#64748b', '#2F3448', '#eaeaea', '#94a3b8', '#f8f9fa', '#017EF3', '#111827', '#eaf4ff'],
        [$c('subtle'), $c('text'), $c('line'), $c('subtle'), $c('page'), $c('link'), $c('heading'), $c('tint')],
        $html
    );
}

/**
 * Put a body into the Botterverse card (logo on top). Returns the whole HTML email or '' when the layout is missing.
 */
function btv_wrap_cart_email($body)
{
    $file = BTV_SYNC_DIR . '/templates/cart-email.html';
    if (!is_readable($file)) {
        return '';
    }
    $html = file_get_contents($file);
    $html = str_replace('{{body}}', $body, $html);
    $html = str_replace('{{domain}}', btv_base_domain(), $html);
    return btv_email_finish(str_replace('{{logo_url}}', btv_email_logo_url(), $html));
}

/**
 * Three kinds of mail arrive in someone else's layout. Each is put in the Botterverse layout here.
 *  1. FluentCart emails (the receipt and the notices to the shop and the plain emails to customers and the weekly
 *     digest). They hold FluentCart's email_wrap table.
 *  2. The weekly Email Summary of Your Forms from Fluent Forms (the table with the class summary_table).
 * Everything else is left alone.
 */
add_filter('wp_mail', function ($args) {
    $message = isset($args['message']) ? (string) $args['message'] : '';
    if (strpos($message, 'bv-cart') !== false) {
        return $args;
    }
    $body = '';
    if (strpos($message, 'class="email_wrap"') !== false && preg_match('~<body[^>]*>(.*)</body>~is', $message, $m)) {
        $body = $m[1];
        // FluentCart's hidden preview line names FluentCart, so it goes.
        $body = preg_replace('~<div[^>]*data-skip-in-text="true"[^>]*>.*?</div>~is', '', $body);
        // The card FluentCart draws around the email is replaced by the Botterverse card.
        $body = preg_replace_callback('~<table[^>]*class="email_wrap"[^>]*>~i', function ($t) {
            return preg_replace('~border:[^;"]*;|border-radius:[^;"]*;|background-color:[^;"]*;~i', '', $t[0]);
        }, $body);
        $body = str_replace('class="email_wrap_inner" style="padding:32px;"', 'class="email_wrap_inner" style="padding:0;"', $body);
        $body = btv_brand_email_colours($body);
    } elseif (strpos($message, 'class="summary_table"') !== false && class_exists('DOMDocument')) {
        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $message);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $xp = new DOMXPath($dom);
        $node = $xp->query('//div[contains(concat(" ", normalize-space(@class), " "), " content ")]')->item(0);
        if ($node) {
            $inner = '';
            foreach ($node->childNodes as $child) {
                $inner .= $dom->saveHTML($child);
            }
            $inner = str_replace("'Helvetica Neue',Helvetica,Arial,sans-serif", "'Nunito Sans','Trebuchet MS','Segoe UI',Verdana,Arial,sans-serif", $inner);
            $inner = preg_replace_callback('~<td class="alert alert-warning"[^>]*>~i', function ($t) {
                return str_ireplace(['#FF9F00', '#673ab7', 'color: #fff'], [btv_email_colour('accent-soft'), btv_email_colour('accent-soft'), 'color: ' . btv_email_colour('heading')], $t[0]);
            }, $inner);
            $inner = str_ireplace(['#e9e9e9', '#e0e0e0', '#999'], [btv_email_colour('line'), btv_email_colour('line'), btv_email_colour('subtle')], $inner);
            $body = $inner;
        }
    }
    if ($body === '') {
        return $args;
    }
    $html = btv_wrap_cart_email($body);
    if ($html === '') {
        return $args;
    }
    $args['message'] = $html;
    return $args;
}, 20);

/**
 * Buy buttons add to one shared cart.
 *
 * Every buy button on the site points at /?btv_add=VARIATION_ID (through the Lab's /buy page, which checks the
 * visitor's country). This puts one of that variation into the visitor's FluentCart cart and sends them to the cart
 * page. FluentCart's own instant checkout link would start a separate one-item cart each time.
 *
 *  - A membership plan replaces any membership plan already in the cart, so there is only ever one.
 *  - Any other item (a Botter Booster Pack or the Members Guide) is added alongside other one-off items. Adding it
 *    again raises its quantity by one.
 *  - FluentCart does not allow a plan and a one-off item in one cart. The cart is left as it is and the visitor is sent
 *    to the pricing page with ?btv_msg=plan-in-cart or ?btv_msg=pack-in-cart.
 *  - Only variations of a published product can be added.
 */
add_action('template_redirect', function () {
    if (!isset($_GET['btv_add'])) {
        return;
    }
    $cart_page = function () {
        $settings = get_option('fluent_cart_store_settings');
        $id = is_array($settings) && !empty($settings['cart_page_id']) ? (int) $settings['cart_page_id'] : 0;
        return $id && get_permalink($id) ? get_permalink($id) : home_url('/cart/');
    };
    $variation_id = absint(wp_unslash($_GET['btv_add']));
    if (!$variation_id || !class_exists('FluentCart\App\Models\ProductVariation') || !class_exists('FluentCart\Api\Resource\FrontendResource\CartResource')) {
        wp_safe_redirect($cart_page());
        exit;
    }
    $variation = \FluentCart\App\Models\ProductVariation::query()->with('product')->find($variation_id);
    if (!$variation || !$variation->product || get_post_status($variation->post_id) !== 'publish') {
        wp_safe_redirect($cart_page());
        exit;
    }
    $resource = 'FluentCart\Api\Resource\FrontendResource\CartResource';
    $is_plan = $variation->payment_type === 'subscription';
    $cart = $resource::get(['create' => false]);
    $cart = $cart && !is_wp_error($cart) ? $cart : null;
    $has_items = $cart && !empty($cart->cart_data);
    $has_plan = $has_items && $cart->hasSubscription();
    // FluentCart does not allow a subscription and a one-off product in one cart. Leave the cart as it is and
    // tell the visitor on the pricing page.
    if ($has_items && ($is_plan ? !$has_plan : $has_plan)) {
        $pricing = get_page_by_path('pricing');
        $back = $pricing ? get_permalink($pricing) : home_url('/pricing/');
        wp_safe_redirect(add_query_arg('btv_msg', $is_plan ? 'pack-in-cart' : 'plan-in-cart', $back));
        exit;
    }
    if ($is_plan && $has_plan) {
        // One membership at a time: take out the plan that is there before adding the new one.
        $siblings = \FluentCart\App\Models\ProductVariation::query()->where('post_id', $variation->post_id)->pluck('id')->all();
        foreach ($siblings as $sibling) {
            if ($cart->findExistingItemAndIndex($sibling)) {
                $cart->removeItem($sibling);
            }
        }
    }
    $resource::update(['item_id' => $variation_id, 'quantity' => 1], '', []);
    wp_safe_redirect($cart_page());
    exit;
}, 1);

/**
 * Which deal is running, worked out from the two coupons when an email is sent.
 *
 *  - 'bf'       FOUNDER50 is active and today is inside its start and end dates (the Black Friday and Cyber Monday deal)
 *  - 'festive'  FOUNDER40 is active and today is inside its dates (the festive deal)
 *  - 'normal'   neither
 * FluentCart saves a coupon's dates as UTC times. Nothing is typed into an email: the dates are the coupon's own.
 */
if (!function_exists('btv_deal_phase')) {
    function btv_deal_phase()
    {
        static $phase = null;
        if ($phase !== null) {
            return $phase;
        }
        global $wpdb;
        $phase = 'normal';
        $now = time();
        foreach (['bf' => 'founder50', 'festive' => 'founder40'] as $name => $code) {
            $row = $wpdb->get_row($wpdb->prepare("SELECT start_date, end_date FROM {$wpdb->prefix}fct_coupons WHERE LOWER(code) = %s AND status = 'active' LIMIT 1", $code));
            if (!$row) {
                continue;
            }
            $start = ($row->start_date && strpos((string) $row->start_date, '0000') !== 0) ? strtotime($row->start_date . ' UTC') : 0;
            $end = ($row->end_date && strpos((string) $row->end_date, '0000') !== 0) ? strtotime($row->end_date . ' UTC') : PHP_INT_MAX;
            if ($now >= $start && $now <= $end) {
                $phase = $name;
                break;
            }
        }
        return $phase = apply_filters('btv_deal_phase', $phase);
    }
}

/**
 * {{deal_block_NAME}} in an email (body or subject) becomes the text for the deal that is running.
 * The texts are in data/deal-blocks.json as {"NAME": {"bf": "...", "festive": "...", "normal": "..."}}.
 * A block may hold {{domain}} and {{cpn_dateend_CODE}}. Any phase without text falls back to "normal" and then to nothing.
 */
if (!function_exists('btv_deal_block')) {
    function btv_deal_block($name)
    {
        static $blocks = null;
        if ($blocks === null) {
            $file = dirname(__DIR__) . '/data/deal-blocks.json';
            $blocks = is_readable($file) ? json_decode((string) file_get_contents($file), true) : [];
            $blocks = is_array($blocks) ? $blocks : [];
        }
        $set = isset($blocks[$name]) && is_array($blocks[$name]) ? $blocks[$name] : [];
        $text = $set[btv_deal_phase()] ?? ($set['normal'] ?? '');
        $text = str_replace('{{domain}}', btv_base_domain(), (string) $text);
        return btv_replace_coupon_dates($text);
    }
}

add_filter('fluentcrm_smartcode_fallback', function ($code, $subscriber = null) {
    if (strpos($code, '{{deal_block_') === 0 && substr($code, -2) === '}}') {
        return btv_deal_block(substr($code, 13, -2));
    }
    return $code;
}, 11, 2);

/**
 * Free orders (the Apprentice Botter plan and any later free plan) ask for no billing address and name no payment
 * method. FluentCart asks for the address whatever the price and calls a zero order "Cash".
 */
function btv_cart_is_free($cart)
{
    // The same test FluentCart uses to leave the payment methods out of the checkout.
    return $cart && $cart->getEstimatedTotal() <= 0 && (!$cart->hasSubscription() || $cart->getEstimatedRecurringTotal() <= 0);
}

add_action('fluent_cart/before_checkout_form', function ($data) {
    if (btv_cart_is_free(isset($data['cart']) ? $data['cart'] : null)) {
        echo '<style>.fct_checkout_billing_and_shipping{display:none!important}</style>';
    }
});

add_filter('fluent_cart/checkout/validate_data', function ($errors, $data = []) {
    if (btv_cart_is_free(isset($data['cart']) ? $data['cart'] : null)) {
        foreach (['country', 'address_1', 'address_2', 'city', 'state', 'postcode', 'phone'] as $field) {
            unset($errors['billing_' . $field], $errors[$field]);
        }
    }
    return $errors;
}, 10, 2);

// The receipt page of a free order.
add_action('wp_head', function () {
    if (empty($_GET['trx_hash']) || !class_exists('FluentCart\App\Models\OrderTransaction')) {
        return;
    }
    $uuid = sanitize_text_field(wp_unslash($_GET['trx_hash']));
    $transaction = \FluentCart\App\Models\OrderTransaction::query()->where('uuid', $uuid)->first();
    if ($transaction && $transaction->order && (int) $transaction->order->total_amount === 0) {
        echo '<style>.fct-thank-you-page-order-items-total-payment-method{display:none!important}</style>';
    }
});

// The receipt email of a free order. This runs before the email is put in the Botterverse layout.
add_filter('wp_mail', function ($args) {
    $message = isset($args['message']) ? (string) $args['message'] : '';
    if (strpos($message, '$0.00') === false || !class_exists('FluentCart\App\Services\Payments\PaymentHelper')) {
        return $args;
    }
    $cash = preg_quote(esc_html(\FluentCart\App\Services\Payments\PaymentHelper::getMethodTitle('offline_payment')), '~');
    $label = preg_quote(esc_html__('Payment Method', 'fluent-cart'), '~');
    $args['message'] = preg_replace(
        '~<tr[^>]*>\s*<td[^>]*>\s*<p[^>]*>\s*' . $label . '\s*</p>\s*</td>\s*<td[^>]*>\s*<p[^>]*>\s*<span[^>]*>' . $cash . '</span>\s*</p>\s*</td>\s*</tr>~u',
        '',
        $message
    );
    return $args;
}, 10);

