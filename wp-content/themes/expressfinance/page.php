<?php
get_template_part('parts/header');
get_template_part('parts/part-layout-open');
?>

<?php while (have_posts()) : the_post(); ?>
    <article>
        <h1><?php the_title(); ?></h1>
        <div class="entry-content">
            <?php the_content(); ?>
        </div>
    </article>
<?php endwhile; ?>

<?php
get_template_part('parts/part-layout-close');
get_template_part('parts/footer');
?>
