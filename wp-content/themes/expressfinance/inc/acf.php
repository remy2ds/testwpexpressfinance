<?php
/**
 * inc/acf.php — ACF Field Groups
 * Requiert ACF Pro. Alternative : importer les JSON depuis acf-json/
 */

if (!function_exists('acf_add_local_field_group')) {
    return;
}

add_action('acf/init', function () {

    // ── Organisme : donnees financieres ──────────────────
    acf_add_local_field_group([
        'key'      => 'group_organisme',
        'title'    => 'Donnees organisme',
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'organisme']]],
        'position' => 'normal',
        'fields'   => [
            [
                'key'   => 'field_org_taeg',
                'label' => 'TAEG (%)',
                'name'  => 'taeg',
                'type'  => 'number',
                'step'  => 0.01,
                'min'   => 0,
                'max'   => 30,
                'instructions' => 'Taux TAEG affiche (ex: 4.54)',
            ],
            [
                'key'   => 'field_org_montant_min',
                'label' => 'Montant minimum (EUR)',
                'name'  => 'montant_min',
                'type'  => 'number',
                'min'   => 0,
            ],
            [
                'key'   => 'field_org_montant_max',
                'label' => 'Montant maximum (EUR)',
                'name'  => 'montant_max',
                'type'  => 'number',
                'min'   => 0,
            ],
            [
                'key'   => 'field_org_duree_min',
                'label' => 'Duree minimum (mois)',
                'name'  => 'duree_min',
                'type'  => 'number',
                'min'   => 1,
            ],
            [
                'key'   => 'field_org_duree_max',
                'label' => 'Duree maximum (mois)',
                'name'  => 'duree_max',
                'type'  => 'number',
                'min'   => 1,
            ],
            [
                'key'     => 'field_org_type',
                'label'   => 'Type organisme',
                'name'    => 'type_organisme',
                'type'    => 'select',
                'choices' => [
                    'banque'     => 'Banque',
                    'courtier'   => 'Courtier',
                    'organisme'  => 'Organisme de credit',
                ],
            ],
            [
                'key'   => 'field_org_site',
                'label' => 'Site web officiel',
                'name'  => 'site_web',
                'type'  => 'url',
                'instructions' => 'URL du site officiel (affiche en nofollow)',
            ],
            [
                'key'   => 'field_org_date_maj',
                'label' => 'Date MAJ taux',
                'name'  => 'date_maj_taux',
                'type'  => 'date_picker',
                'display_format' => 'd/m/Y',
                'return_format'  => 'Y-m-d',
            ],
            [
                'key'          => 'field_org_delai_reponse',
                'label'        => 'Delai de reponse',
                'name'         => 'delai_reponse',
                'type'         => 'text',
                'instructions' => 'Ex: 24h, 48h, 3-5 jours',
            ],
        ],
    ]);

    // ── Guide : reponse directe ──────────────────────────
    acf_add_local_field_group([
        'key'      => 'group_guide',
        'title'    => 'Donnees guide',
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'guide']]],
        'fields'   => [
            [
                'key'          => 'field_guide_reponse',
                'label'        => 'Reponse directe (GEO)',
                'name'         => 'reponse_directe',
                'type'         => 'textarea',
                'rows'         => 3,
                'instructions' => '40-60 mots. Resume factuel avec chiffres. Affiche en haut de page.',
            ],
        ],
    ]);

    // ── Produit : donnees credit ─────────────────────────
    acf_add_local_field_group([
        'key'      => 'group_produit',
        'title'    => 'Donnees produit credit',
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'produit']]],
        'fields'   => [
            [
                'key'   => 'field_prod_taeg_min',
                'label' => 'TAEG minimum (%)',
                'name'  => 'taeg_min',
                'type'  => 'number',
                'step'  => 0.01,
            ],
            [
                'key'   => 'field_prod_montant_min',
                'label' => 'Montant minimum (EUR)',
                'name'  => 'montant_min',
                'type'  => 'number',
            ],
            [
                'key'   => 'field_prod_montant_max',
                'label' => 'Montant maximum (EUR)',
                'name'  => 'montant_max',
                'type'  => 'number',
            ],
            [
                'key'   => 'field_prod_duree_min',
                'label' => 'Duree minimum (mois)',
                'name'  => 'duree_min',
                'type'  => 'number',
            ],
            [
                'key'   => 'field_prod_duree_max',
                'label' => 'Duree maximum (mois)',
                'name'  => 'duree_max',
                'type'  => 'number',
            ],
            [
                'key'   => 'field_prod_hero_img',
                'label' => 'Image hero produit',
                'name'  => 'hero_image',
                'type'  => 'image',
                'return_format' => 'array',
                'preview_size'  => 'product-hero',
            ],
            [
                'key'     => 'field_prod_type_credit',
                'label'   => 'Type de credit',
                'name'    => 'type_credit',
                'type'    => 'select',
                'choices' => [
                    'pret_personnel'    => 'Pret personnel',
                    'pret_auto'         => 'Credit voiture',
                    'pret_travaux'      => 'Credit travaux/renovation',
                    'pret_energie'      => 'Credit energie',
                    'regroupement'      => 'Regroupement de credits',
                    'pret_hypothecaire' => 'Credit hypothecaire',
                ],
                'default_value' => 'pret_personnel',
            ],
            [
                'key'          => 'field_prod_mensualite_exemple',
                'label'        => 'Mensualite exemple (EUR)',
                'name'         => 'mensualite_exemple',
                'type'         => 'number',
                'instructions' => 'Mensualite pour l\'exemple representatif',
            ],
            [
                'key'   => 'field_prod_montant_exemple',
                'label' => 'Montant exemple (EUR)',
                'name'  => 'montant_exemple',
                'type'  => 'number',
            ],
            [
                'key'   => 'field_prod_duree_exemple',
                'label' => 'Duree exemple (mois)',
                'name'  => 'duree_exemple',
                'type'  => 'number',
            ],
            [
                'key'          => 'field_prod_reponse',
                'label'        => 'Reponse directe (GEO)',
                'name'         => 'reponse_directe',
                'type'         => 'textarea',
                'rows'         => 3,
            ],
        ],
    ]);
});
