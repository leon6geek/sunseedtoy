<?php defined('ABSPATH') || exit;
$p = sunseed_product($args['post']); $img = $p['images'][0] ?? null; ?>
<article class="p-card" data-cat="<?php echo esc_attr($p['term']->slug ?? ''); ?>" data-search="<?php echo esc_attr(strtolower($p['sku'] . ' ' . $p['name'])); ?>">
  <a class="img fr" href="<?php echo esc_url($p['url']); ?>"><?php if ($img) echo sunseed_img($img['id'], 'card', ['loading' => !empty($args['eager']) ? 'eager' : 'lazy']); ?></a>
  <div class="body">
    <span class="sku"><?php echo esc_html(($p['term']->name ?? '') . ' · ' . ($p['kind'] === 'series' ? 'Series ' : '') . $p['sku']); ?></span>
    <h3><a href="<?php echo esc_url($p['url']); ?>"><?php echo esc_html($p['name']); ?></a></h3>
    <div class="actions"><button class="add-btn" data-add data-sku="<?php echo esc_attr($p['sku']); ?>" data-name="<?php echo esc_attr($p['name']); ?>" data-url="<?php echo esc_url($p['url']); ?>" data-img="<?php echo esc_url($img ? wp_get_attachment_image_url($img['id'], 'thumbnail') : ''); ?>">+ Add to RFQ</button></div>
  </div>
</article>
