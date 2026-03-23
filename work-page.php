<?php
/**
 * Template Name: Works Page
 */
get_header();

$paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
$per_page = 4;

$q = new WP_Query([
        'post_type'      => 'work',
        'post_status'    => 'publish',
        'posts_per_page' => $per_page,
        'paged'          => $paged,
        'orderby'        => 'date',
        'order'          => 'DESC',
]);
?>

    <main class="works-page">

        <?php if ($q->have_posts()): ?>
            <div class="works-page__grid">
                <?php while ($q->have_posts()): $q->the_post(); ?>
                    <a class="works-page__card" href="<?php echo esc_url(get_permalink()); ?>">
                        <div class="works-page__card__img">
                            <?php
                            $thumb_id = get_post_thumbnail_id();
                            echo $thumb_id ? thm_get_attachment_by_id($thumb_id, 'large', 'medium', false, ['class' => 'works-page__img']) : thm_display_no_img(true);
                            ?>
                        </div>
                        <div class="works-page__card__title"><?php the_title(); ?></div>
                    </a>
                <?php endwhile; ?>
            </div>

            <?php if ($q->max_num_pages > 1): ?>
                <div class="works-page__pagination">
                    <?php echo paginate_links([
                            'total'     => $q->max_num_pages,
                            'current'   => $paged,
                            'prev_text' => '←',
                            'next_text' => '→',
                    ]); ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <p>No works found.</p>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

        <?php
        $title    = get_field('plans_title') ?: '';
        $subtitle = get_field('plans_subtitle') ?: '';
        $plans    = get_field('plans_list') ?: [];
        $btn      = get_field('plans_button');

        if (!empty($plans)) {
            $tpl = locate_template('parts/blocks/main-plans/block-render-template.php');
            if ($tpl) {
                include $tpl;
            }
        }
        ?>

    </main>

<?php get_footer(); ?>