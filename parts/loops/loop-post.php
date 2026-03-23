<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-' . get_post_type() ); ?>>
    <div class="post-wrapper">
        <?php if ( has_post_thumbnail() ): ?>
            <div class="post-thumbnail">
                <a href="<?php echo esc_url( get_permalink() ); ?>">
                    <?php the_post_thumbnail(); ?>
                </a>
            </div>
        <?php endif; ?>
        <div class="post-content">
            <h3><?php the_title(); ?></h3>
        </div>
    </div>
</article>