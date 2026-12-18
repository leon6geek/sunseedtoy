<?php
/**
 * Seed / re-sync site content from this repository. Idempotent: re-running updates in place (matched by
 * attachment _sunseed_source, product sku meta, page slug, post slug). Never deletes anything.
 *
 * Usage (on the WordPress host, from the WordPress root):
 *   wp eval-file /path/to/repo/scripts/import.php /path/to/repo            # writes drafts? no: see STATUS below
 *   SUNSEED_STATUS=draft wp eval-file .../import.php /path/to/repo         # create new content as draft
 *
 * Writes: media library, sunseed_cat terms, sunseed_product posts, pages, guide posts, reading + permalink settings.
 */
if (!defined('WP_CLI')) exit("Run with wp eval-file\n");
$repo = rtrim($args[0] ?? dirname(__DIR__), '/');
$status = getenv('SUNSEED_STATUS') ?: 'publish';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
$log = fn($m) => WP_CLI::log($m);

// ---------- 1. media ----------
function sunseed_import_media(string $abs, string $rel, string $alt = ''): int {
    $existing = get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_sunseed_source', 'meta_value' => $rel]);
    if ($existing) { if ($alt) update_post_meta($existing[0], '_wp_attachment_image_alt', $alt); return (int) $existing[0]; }
    $tmp = wp_tempnam(basename($abs)); copy($abs, $tmp);
    $name = str_replace('/', '-', $rel);
    $id = media_handle_sideload(['name' => $name, 'tmp_name' => $tmp], 0);
    if (is_wp_error($id)) { WP_CLI::warning("$rel: " . $id->get_error_message()); return 0; }
    update_post_meta($id, '_sunseed_source', $rel);
    if ($alt) update_post_meta($id, '_wp_attachment_image_alt', $alt);
    return (int) $id;
}
$media = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$repo/media", FilesystemIterator::SKIP_DOTS));
foreach ($it as $file) {
    $rel = substr($file->getPathname(), strlen("$repo/media/"));
    $rel = preg_replace('#^images/#', '', $rel);
    if (preg_match('/-sm\.webp$/', $rel)) continue; // WordPress generates its own sizes
    $media[$rel] = $file->getPathname();
}
ksort($media);
$ids = [];
foreach ($media as $rel => $abs) $ids[$rel] = sunseed_import_media($abs, $rel);
$log('media: ' . count(array_filter($ids)) . ' attachments');

// ---------- 2. categories ----------
$cats = require "$repo/source/mu-plugins/sunseed-core/data/categories.php";
$order = 0;
foreach ($cats as $slug => $c) {
    $t = term_exists($slug, 'sunseed_cat');
    $args_t = ['slug' => $slug, 'description' => $c['intro']];
    if ($t) wp_update_term((int) $t['term_id'], 'sunseed_cat', array_merge($args_t, ['name' => $c['name']]));
    else $t = wp_insert_term($c['name'], 'sunseed_cat', $args_t);
    update_term_meta((int) $t['term_id'], 'order', $order++);
}
$log('categories: ' . count($cats));

// ---------- 3. products ----------
$typeCopy = [
    'squishy' => ['a squeeze and stress-relief toy', ['Sensory, satisfying play that performs well in short-form video and impulse retail', 'Retail-ready packaging with item number and carton data for quick range planning', 'Assorted colors or designs per display where noted']],
    'slime' => ['a slime and mud play product', ['Mix, stretch and squish play with bright, photogenic colors', 'Counter display packaging for impulse and party channels', 'Non-food warnings and age grading printed on pack']],
    'diy' => ['a creative DIY toy kit', ['Hands-on make-your-own play that encourages repeat refill purchases', 'Contents clearly shown on pack for e-commerce listings', 'Gift-ready box sized for shelf and parcel shipping']],
    'plush' => ['an interactive plush toy', ['Soft plush with clear play features: sound, touch, role-play or motion', 'Window or display box designed for shelf impact and online photography', 'Suitable for toddler, gift and seasonal programs']],
];
$seriesHl = [
    'baby-dolls' => ['Baby Sweet Love brand packaging', 'Doll sizes from 9 to 12.5 inch', 'Full item list with numbers in the downloadable catalog'],
    'fashion-dolls' => ['Multiple designs per series for exclusive assortments', 'Window-box packaging', 'Item numbers listed in the downloadable catalog'],
    'slime-sand-diy' => ['Multiple set sizes in one series for a full price ladder', 'Item numbers and piece counts in the downloadable catalog', 'Themed packaging for shelf blocking'],
];
$upsert = function (array $d) use ($status) {
    $q = get_posts(['post_type' => 'sunseed_product', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => 'sku', 'meta_value' => $d['sku']]);
    $post = ['post_type' => 'sunseed_product', 'post_title' => $d['name'], 'post_name' => $d['slug'], 'post_excerpt' => $d['description'], 'post_content' => '', 'menu_order' => $d['order']];
    if ($q) { $post['ID'] = $q[0]; $id = wp_update_post($post, true); }
    else { $post['post_status'] = $status; $id = wp_insert_post($post, true); }
    if (is_wp_error($id)) { WP_CLI::warning($d['sku'] . ': ' . $id->get_error_message()); return; }
    wp_set_object_terms($id, $d['cat'], 'sunseed_cat');
    foreach (['sku', 'product_kind', 'specs', 'highlights', 'gallery_ids', 'catalog_file', 'catalog_label'] as $k) update_post_meta($id, $k, (string) ($d[$k] ?? ''));
    if (!empty($d['thumb'])) set_post_thumbnail($id, $d['thumb']);
};
$n = 0;
foreach (json_decode(file_get_contents("$repo/data/products.json"), true) as $i => $p) {
    $tc = $typeCopy[$p['type']];
    $gal = [];
    foreach ($p['images'] as $j => $im) {
        $rel = ltrim(str_replace('/images/', '', $im['src']), '/');
        $id = $ids[$rel] ?? 0;
        if ($id) { update_post_meta($id, '_wp_attachment_image_alt', trim("{$p['name']} wholesale - Sunseed Toys item {$p['sku']}" . ($j ? ' view ' . ($j + 1) : ''))); $gal[] = $id; }
    }
    $upsert(['sku' => $p['sku'], 'name' => $p['name'], 'slug' => $p['slug'], 'cat' => $p['category'], 'order' => $i,
        'description' => sprintf('%s (item no. %s) is %s from Sunseed Toys, available factory-direct for wholesale, importers, retail chains and online sellers in the %s range.', $p['name'], $p['sku'], $tc[0], $cats[$p['category']]['name']),
        'product_kind' => 'item', 'specs' => implode("\n", array_map('trim', explode(';', $p['specs']))), 'highlights' => implode("\n", $tc[1]),
        'gallery_ids' => implode(',', $gal), 'thumb' => $gal[0] ?? 0]);
    $n++;
}
foreach (json_decode(file_get_contents("$repo/data/series.json"), true) as $i => $s) {
    $catalog_file = "catalogs/sunseed-{$s['catalog']}-catalog.pdf";
    $label = 'Catalog';
    foreach ($cats[$s['category']]['catalogs'] as $k) if ('catalogs/' . $k['file'] === $catalog_file) $label = $k['label'];
    $gal = [];
    foreach ($s['pages'] as $pg) {
        $id = $ids["catalog/{$s['catalog']}/p$pg.webp"] ?? 0;
        if ($id) { update_post_meta($id, '_wp_attachment_image_alt', "{$s['name']} - $label page $pg, Sunseed Toys"); $gal[] = $id; }
    }
    $slug = substr(trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s['sku'] . '-' . $s['name'])), '-'), 0, 80);
    $upsert(['sku' => $s['sku'], 'name' => $s['name'], 'slug' => rtrim($slug, '-'), 'cat' => $s['category'], 'order' => 1000 + $i,
        'description' => "{$s['name']} is a product series in the Sunseed Toys {$cats[$s['category']]['name']} range, supplied factory-direct to importers, retail chains and online sellers. The images are catalog pages showing every item number in the series.",
        'product_kind' => 'series', 'specs' => implode("\n", array_map('trim', explode(';', $s['specs']))), 'highlights' => implode("\n", $seriesHl[$s['category']] ?? []),
        'gallery_ids' => implode(',', $gal), 'thumb' => $gal[0] ?? 0, 'catalog_file' => $ids[$catalog_file] ?? '', 'catalog_label' => $label]);
    $n++;
}
$log("products: $n");

// ---------- 4. pages ----------
$pages = [
    'home' => ['Home', 0], 'oem-odm' => ['OEM / ODM & Private Label', 0], 'about' => ['About Sunseed Toys', 0], 'catalogs' => ['Wholesale Catalogs', 0],
    'trade-shows' => ['Trade Shows', 0], 'faq' => ['Wholesale FAQ', 0], 'inquiry' => ['Request a Quote', 1], 'thank-you' => ['Thank You', 1], 'guides' => ['Guides', 0],
];
$page_ids = [];
foreach ($pages as $slug => [$title, $noindex]) {
    $p = get_page_by_path($slug);
    $page_ids[$slug] = $p ? $p->ID : wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug]);
    if ($noindex) update_post_meta($page_ids[$slug], 'noindex', '1');
}
$seo = [
    'oem-odm' => ['OEM, ODM & Private Label Toy Manufacturing | Sunseed Toys', 'Private label squishy toys, magic sand, slime kits, plush and dolls. Custom packaging, assortments, display boxes and new product development from Sunseed Toys.'],
    'about' => ['About Sunseed Toys: Factory, Brands & Certifications', 'SUNSEED INTERNATIONAL LIMITED is a toy manufacturer and owner of the Sunseed Toys, Baby Sweet Love and Fun Star brands. BSCI, SQP, WCA and ISO programs; TÜV Rheinland partner.'],
    'catalogs' => ['Download Sunseed Toys Wholesale Catalogs (PDF)', 'Download Sunseed Toys PDF catalogs: squeeze toys, magic sand, slime, DIY balloon kits, plush, Baby Sweet Love baby dolls, fashion dolls and mini dolls.'],
    'trade-shows' => ['Sunseed Toys at HKTDC Toys & Games Fair 2027, Booth 1A-E28', 'Meet Sunseed Toys and Baby Sweet Love at the HKTDC Hong Kong Toys & Games Fair 2027, booth 1A-E28, 11-14 January 2027, Hong Kong Convention and Exhibition Centre.'],
    'faq' => ['Wholesale Toy FAQ: MOQ, Certifications, OEM | Sunseed', 'Answers for toy importers and retailers: manufacturer status, BSCI/SQP/WCA audits, EN71 and ASTM test reports, MOQ, OEM private label, samples and trade shows.'],
    'inquiry' => ['Request a Wholesale Quote | Sunseed Toys', 'Send your inquiry list to Sunseed Toys and get prices, MOQ, carton data and lead time within one business day.'],
];
foreach ($seo as $slug => [$t, $d]) { update_post_meta($page_ids[$slug], 'seo_title', $t); update_post_meta($page_ids[$slug], 'seo_description', $d); }
update_option('show_on_front', 'page');
update_option('page_on_front', $page_ids['home']);
update_option('page_for_posts', $page_ids['guides']);
$log('pages: ' . count($pages));

// ---------- 5. guides ----------
foreach (json_decode(file_get_contents("$repo/data/guides/guides.json"), true) as $g) {
    $ex = get_posts(['post_type' => 'post', 'name' => $g['slug'], 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids']);
    $post = ['post_type' => 'post', 'post_title' => $g['title'], 'post_name' => $g['slug'], 'post_excerpt' => $g['description'],
        'post_content' => file_get_contents("$repo/data/guides/{$g['slug']}.html"), 'post_date' => $g['date'] . ' 09:00:00'];
    if ($ex) { $post['ID'] = $ex[0]; $id = wp_update_post($post); } else { $post['post_status'] = $status; $id = wp_insert_post($post); }
    update_post_meta($id, 'summary', $g['summary']);
    update_post_meta($id, 'seo_description', $g['description']);
    if (!empty($ids[$g['image']])) set_post_thumbnail($id, $ids[$g['image']]);
}
$log('guides: done');

// ---------- 6. settings ----------
update_option('blogname', 'Sunseed Toys');
update_option('blogdescription', 'Factory-direct toy manufacturer for wholesale buyers');
update_option('permalink_structure', '/guides/%postname%/');
update_option('category_base', 'guides/topic');
update_option('tag_base', 'guides/tag');
flush_rewrite_rules(true);
WP_CLI::success('Import complete');
