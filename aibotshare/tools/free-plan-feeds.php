<?php
/**
 * Set up the two FluentCRM feeds on the plan product in FluentCart.
 *
 *   php free-plan-feeds.php --wp=PATH_TO_WORDPRESS --host=HOST [--product=45]
 *
 * Free plans (price 0) add the tag "Free Member". Paid plans add "Customer" and remove "Free Member".
 * The split comes from the price, so a new free plan is covered by running this again.
 * It is safe to run twice: each feed is found by its name and updated.
 */

if (php_sapi_name() !== 'cli') {
    exit('Command line only.');
}

$options = getopt('', ['wp:', 'host:', 'product::']);
if (empty($options['wp']) || empty($options['host'])) {
    fwrite(STDERR, "Pass --wp=PATH and --host=HOST.\n");
    exit(1);
}
$_SERVER['HTTP_HOST'] = $options['host'];
$_SERVER['HTTPS'] = 'on';
require rtrim($options['wp'], '/\\') . '/wp-load.php';

use FluentCart\App\Models\ProductMeta;
use FluentCart\App\Models\ProductVariation;
use FluentCrm\App\Models\Lists;
use FluentCrm\App\Models\Tag;

$product = isset($options['product']) ? (int) $options['product'] : 45;

$tag = function ($title) {
    $slug = sanitize_title($title);
    $found = Tag::where('slug', $slug)->first();
    return (int) ($found ?: Tag::create(['title' => $title, 'slug' => $slug]))->id;
};

$free = [];
$paid = [];
foreach (ProductVariation::query()->where('post_id', $product)->get() as $variation) {
    if ((int) $variation->item_price === 0) {
        $free[] = (int) $variation->id;
    } else {
        $paid[] = (int) $variation->id;
    }
}
if (!$free || !$paid) {
    fwrite(STDERR, "Product $product needs both free and paid variations.\n");
    exit(1);
}

// The same list as the shop-wide feed that puts every buyer into FluentCRM.
$list = Lists::orderBy('id')->first();
$listIds = $list ? [(string) $list->id] : [];

$feeds = [
    'Free plans to FluentCRM' => [$free, [$tag('Free Member')], []],
    'Paid plans to FluentCRM' => [$paid, [$tag('Customer')], [$tag('Free Member')]],
];

foreach ($feeds as $name => $feed) {
    list($variations, $add, $remove) = $feed;
    $value = [
        'enabled'                   => 'yes',
        'name'                      => $name,
        'list_ids'                  => $listIds,
        'remove_list_ids'           => [],
        'tag_ids'                   => array_map('strval', $add),
        'remove_tag_ids'            => array_map('strval', $remove),
        'conditional_variation_ids' => $variations,
        'event_trigger'             => ['order_paid_done'],
        'double_opt_in'             => 'no',
        'watch_on_access_revoke'    => 'no',
        'note'                      => '',
    ];
    $row = null;
    foreach (ProductMeta::query()->where('object_id', $product)->where('object_type', 'product_integration')->get() as $meta) {
        $current = (array) $meta->meta_value;
        if (isset($current['name']) && $current['name'] === $name) {
            $row = $meta;
        }
    }
    if ($row) {
        $row->meta_value = $value;
        $row->save();
    } else {
        ProductMeta::create([
            'object_id'   => $product,
            'object_type' => 'product_integration',
            'meta_key'    => 'fluentcrm',
            'meta_value'  => $value,
        ]);
    }
    echo $name, ': variations ', implode(',', $variations), "\n";
}
do_action('fluent_cart/reindex_integration_feeds', []);
echo "Done.\n";
