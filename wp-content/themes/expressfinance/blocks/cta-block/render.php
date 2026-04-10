<?php
$heading = get_field('cta_heading') ?: 'Pret a realiser votre projet ?';
$text    = get_field('cta_text') ?: 'Simulez votre credit et obtenez une reponse en 24h.';
$btn_txt = get_field('cta_button_text') ?: 'Simuler mon credit';
$btn_url = get_field('cta_button_url') ?: '/#content-sim';
?>
<section class="cta-block" style="background:#5DB3B6;padding:3rem 1.5rem;border-radius:1rem;text-align:center;color:#fff;">
    <h2 style="color:#fff;"><?php echo esc_html($heading); ?></h2>
    <p><?php echo esc_html($text); ?></p>
    <a href="<?php echo esc_url($btn_url); ?>" class="btn btn-danger btn-lg fw-bold"><?php echo esc_html($btn_txt); ?></a>
    <p class="mt-2 small" style="opacity:.6;">Sous reserve d'acceptation du dossier</p>
</section>
