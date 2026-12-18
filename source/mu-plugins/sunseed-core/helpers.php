<?php
defined('ABSPATH') || exit;

function sunseed_categories(): array {
    static $c = null;
    return $c ??= require SUNSEED_CORE_DIR . 'data/categories.php';
}
function sunseed_category(string $slug): ?array { return sunseed_categories()[$slug] ?? null; }
function sunseed_buyer_faqs(): array {
    static $f = null;
    return $f ??= require SUNSEED_CORE_DIR . 'data/faqs.php';
}

/** Attachment ID for a file imported from media/ (relative path, e.g. "products/8732-1.webp"). */
function sunseed_media_id(string $rel): int {
    static $cache = [];
    if (isset($cache[$rel])) return $cache[$rel];
    $q = get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids',
        'meta_key' => '_sunseed_source', 'meta_value' => $rel]);
    return $cache[$rel] = $q ? (int) $q[0] : 0;
}

function sunseed_lines(string $s): array {
    return array_values(array_filter(array_map('trim', preg_split('/\r\n|\n|;/', $s))));
}

/** Catalog PDFs for a category: label, url, pages. */
function sunseed_category_catalogs(string $slug): array {
    $c = sunseed_category($slug);
    if (!$c) return [];
    $out = [];
    foreach ($c['catalogs'] as $k) {
        $id = sunseed_media_id('catalogs/' . $k['file']);
        if ($id) $out[] = ['label' => $k['label'], 'url' => wp_get_attachment_url($id), 'pages' => $k['pages']];
    }
    return $out;
}

function sunseed_category_cover_id(string $slug): int {
    $c = sunseed_category($slug);
    return $c ? sunseed_media_id($c['cover']) : 0;
}

/**
 * Normalized product data for templates, schema and llms.txt.
 * Reads plain post meta, so it works with or without ACF active.
 */
function sunseed_product($post = null): array {
    $post = get_post($post);
    $id = $post->ID;
    $terms = get_the_terms($id, 'sunseed_cat');
    $term = ($terms && !is_wp_error($terms)) ? $terms[0] : null;
    $kind = get_post_meta($id, 'product_kind', true) ?: 'item';
    $ids = array_filter(array_map('intval', explode(',', (string) get_post_meta($id, 'gallery_ids', true))));
    if (!$ids && has_post_thumbnail($id)) $ids = [get_post_thumbnail_id($id)];
    $images = [];
    foreach ($ids as $i => $aid) {
        $images[] = [
            'id' => $aid,
            'src' => wp_get_attachment_image_url($aid, 'full'),
            'thumb' => wp_get_attachment_image_url($aid, 'medium_large') ?: wp_get_attachment_image_url($aid, 'full'),
            'alt' => get_post_meta($aid, '_wp_attachment_image_alt', true) ?: $post->post_title,
        ];
    }
    $cat_file = (int) get_post_meta($id, 'catalog_file', true);
    $cat = $term ? sunseed_category($term->slug) : null;
    return [
        'id' => $id,
        'name' => $post->post_title,
        'sku' => get_post_meta($id, 'sku', true),
        'kind' => $kind,
        'url' => get_permalink($id),
        'term' => $term,
        'category' => $cat,
        'brand' => ($term && $term->slug === 'baby-dolls') ? 'Baby Sweet Love' : 'Sunseed Toys',
        'description' => wp_strip_all_tags($post->post_excerpt ?: $post->post_content),
        'specs' => sunseed_lines((string) get_post_meta($id, 'specs', true)),
        'highlights' => sunseed_lines((string) get_post_meta($id, 'highlights', true)),
        'images' => $images,
        'catalog' => $cat_file ? ['url' => wp_get_attachment_url($cat_file), 'label' => get_post_meta($id, 'catalog_label', true) ?: 'Catalog'] : null,
    ];
}

function sunseed_products_by_sku(array $skus): array {
    $out = [];
    foreach ($skus as $s) {
        $q = get_posts(['post_type' => 'sunseed_product', 'numberposts' => 1, 'meta_key' => 'sku', 'meta_value' => $s]);
        if ($q) $out[] = $q[0];
    }
    return $out;
}
