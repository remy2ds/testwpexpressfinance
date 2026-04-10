<div class="card border-0 shadow-sm h-100">
    <div class="card-body">
        <h3 class="card-title fs-6 fw-bold"><?php the_title(); ?></h3>
        <p class="card-text small text-muted"><?php echo get_the_excerpt(); ?></p>
        <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm">Lire le guide</a>
    </div>
</div>
