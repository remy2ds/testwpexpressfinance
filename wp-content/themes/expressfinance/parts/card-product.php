<div class="card border-0 shadow-sm h-100">
    <div class="card-body">
        <h3 class="card-title fs-6 fw-bold"><?php the_title(); ?></h3>
        <?php $taeg = expressfinance_get_field('taeg_min'); ?>
        <?php if ($taeg) : ?>
            <span class="badge bg-primary">Des <?php echo esc_html($taeg); ?>% TAEG</span>
        <?php endif; ?>
        <p class="card-text small text-muted mt-2"><?php echo get_the_excerpt(); ?></p>
        <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm">En savoir plus</a>
    </div>
</div>
