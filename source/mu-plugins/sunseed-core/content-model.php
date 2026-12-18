<?php
defined('ABSPATH') || exit;
/**
 * URLs (Keep URL, see docs/IA_LOCK.md):
 *   /products/                      product archive
 *   /products/{category}/           sunseed_cat term
 *   /products/{category}/{product}/ sunseed_product
 */
add_action('init', function () {
    register_taxonomy('sunseed_cat', ['sunseed_product'], [
        'labels' => ['name' => 'Product categories', 'singular_name' => 'Product category'],
        'public' => true, 'hierarchical' => true, 'show_in_rest' => true, 'show_admin_column' => true,
        'rewrite' => ['slug' => 'products', 'with_front' => false, 'hierarchical' => false],
    ]);
    register_post_type('sunseed_product', [
        'labels' => ['name' => 'Products', 'singular_name' => 'Product', 'add_new_item' => 'Add product', 'edit_item' => 'Edit product'],
        'public' => true, 'show_in_rest' => true, 'menu_icon' => 'dashicons-products', 'menu_position' => 5,
        'has_archive' => 'products',
        'rewrite' => ['slug' => 'products/%sunseed_cat%', 'with_front' => false],
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'page-attributes'],
        'taxonomies' => ['sunseed_cat'],
    ]);
    register_post_type('sunseed_inquiry', [
        'labels' => ['name' => 'Inquiries', 'singular_name' => 'Inquiry'],
        'public' => false, 'show_ui' => true, 'show_in_rest' => false, 'menu_icon' => 'dashicons-email-alt', 'menu_position' => 6,
        'supports' => ['title', 'editor', 'custom-fields'], 'capability_type' => 'post',
        'capabilities' => ['create_posts' => 'do_not_allow'], 'map_meta_cap' => true,
    ]);
    // Product meta readable/writable over REST for agents (ACF stores the same keys).
    foreach (['sku', 'product_kind', 'specs', 'highlights', 'gallery_ids', 'catalog_file', 'catalog_label', 'catalog_pages', 'seo_title', 'seo_description'] as $k) {
        register_post_meta('sunseed_product', $k, [
            'type' => 'string', 'single' => true, 'show_in_rest' => true,
            'auth_callback' => fn() => current_user_can('edit_posts'),
        ]);
    }
    foreach (['page', 'post'] as $pt) foreach (['seo_title', 'seo_description', 'summary', 'noindex'] as $k) {
        register_post_meta($pt, $k, ['type' => 'string', 'single' => true, 'show_in_rest' => true, 'auth_callback' => fn() => current_user_can('edit_posts')]);
    }
});

add_filter('post_type_link', function ($link, $post) {
    if ($post->post_type !== 'sunseed_product' || strpos($link, '%sunseed_cat%') === false) return $link;
    $terms = get_the_terms($post, 'sunseed_cat');
    $slug = ($terms && !is_wp_error($terms)) ? $terms[0]->slug : 'uncategorized';
    return str_replace('%sunseed_cat%', $slug, $link);
}, 10, 2);

// Product archive shows all products; order by menu_order then title.
add_action('pre_get_posts', function ($q) {
    if (is_admin() || !$q->is_main_query()) return;
    if ($q->is_post_type_archive('sunseed_product') || $q->is_tax('sunseed_cat')) {
        $q->set('posts_per_page', -1);
        $q->set('orderby', ['menu_order' => 'ASC', 'title' => 'ASC']);
    }
});

// Inquiries list columns.
add_filter('manage_sunseed_inquiry_posts_columns', fn($c) => array_merge($c, ['email' => 'Email', 'country' => 'Country', 'buyer_type' => 'Buyer type']));
add_action('manage_sunseed_inquiry_posts_custom_column', function ($col, $id) {
    echo esc_html(get_post_meta($id, $col, true));
}, 10, 2);

// A product reached under the wrong category segment 301s to its one real URL.
add_action('template_redirect', function () {
    if (!is_singular('sunseed_product')) return;
    $asked = get_query_var('sunseed_cat');
    $url = get_permalink();
    if ($asked && strpos($url, '/' . $asked . '/') === false) {
        wp_safe_redirect($url, 301);
        exit;
    }
});
