<?php
$reponse = expressfinance_get_field('reponse_directe');
if (!$reponse && is_admin()) {
    echo '<p class="text-muted text-center p-3">Remplissez le champ "Reponse directe" dans les donnees produit/guide.</p>';
    return;
}
if (!$reponse) return;
?>
<div class="reponse-directe">
    <p><?php echo esc_html($reponse); ?></p>
</div>
