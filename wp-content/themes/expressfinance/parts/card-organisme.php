<div class="card border-0 shadow-sm h-100">
    <?php if (has_post_thumbnail()) : ?>
        <div class="card-img-top p-3 text-center">
            <?php the_post_thumbnail('org-card', ['class' => 'img-fluid', 'style' => 'max-height:80px;width:auto;']); ?>
        </div>
    <?php endif; ?>
    <div class="card-body">
        <h3 class="card-title fs-6 fw-bold"><?php the_title(); ?></h3>
        <?php $taeg = expressfinance_get_field('taeg'); ?>
        <?php if ($taeg) : ?>
            <p class="mb-1"><strong>TAEG :</strong> <?php echo esc_html($taeg); ?>%</p>
        <?php endif; ?>
        <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm">Voir la fiche</a>
    </div>
</div>
