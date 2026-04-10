<?php
get_template_part('parts/header');
get_template_part('parts/part-layout-open');
?>

<?php while (have_posts()) : the_post(); ?>
    <article>
        <h1><?php the_title(); ?></h1>
        <div class="post-meta text-muted small mb-3">
            <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
            &bull; <?php echo expressfinance_reading_time(); ?> de lecture
        </div>
        <?php $reponse = expressfinance_get_field('reponse_directe'); ?>
        <?php if ($reponse) : ?>
            <div class="reponse-directe mb-4">
                <p><?php echo esc_html($reponse); ?></p>
            </div>
        <?php endif; ?>
        <div class="entry-content">
            <?php the_content(); ?>
        </div>
    </article>
<?php endwhile; ?>

<?php
get_template_part('parts/part-layout-close');
get_template_part('parts/footer');
?>
