<?php
/**
 * @var array $block The block settings and attributes.
 * @var string $content The block inner HTML (empty).
 * @var bool $is_preview True during AJAX preview.
 * @var int|string $post_id The post ID this block is saved to.
 */

$rel = get_field('our_work') ?: [];
$ids = array_values(array_filter(array_map(function ($p) {
    return is_object($p) ? (int) $p->ID : (int) $p;
}, $rel)));

$ids = array_slice($ids, 0, 3);

if (!$ids) {
    return;
}

$q = new WP_Query([
        'post_type'      => 'any',
        'post__in'       => $ids,
        'orderby'        => 'post__in',
        'posts_per_page' => count($ids),
        'no_found_rows'  => true,
]);
?>

<?php if ($q->have_posts()) : ?>
    <section class="main-work">
        <div class="container">
            <div class="main-work__list">
                <?php while ($q->have_posts()) : $q->the_post(); ?>
                    <?php
                    $id    = get_the_ID();
                    $img   = get_the_post_thumbnail($id, 'large', ['class' => 'main-work__img']);
                    $title = '<div class="main-work__title">' . esc_html(get_the_title($id)) . '</div>';
                    $link  = [
                            'url'    => get_permalink($id),
                            'title'  => '',
                            'target' => '',
                    ];
                    ?>

                    <?php thm_get_link($link, $img . $title, ['class' => 'main-work__item'], true); ?>
                <?php endwhile; ?>
            </div>

            <?php wp_reset_postdata(); ?>
        </div>
    </section>
<?php endif; ?>