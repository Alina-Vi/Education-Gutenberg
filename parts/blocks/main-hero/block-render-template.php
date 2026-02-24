<?php
/**
 * @var array $block The block settings and attributes.
 * @var string $content The block inner HTML (empty).
 * @var bool $is_preview True during AJAX preview.
 * @var int|string $post_id The post ID this block is saved to.
 */
if ( have_rows( 'hero_slider' ) ) : ?>
	<section class="hero-slider hero-slider-<?php echo $post_id, ( ! empty($block['className']) ? ' ' . $block['className'] : ''); ?>" <?php echo get_block_wrapper_attributes(); ?> id="<?php echo $block['id'] ?? ''; ?>">
        <div class="container">
            <div class="hero-slider__list swiper">
                <div class="swiper-wrapper">
                    <?php while ( have_rows( 'hero_slider' ) ) : the_row();
                        $image = get_sub_field( 'image' );
                        $title = get_sub_field( 'title' );
                        $link  = get_sub_field( 'link' );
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
                                        <h2 class="hero-slider__title">
                                            <?php echo $title; ?>
                                        </h2>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $link ) ) {
                                        thm_get_link( $link, '', array( 'class' => 'hero-slider__link btn' ) );
                                    } ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <div class="hero-slider_arrow swiper-button-prev"></div>
            <div class="hero-slider_arrow swiper-button-next"></div>
        </div>
	</section>
<?php endif; ?>
