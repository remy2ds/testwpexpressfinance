<?php
$post_id = get_the_ID();
$taeg_min     = expressfinance_get_field('taeg_min', $post_id);
$montant_min  = expressfinance_get_field('montant_min', $post_id);
$montant_max  = expressfinance_get_field('montant_max', $post_id);
$duree_min    = expressfinance_get_field('duree_min', $post_id);
$duree_max    = expressfinance_get_field('duree_max', $post_id);
$type_credit  = expressfinance_get_field('type_credit', $post_id);
$mensualite_ex = expressfinance_get_field('mensualite_exemple', $post_id);
$montant_ex    = expressfinance_get_field('montant_exemple', $post_id);
$duree_ex      = expressfinance_get_field('duree_exemple', $post_id);

// Preview fallback
if (is_admin() && !$taeg_min) {
    $taeg_min = '4.54';
    $montant_min = 1000;
    $montant_max = 200000;
}
?>
<div class="product-summary card border-0 shadow p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <h2 class="fs-4 fw-bold mb-2"><?php the_title(); ?></h2>
            <?php if ($taeg_min) : ?>
                <div class="fs-2 fw-bold text-primary"><?php echo esc_html($taeg_min); ?>% <span class="fs-6 fw-normal text-muted">TAEG</span></div>
            <?php endif; ?>
        </div>
        <a href="#content-sim" class="btn btn-danger btn-lg fw-bold">
            <i class="bi bi-calculator me-1"></i> Simuler ce credit
        </a>
    </div>

    <?php if ($montant_min || $duree_min) : ?>
        <table class="table table-sm mt-3 mb-0">
            <tbody>
                <?php if ($montant_min && $montant_max) : ?>
                    <tr><td class="text-muted">Montant</td><td class="fw-bold"><?php echo number_format($montant_min, 0, ',', ' '); ?> — <?php echo number_format($montant_max, 0, ',', ' '); ?> EUR</td></tr>
                <?php endif; ?>
                <?php if ($duree_min && $duree_max) : ?>
                    <tr><td class="text-muted">Duree</td><td class="fw-bold"><?php echo $duree_min; ?> — <?php echo $duree_max; ?> mois</td></tr>
                <?php endif; ?>
                <?php if ($mensualite_ex && $montant_ex && $duree_ex) : ?>
                    <tr><td class="text-muted">Exemple</td><td class="fw-bold"><?php echo number_format($mensualite_ex, 0, ',', ' '); ?> EUR/mois pour <?php echo number_format($montant_ex, 0, ',', ' '); ?> EUR sur <?php echo $duree_ex; ?> mois</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
