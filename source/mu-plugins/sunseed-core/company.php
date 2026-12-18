<?php
defined('ABSPATH') || exit;
/**
 * Single source of truth for company facts. Used by templates, JSON-LD and llms.txt.
 * Fact levels: values here are `confirmed` from Sunseed's own catalogs / fair invitation (2026-12).
 * Empty values are `needs-confirmation` and are not rendered. See docs/BLOCKERS.md.
 */
function sunseed_company(): array {
    static $c = null;
    if ($c !== null) return $c;
    $c = [
        'name'         => 'Sunseed Toys',
        'legal_name'   => 'SUNSEED INTERNATIONAL LIMITED',
        'url'          => 'https://sunseedtoy.com',
        'email'        => 'emma@sunseedtoy.com',
        'sales_contact'=> 'Emma Lam',
        'wechat'       => 'Emma66130',
        'phone'        => '+86 138 2586 6130',   // from Ricky's design file 2026-12-18 (catalog print was one digit short)
        'whatsapp'     => '+86 138 2586 6130',
        'address'      => '6F, Building 11, Jintai Road, Chenghai, Shantou, Guangdong, China',
        'address_parts' => ['street' => '6F, Building 11, Jintai Road', 'locality' => 'Chenghai, Shantou', 'region' => 'Guangdong', 'country' => 'CN'],
        'founded'      => '',   // needs-confirmation
        'brands'       => ['Sunseed Toys', 'Baby Sweet Love', 'Fun Star'],
        'certifications' => [
            ['name' => 'BSCI', 'short' => 'social audit', 'desc' => 'amfori Business Social Compliance Initiative audit'],
            ['name' => 'TÜV Rheinland', 'short' => 'testing partner', 'desc' => 'Third-party testing and inspection partner'],
            ['name' => 'SQP', 'short' => 'supplier qualification', 'desc' => 'Supplier Qualification Program'],
            ['name' => 'WCA', 'short' => 'workplace audit', 'desc' => 'Workplace Conditions Assessment'],
            ['name' => 'ISO', 'short' => 'quality system', 'desc' => 'ISO quality management system'],
        ],
        'retail_references' => ['Walmart'],
        'reply_promise' => 'one business day',
        'trade_show' => [
            'name'  => 'HKTDC Hong Kong Toys & Games Fair 2027',
            'booth' => '1A-E28',
            'start' => '2027-01-11',
            'end'   => '2027-01-14',
            'dates_label' => '11-14 January 2027',
            'venue' => 'Hong Kong Convention and Exhibition Centre',
            'address' => '1 Expo Drive, Wan Chai, Hong Kong',
        ],
    ];
    return apply_filters('sunseed_company', $c);
}
function sunseed_org_id(): string { return trailingslashit(home_url()) . '#organization'; }
