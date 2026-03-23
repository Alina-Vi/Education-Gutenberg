<?php
/**
 * @var array $block The block settings and attributes.
 * @var string $content The block inner HTML (empty).
 * @var bool $is_preview True during AJAX preview.
 * @var int|string $post_id The post ID this block is saved to.
 */
if ( have_rows( 'slider' ) ) : ?>
	<section class="hero-slider hero-slider-<?php echo $post_id, ( ! empty($block['className']) ? ' ' . $block['className'] : ''); ?>" <?php echo get_block_wrapper_attributes(); ?> id="<?php echo $block['id'] ?? ''; ?>">
        <div class="hero-slider__list swiper">
            <div class="swiper-wrapper">
                <?php while ( have_rows( 'slider' ) ) : the_row();
                    $image = get_sub_field( 'image' );
                    $title = get_sub_field( 'title' );
                    ?>
                    <div class="hero-slider__item swiper-slide">
                        <div class="hero-slider__image-wrapper">
                            <?php echo thm_get_attachment_by_id($image, 'large', 'medium', false, array(
                                'class' => 'hero-slider__image skip-lazy',
                            )); ?>
                        </div>
                        <?php if ( ! empty( $title ) || ! empty( $link ) ): ?>
                            <div class="hero-slider__content">
                                <?php if ( ! empty( $title ) ): ?>
                                    <div class="hero-slider__title">
                                        <?php echo $title; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        <div class="swiper-pagination"></div>
        </div>
	</section>
<?php endif; ?>
