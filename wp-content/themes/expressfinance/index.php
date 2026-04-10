<?php
get_template_part('parts/header');
get_template_part('parts/part-layout-open');
?>

<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <article class="mb-4">
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <div class="entry-excerpt"><?php the_excerpt(); ?></div>
        </article>
    <?php endwhile; ?>
    <?php the_posts_pagination(); ?>
<?php else : ?>
    <p>Aucun contenu trouve.</p>
<?php endif; ?>

<?php
get_template_part('parts/part-layout-close');
get_template_part('parts/footer');
?>
