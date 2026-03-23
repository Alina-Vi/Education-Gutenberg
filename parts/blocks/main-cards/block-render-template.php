<?php
$title = get_field('title_choose') ?: '';
$arrow = get_field('arrow');
?>

<section class="block-cards">
    <?php if (have_rows('cards')): ?>
        <div class="block-cards__list">
            <?php while (have_rows('cards')): the_row(); ?>

                <?php
                $card_title      = get_sub_field('card_title') ?: '';
                $card_color_text = get_sub_field('card_color_text') ?: '';
                $card_content    = get_sub_field('card_content') ?: '';
                $card_link       = get_sub_field('card_link');
                ?>

                <div class="block-cards__item">
                    <?php if ($card_title): ?>
                        <h3 class="block-cards__item-title"><?php echo esc_html($card_title); ?></h3>
                    <?php endif; ?>

                    <?php if ($card_color_text): ?>
                        <div class="block-cards__item-color"><?php echo esc_html($card_color_text); ?></div>
                    <?php endif; ?>

                    <?php if ($card_content): ?>
                        <div class="block-cards__item-text"><?php echo esc_html($card_content); ?></div>
                    <?php endif; ?>

                    <?php if (!empty($card_link)): ?>
                        <div class="button">
                            <?php thm_get_link($card_link, '', ['class' => 'btn block-cards__item-link']); ?>
                        </div>
                    <?php endif; ?>
                </div>

            <?php endwhile; ?>
            <?php if ($title || !empty($arrow)): ?>
                <div class="block-cards__head">
                    <?php if ($title): ?>
                        <h2 class="block-cards__title"><?php echo esc_html($title); ?></h2>
                    <?php endif; ?>

                    <?php if (!empty($arrow) && !empty($arrow['url'])): ?>
                        <div class="block-cards__arrow">
                            <a href="<?php echo esc_url($arrow['url']); ?>"
                               class="block-cards__arrow-link"
                                    <?php echo !empty($arrow['target']) ? 'target="' . esc_attr($arrow['target']) . '"' : ''; ?>>

                                <?php if (!empty($arrow['title'])): ?>
                                    <span class="block-cards__arrow-text"><?php echo esc_html($arrow['title']); ?></span>
                                <?php endif; ?>

                                <svg class="block-cards__arrow-icon" aria-hidden="true" focusable="false">
                                    <use href="#icon-arrow-long"></use>
                                </svg>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>