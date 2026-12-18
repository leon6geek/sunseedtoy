<?php
/**
 * Plugin Name: Sunseed Core
 * Description: Content model (products, categories, inquiries), company facts, the single SEO/schema owner, llms.txt and the inquiry handler. Theme-independent so data survives a theme change.
 * Version: 1.0.0
 */
defined('ABSPATH') || exit;
define('SUNSEED_CORE_DIR', __DIR__ . '/sunseed-core/');
foreach (['company', 'content-model', 'helpers', 'seo', 'llms', 'inquiry'] as $f) {
    require_once SUNSEED_CORE_DIR . $f . '.php';
}
