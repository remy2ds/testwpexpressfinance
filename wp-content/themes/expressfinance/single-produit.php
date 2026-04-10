<?php
/**
 * Single Produit (type de credit)
 */
get_template_part('parts/header');

$taeg_min     = expressfinance_get_field('taeg_min');
$montant_min  = expressfinance_get_field('montant_min');
$montant_max  = expressfinance_get_field('montant_max');
$duree_min    = expressfinance_get_field('duree_min');
$duree_max    = expressfinance_get_field('duree_max');
$type_credit  = expressfinance_get_field('type_credit');
$mensualite_ex = expressfinance_get_field('mensualite_exemple');
$montant_ex    = expressfinance_get_field('montant_exemple');
$duree_ex      = expressfinance_get_field('duree_exemple');
$sim_code      = expressfinance_get_field('sim_product_code') ?: get_post_meta(get_the_ID(), 'sim_product_code', true);

// Map type_credit → sim code
$type_to_sim = [
    'pret_personnel' => 'PAT',
    'pret_auto'      => 'PAnew',
    'pret_travaux'   => 'PT',
    'pret_energie'   => 'PE',
    'regroupement'   => 'REGR',
];
$sim_product = $sim_code ?: ($type_to_sim[$type_credit] ?? 'PAT');
?>

<main>
    <!-- Hero bar -->
    <section class="py-3" style="background:#01202C;color:#fff;">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h1 class="fs-4 fw-bold mb-1" style="color:#fff;"><?php the_title(); ?></h1>
                    <?php if ($taeg_min) : ?>
                        <span class="badge bg-warning text-dark">TAEG des <?php echo esc_html($taeg_min); ?>%</span>
                    <?php endif; ?>
                </div>
                <a href="#content-sim" class="btn btn-danger fw-bold">
                    <i class="bi bi-calculator me-1"></i> Simuler ce credit
                </a>
            </div>
        </div>
    </section>

    <!-- Simulateur -->
    <section id="content-sim" class="bg-light py-4 py-lg-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <?php get_template_part('parts/part-simulator', null, [
                        'product_code'  => $sim_product,
                        'product_title' => strtolower(get_the_title()),
                    ]); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Contenu editorial -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php while (have_posts()) : the_post(); ?>
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <!-- Disclaimer -->
    <div class="py-2 text-center bg-warning-subtle">
        <span class="fw-bold small">ATTENTION, EMPRUNTER DE L'ARGENT COUTE AUSSI DE L'ARGENT</span>
        <?php if ($mensualite_ex && $montant_ex && $duree_ex && $taeg_min) : ?>
            <p class="small text-muted mt-1 mb-0">
                Exemple : <?php echo number_format($montant_ex, 0, ',', ' '); ?> EUR sur <?php echo $duree_ex; ?> mois a <?php echo $taeg_min; ?>% TAEG
                = <?php echo number_format($mensualite_ex, 0, ',', ' '); ?> EUR/mois. Sous reserve d'acceptation.
            </p>
        <?php endif; ?>
    </div>
</main>

<?php get_template_part('parts/footer'); ?>
