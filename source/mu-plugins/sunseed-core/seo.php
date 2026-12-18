<?php
defined('ABSPATH') || exit;
/**
 * The only SEO / schema owner on the site. Do not install a second SEO plugin.
 * Outputs: <title>, meta description, canonical, robots, Open Graph / Twitter, one JSON-LD @graph.
 * Templates add nodes (FAQ, Product, ItemList...) with sunseed_schema_add() from the same data they render.
 */

// ---------- registry ----------
function sunseed_schema_add(array $node): void { $GLOBALS['sunseed_schema'][] = $node; }
function sunseed_seo_set(array $vals): void { $GLOBALS['sunseed_seo'] = array_merge($GLOBALS['sunseed_seo'] ?? [], $vals); }

function sunseed_faq_schema(array $faqs): void {
    if (!$faqs) return;
    sunseed_schema_add(['@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => [
        '@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ], $faqs)]);
}

/** Breadcrumb trail for the current request. Rendered visibly by the theme and mirrored in schema. */
function sunseed_breadcrumbs(): array {
    $items = [['name' => 'Home', 'url' => home_url('/')]];
    $products = ['name' => 'Products', 'url' => home_url('/products/')];
    if (is_front_page()) return [];
    if (is_post_type_archive('sunseed_product')) { $items[] = $products; }
    elseif (is_tax('sunseed_cat')) { $t = get_queried_object(); $items[] = $products; $items[] = ['name' => $t->name, 'url' => get_term_link($t)]; }
    elseif (is_singular('sunseed_product')) {
        $p = sunseed_product();
        $items[] = $products;
        if ($p['term']) $items[] = ['name' => $p['term']->name, 'url' => get_term_link($p['term'])];
        $items[] = ['name' => $p['name'], 'url' => $p['url']];
    } elseif (is_singular('post') || is_home()) {
        $items[] = ['name' => 'Guides', 'url' => get_permalink(get_option('page_for_posts')) ?: home_url('/guides/')];
        if (is_singular('post')) $items[] = ['name' => get_the_title(), 'url' => get_permalink()];
    } elseif (is_page()) { $items[] = ['name' => get_the_title(), 'url' => get_permalink()]; }
    elseif (is_404()) { $items[] = ['name' => 'Page not found', 'url' => '']; }
    return $items;
}

// ---------- title & description ----------
function sunseed_with_brand(string $t): string {
    if (stripos($t, 'Sunseed') !== false) return $t;
    $full = $t . ' | Sunseed Toys';
    return mb_strlen($full) <= 60 ? $full : $t;
}

function sunseed_seo_context(): array {
    $c = sunseed_company();
    $o = $GLOBALS['sunseed_seo'] ?? [];
    $title = ''; $desc = ''; $image = 0; $noindex = false; $type = 'website';
    if (is_front_page()) {
        $title = 'Sunseed Toys | Squishy, Magic Sand, Plush & Doll Manufacturer';
        $desc = 'Factory-direct toy manufacturer for importers, retail chains and Amazon sellers: squishy & stress toys, magic sand, slime, DIY kits, plush, baby dolls and fashion dolls. BSCI, SQP, WCA audited. OEM available.';
    } elseif (is_post_type_archive('sunseed_product')) {
        $title = sunseed_with_brand('Wholesale Toys: Squishy, Magic Sand, Plush & Dolls');
        $desc = 'Browse Sunseed Toys wholesale items and series: squishy & stress toys, magic sand, slime & DIY kits, plush, baby dolls and fashion dolls. Add items to your inquiry list for a quote.';
    } elseif (is_tax('sunseed_cat')) {
        $t = get_queried_object(); $cat = sunseed_category($t->slug);
        $title = $cat['metaTitle'] ?? sunseed_with_brand($t->name . ' Wholesale');
        $desc = $cat['metaDescription'] ?? wp_strip_all_tags(term_description($t));
        $image = sunseed_category_cover_id($t->slug);
    } elseif (is_singular('sunseed_product')) {
        $p = sunseed_product(); $id = get_the_ID();
        $title = get_post_meta($id, 'seo_title', true) ?: sunseed_with_brand($p['name'] . ($p['kind'] === 'item' ? ' ' . $p['sku'] : '') . ' Wholesale');
        $desc = get_post_meta($id, 'seo_description', true) ?: mb_substr(sprintf('%s (%s) wholesale from Sunseed Toys. %s. Factory-direct price, MOQ and carton data on request.', $p['name'], $p['sku'], implode('; ', array_slice($p['specs'], 0, 2))), 0, 300);
        $image = $p['images'][0]['id'] ?? 0; $type = 'product';
    } elseif (is_singular()) {
        $id = get_queried_object_id();
        $title = get_post_meta($id, 'seo_title', true) ?: sunseed_with_brand(get_the_title($id));
        $desc = get_post_meta($id, 'seo_description', true) ?: wp_trim_words(wp_strip_all_tags(get_the_excerpt($id)), 40, '');
        $image = get_post_thumbnail_id($id); $type = is_singular('post') ? 'article' : 'website';
        $noindex = (bool) get_post_meta($id, 'noindex', true);
    } elseif (is_home()) {
        $title = sunseed_with_brand('Toy Sourcing Guides for Importers & Retailers');
        $desc = 'Practical guides for toy buyers: safety standards by market, squishy toy wholesale trends and magic sand & slime sourcing.';
    } elseif (is_404()) { $title = 'Page not found | Sunseed Toys'; $noindex = true; }
    elseif (is_search() || is_author() || is_date()) { $noindex = true; }
    return array_merge(compact('title', 'desc', 'image', 'noindex', 'type'), $o);
}

add_filter('pre_get_document_title', fn() => sunseed_seo_context()['title'] ?: '');
remove_action('wp_head', 'rel_canonical');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wp_shortlink_wp_head');
add_filter('wp_robots', function ($r) { if (sunseed_seo_context()['noindex']) { $r['noindex'] = true; $r['follow'] = true; } return $r; });

add_action('wp_head', function () {
    $x = sunseed_seo_context();
    $url = is_front_page() ? home_url('/') : (is_singular() ? get_permalink() : (is_tax() ? get_term_link(get_queried_object()) : (is_post_type_archive() ? get_post_type_archive_link(get_query_var('post_type')) : (is_home() ? get_permalink(get_option('page_for_posts')) : ''))));
    if ($x['desc']) printf("<meta name=\"description\" content=\"%s\">\n", esc_attr($x['desc']));
    if ($url && !$x['noindex']) printf("<link rel=\"canonical\" href=\"%s\">\n", esc_url($url));
    // Open Graph: real image with dimensions, else the 1200x630 default.
    $img = $x['image'] ? wp_get_attachment_image_src($x['image'], 'full') : null;
    if (!$img) $img = [get_stylesheet_directory_uri() . '/assets/media/og-default.jpg', 1200, 630];
    $og = ['og:type' => $x['type'] === 'product' ? 'product' : $x['type'], 'og:site_name' => 'Sunseed Toys', 'og:title' => $x['title'], 'og:description' => $x['desc'], 'og:url' => $url,
        'og:image' => $img[0], 'og:image:width' => $img[1], 'og:image:height' => $img[2]];
    foreach ($og as $k => $v) if ($v) printf("<meta property=\"%s\" content=\"%s\">\n", $k, esc_attr($v));
    printf("<meta name=\"twitter:card\" content=\"summary_large_image\">\n<meta name=\"twitter:image\" content=\"%s\">\n", esc_url($img[0]));
    echo '<link rel="alternate" type="text/plain" title="LLM summary" href="' . esc_url(home_url('/llms.txt')) . "\">\n";
}, 2);

// ---------- JSON-LD (one @graph, printed in footer after templates registered their nodes) ----------
add_action('wp_footer', function () {
    $c = sunseed_company();
    $home = trailingslashit(home_url());
    $logo = get_stylesheet_directory_uri() . '/assets/media/sunseed-toys-logo.png';
    $org = [
        '@type' => 'Organization', '@id' => sunseed_org_id(), 'name' => $c['name'], 'legalName' => $c['legal_name'], 'url' => $home,
        'logo' => $logo, 'email' => $c['email'],
        'brand' => array_map(fn($b) => ['@type' => 'Brand', 'name' => $b], $c['brands']),
        'contactPoint' => [['@type' => 'ContactPoint', 'contactType' => 'sales', 'email' => $c['email'], 'name' => $c['sales_contact'], 'availableLanguage' => ['English', 'Chinese']]],
        'knowsAbout' => ['squishy toys', 'stress balls', 'magic sand', 'slime', 'DIY toy kits', 'plush toys', 'baby dolls', 'fashion dolls', 'OEM toy manufacturing'],
    ];
    if ($c['phone']) $org['telephone'] = $c['phone'];
    if (!empty($c['address_parts'])) $org['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $c['address_parts']['street'], 'addressLocality' => $c['address_parts']['locality'], 'addressRegion' => $c['address_parts']['region'], 'addressCountry' => $c['address_parts']['country']];
    $graph = [$org, ['@type' => 'WebSite', '@id' => $home . '#website', 'name' => $c['name'], 'url' => $home, 'publisher' => ['@id' => sunseed_org_id()]]];
    $crumbs = sunseed_breadcrumbs();
    if ($crumbs && !is_404()) {
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(fn($it, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $it['name'], 'item' => $it['url']], $crumbs, array_keys($crumbs))];
    }
    foreach ($GLOBALS['sunseed_schema'] ?? [] as $n) $graph[] = $n;
    echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}, 99);

// ---------- robots.txt: AI crawlers explicitly welcome (GEO) ----------
add_filter('robots_txt', function ($out, $public) {
    if (!$public) return $out;
    $bots = ['GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'PerplexityBot', 'Google-Extended', 'Bingbot'];
    $extra = "Disallow: /inquiry/\nDisallow: /thank-you/\n\n";
    foreach ($bots as $b) $extra .= "User-agent: $b\nAllow: /\n";
    return preg_replace('/(Allow: \/wp-admin\/admin-ajax\.php\n)/', "$1$extra", $out, 1) ?: $out . $extra;
}, 10, 2);

// Core sitemap: drop users and keep only public content.
add_filter('wp_sitemaps_add_provider', fn($p, $name) => $name === 'users' ? false : $p, 10, 2);
add_filter('wp_sitemaps_post_types', function ($t) { unset($t['attachment']); return $t; });
