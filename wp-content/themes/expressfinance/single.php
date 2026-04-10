<?php
get_template_part('parts/header');
get_template_part('parts/part-layout-open');
?>

<?php while (have_posts()) : the_post(); ?>
    <article>
        <h1><?php the_title(); ?></h1>
        <div class="post-meta text-muted small mb-3">
            <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
        </div>
        <?php if (has_post_thumbnail()) : ?>
            <div class="post-thumbnail mb-4">
                <?php the_post_thumbnail('large'); ?>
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
