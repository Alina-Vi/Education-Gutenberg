
<?php get_header(); ?>

    <main class="work-single">
        <div class="container">
            <div class="wrapper">

                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

                    <?php
                    $back_title  = get_field('text', 'option');
                    $back_link   = get_field('link', 'option');
                    $back_url    = '';
                    $back_target = '';

                    if (is_array($back_link)) {
                        $back_url    = trim((string) ($back_link['url'] ?? ''));
                        $back_target = trim((string) ($back_link['target'] ?? ''));
                    }

                    if ($back_url === '' || $back_url === '#') {
                        $back_url = get_post_type_archive_link('work');
                    }

                    $content = get_field('content');
                    $gallery = get_field('gallery');

                    $terms = get_the_terms(get_the_ID(), 'work_category');
                    $term  = (!is_wp_error($terms) && !empty($terms)) ? $terms[0] : null;

                    $thumb_id  = get_post_thumbnail_id();
                    $thumb_url = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'full') : '';
                    $thumb_alt = $thumb_id ? get_post_meta($thumb_id, '_wp_attachment_image_alt', true) : '';
                    ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class('work-single__article'); ?>>

                        <?php if ($thumb_url) : ?>
                            <div class="work-single__featured">
                                <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($thumb_alt); ?>">
                            </div>
                        <?php endif; ?>

                        <header class="work-single__header">
                            <h1 class="work-single__title"><?php the_title(); ?></h1>

                            <?php if ($term) : ?>
                                <div class="work-single__category">
                                    <a class="work-single__pill" href="<?php echo esc_url(get_term_link($term)); ?>">
                                        <?php echo esc_html($term->name); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </header>

                        <?php if (!empty($content)) : ?>
                            <div class="work-single__content">
                                <?php echo apply_filters('the_content', $content); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($gallery) && is_array($gallery)) : ?>
                            <div class="work-single__gallery">
                                <?php foreach ($gallery as $img_id) :
                                    $img_id    = (int) $img_id;
                                    $img_large = wp_get_attachment_image_url($img_id, 'large');
                                    $img_full  = wp_get_attachment_image_url($img_id, 'full');
                                    $img_alt   = get_post_meta($img_id, '_wp_attachment_image_alt', true);

                                    if (!$img_full) {
                                        continue;
                                    }
                                    ?>
                                    <div class="work-single__gallery-item">
                                        <a
                                                href="<?php echo esc_url($img_full); ?>"
                                                data-fancybox="gallery"
                                                class="work-single__gallery-link"
                                        >
                                            <img
                                                    src="<?php echo esc_url($img_large ?: $img_full); ?>"
                                                    alt="<?php echo esc_attr($img_alt); ?>"
                                            >
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                    </article>

                <?php endwhile; endif; ?>

            </div>
        </div>
    </main>

    <div class="work-single__back">
    <span class="work-single__back-icon" aria-hidden="true">
        <svg class="icon icon--dots" width="36" height="18" focusable="false" aria-hidden="true">
            <use href="#icon-dots"></use>
        </svg>
    </span>

        <?php thm_get_link(
                [
                        'url'    => $back_url,
                        'title'  => $back_title,
                        'target' => $back_target
                ],
                '',
                ['class' => 'work-single__back-link']
        ); ?>
    </div>

<?php get_footer(); ?>