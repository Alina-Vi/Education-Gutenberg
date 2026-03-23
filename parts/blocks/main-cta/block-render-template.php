<?php
/**
 * @var array $block The block settings and attributes.
 * @var string $content The block inner HTML (empty).
 * @var bool $is_preview True during AJAX preview.
 * @var int|string $post_id The post ID this block is saved to.
 */
$content = get_field('content') ?: '';
$button  = get_field('button');

if (!$content && empty($button)) return;
?>

<section class="cta" <?php echo get_block_wrapper_attributes(); ?>>
  <div class="container">

    <?php if ($content): ?>
      <div class="cta__content">
        <?php echo wp_kses_post($content); ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($button)): ?>
        <?php thm_get_link($button, '', ['class' => 'btn cta__link']); ?>
    <?php endif; ?>

  </div>
</section>