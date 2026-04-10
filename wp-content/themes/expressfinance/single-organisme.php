<?php
get_template_part('parts/header');
get_template_part('parts/part-layout-open');
?>

<?php while (have_posts()) : the_post(); ?>
    <article>
        <h1><?php the_title(); ?></h1>
        <?php
        $taeg     = expressfinance_get_field('taeg');
        $site_web = expressfinance_get_field('site_web');
        $type     = expressfinance_get_field('type_organisme');
        ?>
        <?php if ($taeg || $site_web) : ?>
            <div class="card border-0 shadow-sm p-4 mb-4">
                <?php if ($taeg) : ?>
                    <p><strong>TAEG :</strong> <?php echo esc_html($taeg); ?>%</p>
                <?php endif; ?>
                <?php if ($site_web) : ?>
                    <p><strong>Site :</strong> <a href="<?php echo esc_url($site_web); ?>" rel="nofollow noopener noreferrer" target="_blank"><?php echo esc_html($site_web); ?></a></p>
                <?php endif; ?>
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
