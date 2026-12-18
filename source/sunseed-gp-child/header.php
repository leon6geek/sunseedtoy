<?php defined('ABSPATH') || exit; $c = sunseed_company(); $nav = sunseed_data('nav'); $t = $c['trade_show']; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text skip-link" href="#main">Skip to content</a>
<div class="topbar">
  <div class="wrap">
    <span>Meet us at <b><?php echo esc_html($t['name']); ?></b> · Booth <?php echo esc_html($t['booth']); ?> · 11-14 January · <a href="<?php echo esc_url(home_url('/trade-shows/')); ?>">Book a meeting</a></span>
    <span><a href="mailto:<?php echo esc_attr($c['email']); ?>"><?php echo esc_html($c['email']); ?></a><?php if ($c['whatsapp']): ?> · <a class="hl" href="https://wa.me/<?php echo esc_attr(preg_replace('/\D/', '', $c['whatsapp'])); ?>">WhatsApp <?php echo esc_html($c['whatsapp']); ?></a><?php endif; ?></span>
  </div>
</div>
<header class="site">
  <div class="wrap">
    <a class="logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Sunseed Toys home"><img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/media/sunseed-toys-logo.png'); ?>" alt="Sunseed Toys logo" width="327" height="191"></a>
    <button class="menu-btn" aria-label="Menu" aria-expanded="false" data-menu-toggle>☰</button>
    <nav class="main" aria-label="Main">
      <?php foreach ($nav['main'] as [$label, $path]): ?>
        <a href="<?php echo esc_url(home_url($path)); ?>"><?php echo esc_html($label); ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="head-cta">
      <a href="<?php echo esc_url(home_url('/inquiry/')); ?>" class="cart-link btn btn-calm btn-sm hide-sm">Inquiry list · <span data-cart-count>0</span></a>
      <a href="<?php echo esc_url(home_url('/inquiry/#quote')); ?>" class="btn btn-primary btn-sm">Get a quote</a>
    </div>
  </div>
</header>
<?php $crumbs = sunseed_breadcrumbs(); if ($crumbs): ?>
<nav class="crumbs wrap" aria-label="Breadcrumb">
  <?php foreach ($crumbs as $i => $it): ?>
    <?php if ($i) echo '<span> / </span>'; ?>
    <?php if ($i < count($crumbs) - 1): ?><a href="<?php echo esc_url($it['url']); ?>"><?php echo esc_html($it['name']); ?></a><?php else: ?><span aria-current="page"><?php echo esc_html($it['name']); ?></span><?php endif; ?>
  <?php endforeach; ?>
</nav>
<?php endif; ?>
<main id="main">
