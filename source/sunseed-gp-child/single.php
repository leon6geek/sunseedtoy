<?php defined('ABSPATH') || exit; get_header(); the_post();
$summary = get_post_meta(get_the_ID(), 'summary', true);
sunseed_schema_add(['@type' => 'Article', 'headline' => get_the_title(), 'description' => wp_strip_all_tags(get_the_excerpt()), 'datePublished' => get_the_date('c'), 'dateModified' => get_the_modified_date('c'),
  'url' => get_permalink(), 'image' => get_the_post_thumbnail_url(null, 'full') ?: null, 'author' => ['@type' => 'Organization', 'name' => 'Sunseed Toys', 'url' => home_url('/')], 'publisher' => ['@id' => sunseed_org_id()]]); ?>
<article class="wrap prose" style="padding-bottom:40px">
  <h1><?php the_title(); ?></h1>
  <p style="color:var(--muted);font-size:.9rem">By the Sunseed Toys sourcing team · Updated <time datetime="<?php echo esc_attr(get_the_modified_date('Y-m-d')); ?>"><?php echo esc_html(get_the_modified_date('Y-m-d')); ?></time></p>
  <?php if ($summary): ?><div class="answer-box"><b>Short answer:</b> <?php echo esc_html($summary); ?></div><?php endif; ?>
  <?php the_content(); ?>
  <p style="font-size:.88rem;color:var(--muted);margin-top:30px">This guide is general sourcing information, not legal advice. Always confirm current requirements with an accredited test lab or your compliance advisor for your market.</p>
</article>
<?php sunseed_part('cta'); get_footer();
