<?php
defined('ABSPATH') || exit;
/**
 * The single inquiry form handler. Saves every lead as a private "Inquiry" post (never lost if mail fails),
 * then emails sales. Recipient: SUNSEED_INQUIRY_TO in wp-config.php, else the company email.
 */
add_action('admin_post_nopriv_sunseed_inquiry', 'sunseed_handle_inquiry');
add_action('admin_post_sunseed_inquiry', 'sunseed_handle_inquiry');

function sunseed_handle_inquiry() {
    $back = strtok(wp_get_referer() ?: home_url('/inquiry/'), '#');
    if (!isset($_POST['_sunseed_nonce']) || !wp_verify_nonce($_POST['_sunseed_nonce'], 'sunseed_inquiry')) { wp_safe_redirect(add_query_arg('err', 'expired', $back) . '#quote'); exit; }
    if (!empty($_POST['website'])) { wp_safe_redirect(home_url('/thank-you/')); exit; } // honeypot
    $f = [];
    foreach (['name', 'company', 'email', 'whatsapp', 'country', 'buyer_type', 'volume', 'oem', 'items'] as $k) $f[$k] = sanitize_text_field(wp_unslash($_POST[$k] ?? ''));
    $f['items'] = sanitize_textarea_field(wp_unslash($_POST['items'] ?? ''));
    $f['message'] = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
    if (!$f['name'] || !is_email($f['email']) || !$f['buyer_type'] || (!$f['message'] && !$f['items'])) { wp_safe_redirect(add_query_arg('err', 'missing', $back) . '#quote'); exit; }
    // Basic rate limit per IP: 5 per hour.
    $ip_key = 'sunseed_inq_' . md5($_SERVER['REMOTE_ADDR'] ?? '');
    $n = (int) get_transient($ip_key);
    if ($n >= 5) { wp_safe_redirect(add_query_arg('err', 'rate', $back) . '#quote'); exit; }
    set_transient($ip_key, $n + 1, HOUR_IN_SECONDS);

    $body = "Items:\n{$f['items']}\n\nMessage:\n{$f['message']}\n\n";
    foreach (['name', 'company', 'email', 'whatsapp', 'country', 'buyer_type', 'volume', 'oem'] as $k) $body .= ucfirst(str_replace('_', ' ', $k)) . ": {$f[$k]}\n";
    $id = wp_insert_post(['post_type' => 'sunseed_inquiry', 'post_status' => 'private', 'post_title' => ($f['company'] ?: $f['name']) . ($f['country'] ? " ({$f['country']})" : '') . " - {$f['buyer_type']}", 'post_content' => $body]);
    foreach ($f as $k => $v) update_post_meta($id, $k, $v);
    $to = defined('SUNSEED_INQUIRY_TO') ? SUNSEED_INQUIRY_TO : sunseed_company()['email'];
    $sent = wp_mail($to, "Wholesale inquiry: " . ($f['company'] ?: $f['name']) . " ({$f['buyer_type']})", $body, ["Reply-To: {$f['name']} <{$f['email']}>"]);
    update_post_meta($id, 'mail_sent', $sent ? 'yes' : 'no');
    wp_safe_redirect(home_url('/thank-you/'));
    exit;
}
