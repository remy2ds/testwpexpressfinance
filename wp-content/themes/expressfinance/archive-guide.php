<?php
get_template_part('parts/header');
get_template_part('parts/part-layout-open');
?>

<h1>Guides pratiques</h1>
<p class="text-muted">Tout savoir sur le credit au Luxembourg.</p>

<div class="row g-4">
    <?php while (have_posts()) : the_post(); ?>
        <div class="col-md-6 col-lg-4">
            <?php get_template_part('parts/card-guide'); ?>
        </div>
    <?php endwhile; ?>
</div>

<?php the_posts_pagination(); ?>

<?php
get_template_part('parts/part-layout-close');
get_template_part('parts/footer');
?>
