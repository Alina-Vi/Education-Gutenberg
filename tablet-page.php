<?php
/**
 * Template Name: Plans Table
 */
get_header();

$title = get_field('table_title');
$plans = get_field('table_plans');
$rows  = get_field('table_rows');

$render_cell = function($cell) {
    $type = $cell['type'] ?? 'text';
    $text = $cell['text'] ?? '';
    $icon = $cell['icon'] ?? '';

    if ($type === 'icon' && !empty($icon)) {
        $icon_url = is_array($icon) ? ($icon['url'] ?? '') : $icon;

        if ($icon_url) {
            return '<img class="plans-table__icon" src="' . esc_url($icon_url) . '" alt="">';
        }
    }

    if ($type === 'both') {
        $icon_url = is_array($icon) ? ($icon['url'] ?? '') : $icon;
        $icon_html = '';

        if ($icon_url) {
            $icon_html = '<img class="plans-table__icon" src="' . esc_url($icon_url) . '" alt="">';
        }

        return '<span class="plans-table__cell-inner">' . $icon_html . '<span>' . esc_html($text) . '</span></span>';
    }

    return esc_html($text);
};
?>

    <main class="plans-table">
        <div class="container">

            <?php if (!empty($title)): ?>
                <h1 class="plans-table__title"><?php echo esc_html($title); ?></h1>
            <?php endif; ?>

            <?php if (!empty($plans)): ?>
            <div class="plans-table__scroll">
                <section class="plans-table__head">
                    <div class="plans-table__head-grid">
                        <div class="plans-table__head-empty"></div>

                        <?php foreach ($plans as $post): ?>
                            <?php
                            setup_postdata($post);

                            $plan_id = $post->ID;
                            $plan_fields = get_fields($plan_id) ?: [];

                            $plan_title = $plan_fields['plan_title'] ?? get_the_title($plan_id);
                            $plan_price = $plan_fields['price'] ?? '';
                            $plan_button = $plan_fields['button'] ?? [];
                            $value_text = trim((string) ($plan_fields['value_text'] ?? ''));
                            $plan_color = $plan_fields['background'] ?? '';
                            $text_color = $plan_fields['color_text'] ?? '';

                            $card_class = $plan_color ? 'plan-card--' . $plan_color : '';
                            ?>
                            <article
                                    class="plans-table__plan-card <?php echo esc_attr($card_class); ?>"
                                    <?php if (!empty($text_color)): ?>
                                        style="--plan-text-color: <?php echo esc_attr($text_color); ?>;"
                                    <?php endif; ?>
                            >
                                <?php if ($value_text !== ''): ?>
                                    <div class="plans-table__plan-badge">
                                        <?php echo esc_html($value_text); ?>
                                    </div>
                                <?php endif; ?>

                                <h3 class="plans-table__plan-title">
                                    <?php echo esc_html($plan_title); ?>
                                </h3>

                                <?php if (!empty($plan_price)): ?>
                                    <div class="plans-table__plan-price">
                                        <?php echo esc_html($plan_price); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($plan_button) && !empty($plan_button['url'])): ?>
                                    <a class="plans-table__plan-btn"
                                       href="<?php echo esc_url($plan_button['url']); ?>"
                                            <?php echo !empty($plan_button['target']) ? 'target="' . esc_attr($plan_button['target']) . '"' : ''; ?>>
                                        <?php echo esc_html($plan_button['title'] ?: 'Get Started'); ?>
                                    </a>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                        <?php wp_reset_postdata(); ?>
                    </div>
                </section>

                <?php endif; ?>

                <?php if (!empty($rows)): ?>
                    <table class="plans-table__table">
                        <tbody>
                        <?php foreach ($rows as $row): ?>
                            <?php
                            $label = $row['label'] ?? '';
                            $cells = $row['tablet_package'] ?? [];
                            $cells_count = !empty($cells) ? count($cells) : 0;
                            ?>
                            <tr>
                                <td class="plans-table__label">
                                    <?php echo esc_html($label); ?>
                                </td>

                                <?php if (!empty($cells)): ?>
                                    <?php foreach ($cells as $cell): ?>
                                        <td class="plans-table__cell">
                                            <?php echo $render_cell($cell); ?>
                                        </td>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <?php if ($cells_count < 3): ?>
                                    <?php for ($i = $cells_count; $i < 3; $i++): ?>
                                        <td class="plans-table__cell"></td>
                                    <?php endfor; ?>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </main>

<?php get_footer(); ?>