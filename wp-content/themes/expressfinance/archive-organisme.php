<?php
get_template_part('parts/header');
get_template_part('parts/part-layout-open');
?>

<h1>Organismes de credit</h1>
<p class="text-muted">Comparez les banques et organismes de credit au Luxembourg.</p>

<div class="row g-4">
    <?php while (have_posts()) : the_post(); ?>
        <div class="col-md-6 col-lg-4">
            <?php get_template_part('parts/card-organisme'); ?>
        </div>
    <?php endwhile; ?>
</div>

<?php the_posts_pagination(); ?>

<?php
get_template_part('parts/part-layout-close');
get_template_part('parts/footer');
?>
