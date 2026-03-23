<?php
/**
 * @var array $block The block settings and attributes.
 * @var string $content The block inner HTML (empty).
 * @var bool $is_preview True during AJAX preview.
 * @var int|string $post_id The post ID this block is saved to.
 */

if (!isset($title))    $title    = get_field('title') ?: '';
if (!isset($subtitle)) $subtitle = get_field('subtitle') ?: '';
if (!isset($plans))    $plans    = get_field('plans') ?: [];
if (!isset($btn))      $btn      = get_field('button');

$title    = $title ?: '';
$subtitle = $subtitle ?: '';
$plans    = is_array($plans) ? $plans : [];
$btn      = $btn ?: null;
?>

<section class="block-plans">
    <div class="container">

        <?php if ($title || $subtitle): ?>
            <div class="block-plans__head">
                <?php if ($title): ?>
                    <h2 class="block-plans__title"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>

                <?php if ($subtitle): ?>
                    <div class="block-plans__subtitle"><?php echo esc_html($subtitle); ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($plans)): ?>
            <div class="block-plans__list">
                <?php foreach ($plans as $plan_post): ?>
                    <?php
                    $plan_id = is_object($plan_post) ? $plan_post->ID : (int) $plan_post;
                    $plan_fields = get_fields($plan_id);

                    $background  = $plan_fields['background'] ?? '';
                    $text_color  = $plan_fields['text_color'] ?? '';
                    $description = $plan_fields['description'] ?? '';
                    $price       = $plan_fields['price'] ?? '';
                    $plan_button = $plan_fields['button'] ?? [];
                    $content     = $plan_fields['content'] ?? '';
                    $value_text  = trim((string) ($plan_fields['value_text'] ?? ''));
                    ?>

                    <article
                            class="plan-card <?php echo $background ? esc_attr($background) : ''; ?>"
                            <?php if ($text_color): ?>
                                style="color: <?php echo esc_attr($text_color); ?>;"
                            <?php endif; ?>
                    >

                        <?php if ($value_text !== ''): ?>
                            <div class="plan-card__badge">
                                <?php echo wp_kses_post(nl2br(esc_html($value_text))); ?>
                            </div>
                        <?php endif; ?>

                        <h3 class="plan-card__title"><?php echo esc_html(get_the_title($plan_id)); ?></h3>

                        <?php if ($description): ?>
                            <div class="plan-card__desc"><?php echo wp_kses_post($description); ?></div>
                        <?php endif; ?>

                        <?php if ($price): ?>
                            <div class="plan-card__price"><?php echo esc_html($price); ?></div>
                        <?php endif; ?>

                        <?php if (!empty($plan_button) && !empty($plan_button['url'])): ?>
                            <div class="button">
                                <?php thm_get_link($plan_button, '', ['class' => 'plan-card__btn']); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($content): ?>
                            <div class="plan-card__content"><?php echo nl2br(esc_html($content)); ?></div>
                        <?php endif; ?>

                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($btn)): ?>
            <div class="block-plans__footer">
                <?php thm_get_link($btn, '', ['class' => 'btn block-plans__button']); ?>
            </div>
        <?php endif; ?>

    </div>
</section>