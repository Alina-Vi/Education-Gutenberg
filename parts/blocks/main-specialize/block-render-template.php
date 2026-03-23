<?php
/**
 * @var array $block
 * @var bool $is_preview
 * @var int|string $post_id
 */

$top_text    = get_field('top-title') ?: '';
$title       = get_field('title') ?: '';
$bottom_text = get_field('bottom_text') ?: '';
$images      = get_field('images') ?: [];

if ( ! $top_text && ! $title && ! $bottom_text && empty($images) ) {
    return;
}

$classes = 'main-specialize';
if ( ! empty($block['className']) ) {
    $classes .= ' ' . $block['className'];
}
?>

<section <?php echo get_block_wrapper_attributes(array('class' => $classes)); ?>>
    <div class="container">
        <?php if ($top_text): ?>
            <div class="main-specialize__text"><?php echo wp_kses_post($top_text); ?></div>
        <?php endif; ?>

        <?php if ($title): ?>
            <h2 class="main-specialize__title"><?php echo wp_kses_post($title); ?></h2>
        <?php endif; ?>

        <?php if ($bottom_text): ?>
            <div class="main-specialize__text"><?php echo esc_html($bottom_text); ?></div>
        <?php endif; ?>

        <?php if (!empty($images)): ?>
            <div class="main-specialize__images">
                <?php foreach ($images as $img):
                    $img_id = is_array($img) ? ($img['ID'] ?? 0) : (int) $img;
                    if (!$img_id) {
                        continue;
                    }
                    ?>
                    <div class="main-specialize__image">
                        <?php echo thm_get_attachment_by_id($img_id, 'large', 'medium', false, [
                                'class' => 'main-specialize__img'
                        ]); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>