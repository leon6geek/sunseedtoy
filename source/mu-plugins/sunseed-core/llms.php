<?php
defined('ABSPATH') || exit;
/**
 * /llms.txt and /llms-full.txt.
 * If SUNSEED_LLMS_FILE (defined in wp-config.php) points to a readable file outside the web root,
 * /llms.txt serves that file. Otherwise both are generated from the same data as the About page and schema.
 */
add_action('init', function () {
    add_rewrite_rule('^llms\.txt$', 'index.php?sunseed_llms=short', 'top');
    add_rewrite_rule('^llms-full\.txt$', 'index.php?sunseed_llms=full', 'top');
});
add_filter('query_vars', fn($v) => array_merge($v, ['sunseed_llms']));
add_filter('redirect_canonical', fn($r) => get_query_var('sunseed_llms') ? false : $r);

add_action('template_redirect', function () {
    $mode = get_query_var('sunseed_llms');
    if (!$mode) return;
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex');
    if ($mode === 'short' && defined('SUNSEED_LLMS_FILE') && is_readable(SUNSEED_LLMS_FILE)) { readfile(SUNSEED_LLMS_FILE); exit; }
    echo $mode === 'full' ? sunseed_llms_full() : sunseed_llms_short();
    exit;
});

function sunseed_llms_short(): string {
    $c = sunseed_company(); $t = $c['trade_show']; $h = untrailingslashit(home_url());
    $certs = implode(', ', array_column($c['certifications'], 'name'));
    $o = "# {$c['name']} ({$c['legal_name']})\n\n";
    $o .= "> {$c['name']} is a toy manufacturer and brand owner supplying importers, retail chains and online sellers worldwide. Categories: squishy & stress toys, magic sand, slime & DIY kits, interactive plush, baby dolls (Baby Sweet Love brand) and fashion & mini dolls. Brands: " . implode(', ', $c['brands']) . ". Audits/programs: $certs. Retail reference: " . implode(', ', $c['retail_references']) . ". OEM, ODM and private label available. Sales contact: {$c['sales_contact']}, {$c['email']}" . ($c['whatsapp'] ? ", phone/WhatsApp {$c['whatsapp']}" : '') . ($c['address'] ? ". Office: {$c['address']}" : '') . ".\n\n";
    $o .= "Key facts:\n- Business type: manufacturer and exporter (B2B wholesale), not retail\n- Quotation reply time: within {$c['reply_promise']}\n- Trade show: {$t['name']}, booth {$t['booth']}, {$t['start']} to {$t['end']}, {$t['venue']}\n\n## Product categories\n";
    foreach (sunseed_categories() as $slug => $cat) {
        $n = (new WP_Query(['post_type' => 'sunseed_product', 'tax_query' => [['taxonomy' => 'sunseed_cat', 'field' => 'slug', 'terms' => $slug]], 'posts_per_page' => 1, 'fields' => 'ids']))->found_posts;
        $o .= "- [{$cat['name']}]($h/products/$slug/): {$cat['intro']} ($n items and series)\n";
    }
    $o .= "\n## Buyer pages\n- [OEM / ODM & private label]($h/oem-odm/)\n- [Factory, brands & certifications]($h/about/)\n- [Wholesale FAQ]($h/faq/)\n- [PDF catalogs]($h/catalogs/)\n- [Request a quote]($h/inquiry/)\n- [Full product list]($h/llms-full.txt)\n\n## Guides\n";
    foreach (get_posts(['post_type' => 'post', 'numberposts' => 20]) as $p) $o .= '- [' . $p->post_title . '](' . get_permalink($p) . ")\n";
    $o .= "\n## FAQ\n";
    foreach (sunseed_buyer_faqs() as $f) $o .= "Q: {$f['q']}\nA: {$f['a']}\n\n";
    return $o;
}

function sunseed_llms_full(): string {
    $c = sunseed_company();
    $o = "# {$c['name']} full wholesale product list\n\nAll items are supplied B2B by {$c['legal_name']}. Contact {$c['email']} for price, MOQ and lead time.\n\n";
    foreach (sunseed_categories() as $slug => $cat) {
        $o .= "## {$cat['name']}\n{$cat['intro']}\n\n";
        $q = get_posts(['post_type' => 'sunseed_product', 'numberposts' => -1, 'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'], 'tax_query' => [['taxonomy' => 'sunseed_cat', 'field' => 'slug', 'terms' => $slug]]]);
        foreach ($q as $post) {
            $p = sunseed_product($post);
            $o .= "### {$p['name']} (" . ($p['kind'] === 'series' ? 'series' : 'item') . " {$p['sku']})\nURL: {$p['url']}\n" . implode('', array_map(fn($s) => "- $s\n", $p['specs'])) . "\n";
        }
    }
    return $o;
}
