<?php
$title    = get_field('avantages_title') ?: 'L\'avantage de choisir Credit Express';
$items    = get_field('avantages_items');
$cta_text = get_field('avantages_cta_text') ?: 'Simuler mon credit';
$cta_url  = get_field('avantages_cta_url') ?: '/';

if (empty($items) && is_admin()) {
    echo '<p class="text-muted text-center p-4">Ajoutez des avantages dans les champs ACF.</p>';
    return;
}
if (empty($items)) return;
?>
<section class="avantages-section py-4">
    <h2 class="text-center mb-4 fw-bold"><?php echo esc_html($title); ?></h2>
    <div class="row g-4">
        <?php foreach ($items as $item) : ?>
            <div class="col-md-6">
                <div class="d-flex gap-3 p-3 bg-light rounded-3">
                    <div class="fs-2 text-primary"><i class="bi <?php echo esc_attr($item['icon'] ?? 'bi-check-circle'); ?>"></i></div>
                    <div>
                        <h3 class="fs-6 fw-bold mb-1"><?php echo esc_html($item['titre']); ?></h3>
                        <p class="small text-muted mb-0"><?php echo esc_html($item['texte']); ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <p class="text-center mt-4">
        <a href="<?php echo esc_url($cta_url); ?>" class="btn btn-danger btn-lg fw-bold"><?php echo esc_html($cta_text); ?></a>
    </p>
</section>
