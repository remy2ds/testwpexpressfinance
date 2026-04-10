<?php
/**
 * inc/cpt.php — Custom Post Types + Taxonomies
 * Express Finance : pret personnel, auto, travaux, regroupement, energie, hypothecaire
 */
add_action('init', function () {

    // ── CPT : Organisme ──────────────────────────────────
    register_post_type('organisme', [
        'labels' => [
            'name'               => 'Organismes',
            'singular_name'      => 'Organisme',
            'add_new'            => 'Ajouter un organisme',
            'add_new_item'       => 'Ajouter un organisme',
            'edit_item'          => 'Modifier l\'organisme',
            'new_item'           => 'Nouvel organisme',
            'view_item'          => 'Voir l\'organisme',
            'search_items'       => 'Rechercher un organisme',
            'not_found'          => 'Aucun organisme trouve',
            'not_found_in_trash' => 'Aucun organisme dans la corbeille',
            'all_items'          => 'Tous les organismes',
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'organismes', 'with_front' => false],
        'show_in_rest' => true,
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_icon'    => 'dashicons-bank',
        'menu_position' => 5,
    ]);

    // ── CPT : Guide ──────────────────────────────────────
    register_post_type('guide', [
        'labels' => [
            'name'               => 'Guides pratiques',
            'singular_name'      => 'Guide',
            'add_new'            => 'Ajouter un guide',
            'add_new_item'       => 'Ajouter un guide',
            'edit_item'          => 'Modifier le guide',
            'new_item'           => 'Nouveau guide',
            'view_item'          => 'Voir le guide',
            'search_items'       => 'Rechercher un guide',
            'not_found'          => 'Aucun guide trouve',
            'all_items'          => 'Tous les guides',
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'guide-pratique', 'with_front' => false],
        'show_in_rest' => true,
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_icon'    => 'dashicons-book-alt',
        'menu_position' => 6,
    ]);

    // ── CPT : Produit (type de credit) ───────────────────
    register_post_type('produit', [
        'labels' => [
            'name'               => 'Produits credit',
            'singular_name'      => 'Produit',
            'add_new'            => 'Ajouter un produit',
            'add_new_item'       => 'Ajouter un produit',
            'edit_item'          => 'Modifier le produit',
            'new_item'           => 'Nouveau produit',
            'view_item'          => 'Voir le produit',
            'search_items'       => 'Rechercher un produit',
            'not_found'          => 'Aucun produit trouve',
            'all_items'          => 'Tous les produits',
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'credits', 'with_front' => false],
        'show_in_rest' => true,
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_icon'    => 'dashicons-money-alt',
        'menu_position' => 7,
    ]);

    // ── Taxonomie : Format article ───────────────────────
    register_taxonomy('format_article', 'post', [
        'labels' => [
            'name'          => 'Formats',
            'singular_name' => 'Format',
            'add_new_item'  => 'Ajouter un format',
            'edit_item'     => 'Modifier le format',
            'search_items'  => 'Rechercher un format',
            'all_items'     => 'Tous les formats',
        ],
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => ['slug' => 'format'],
    ]);

    // Creer les termes par defaut
    $formats = ['standard', 'faq', 'video', 'comparatif'];
    foreach ($formats as $fmt) {
        if (!term_exists($fmt, 'format_article')) {
            wp_insert_term(ucfirst($fmt), 'format_article', ['slug' => $fmt]);
        }
    }

    // ── Expose meta fields in REST API ──────────────────────
    // type_credit values: pret_personnel, pret_auto, pret_travaux, regroupement, pret_energie, pret_hypothecaire
    $produit_fields = [
        'taeg_min'            => 'number',
        'taeg_max'            => 'number',
        'montant_min'         => 'number',
        'montant_max'         => 'number',
        'duree_min'           => 'number',
        'duree_max'           => 'number',
        'type_credit'         => 'string',
        'mensualite_exemple'  => 'number',
        'montant_exemple'     => 'number',
        'duree_exemple'       => 'number',
        'reponse_directe'     => 'string',
        'sim_product_code'    => 'string',
    ];
    foreach ($produit_fields as $key => $type) {
        register_post_meta('produit', $key, [
            'show_in_rest'  => true,
            'single'        => true,
            'type'          => $type,
            'auth_callback' => '__return_true',
        ]);
    }

    $organisme_fields = [
        'taeg'             => 'number',
        'montant_min'      => 'number',
        'montant_max'      => 'number',
        'duree_min'        => 'number',
        'duree_max'        => 'number',
        'type_organisme'   => 'string',
        'site_web'         => 'string',
        'delai_reponse'    => 'string',
    ];
    foreach ($organisme_fields as $key => $type) {
        register_post_meta('organisme', $key, [
            'show_in_rest'  => true,
            'single'        => true,
            'type'          => $type,
            'auth_callback' => '__return_true',
        ]);
    }

    $guide_fields = [
        'reponse_directe' => 'string',
    ];
    foreach ($guide_fields as $key => $type) {
        register_post_meta('guide', $key, [
            'show_in_rest'  => true,
            'single'        => true,
            'type'          => $type,
            'auth_callback' => '__return_true',
        ]);
    }
});
