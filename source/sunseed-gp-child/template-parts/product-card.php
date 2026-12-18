<?php defined('ABSPATH') || exit;
$p = sunseed_product($args['post']); $img = $p['images'][0] ?? null;
$spec = $p['specs'] ? implode(' · ', array_slice($p['specs'], 0, 2)) : ($p['term']->name ?? ''); ?>
<article class="p-card card-sticker" data-cat="<?php echo esc_attr($p['term']->slug ?? ''); ?>" data-search="<?php echo esc_attr(strtolower($p['sku'] . ' ' . $p['name'])); ?>">
  <a class="fr" href="<?php echo esc_url($p['url']); ?>" tabindex="-1"><?php if ($img) echo sunseed_img($img['id'], 'card', ['loading' => !empty($args['eager']) ? 'eager' : 'lazy']); ?><span class="no"><?php echo esc_html($p['sku']); ?></span></a>
  <div class="body">
    <h3><a href="<?php echo esc_url($p['url']); ?>"><?php echo esc_html($p['name']); ?></a></h3>
    <p class="spec"><?php echo esc_html($spec); ?></p>
    <div class="actions"><button class="add-btn" data-add data-sku="<?php echo esc_attr($p['sku']); ?>" data-name="<?php echo esc_attr($p['name']); ?>" data-url="<?php echo esc_url($p['url']); ?>" data-img="<?php echo esc_url($img ? wp_get_attachment_image_url($img['id'], 'thumbnail') : ''); ?>">+ Add to inquiry</button></div>
  </div>
</article>
