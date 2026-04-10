<?php
/**
 * inc/blocks.php — ACF Blocks + helpers
 * Requiert ACF Pro avec acf_register_block_type()
 */

// ── Block category ─────────────────────────────────────
add_filter('block_categories_all', function ($categories) {
    array_unshift($categories, [
        'slug'  => 'expressfinance',
        'title' => 'Express Finance',
        'icon'  => 'money-alt',
    ]);
    return $categories;
});

// ── Helper: get_field fallback to get_post_meta ───────
function expressfinance_get_field($key, $post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    if (function_exists('get_field')) {
        return get_field($key, $post_id);
    }
    return get_post_meta($post_id, $key, true);
}

// ── Helper: reading time ───────────────────────────────
function expressfinance_reading_time($post_id = null) {
    $content    = get_post_field('post_content', $post_id ?: get_the_ID());
    $word_count = str_word_count(wp_strip_all_tags($content));
    $minutes    = max(1, ceil($word_count / 200));
    return $minutes . ' min';
}

// ── ACF blocks registration ────────────────────────────
add_action('acf/init', function () {

    if (!function_exists('acf_register_block_type')) {
        return;
    }

    $theme_dir = get_template_directory();

    // ── Product Summary ────────────────────────────────
    acf_register_block_type([
        'name'            => 'product-summary',
        'title'           => 'Resume Produit',
        'description'     => 'Resume du produit credit avec TAEG, conditions et CTA',
        'category'        => 'expressfinance',
        'icon'            => 'money-alt',
        'keywords'        => ['produit', 'taeg', 'credit', 'resume'],
        'post_types'      => ['produit'],
        'mode'            => 'preview',
        'render_template' => $theme_dir . '/blocks/product-summary/render.php',
        'supports'        => [
            'align'  => false,
            'anchor' => true,
        ],
    ]);

    // ── CTA Block ──────────────────────────────────────
    acf_register_block_type([
        'name'            => 'cta-block',
        'title'           => 'Bloc CTA',
        'description'     => 'Bloc appel a l\'action avec fond teal, titre, texte et bouton',
        'category'        => 'expressfinance',
        'icon'            => 'megaphone',
        'keywords'        => ['cta', 'bouton', 'action', 'simuler'],
        'post_types'      => ['produit', 'organisme', 'guide', 'post', 'page'],
        'mode'            => 'preview',
        'render_template' => $theme_dir . '/blocks/cta-block/render.php',
        'supports'        => [
            'align'  => ['wide', 'full'],
            'anchor' => true,
        ],
    ]);

    // ── Reponse Directe ────────────────────────────────
    acf_register_block_type([
        'name'            => 'reponse-directe',
        'title'           => 'Reponse Directe',
        'description'     => 'Encart GEO reponse directe avec fond vert',
        'category'        => 'expressfinance',
        'icon'            => 'format-quote',
        'keywords'        => ['reponse', 'directe', 'geo', 'resume'],
        'post_types'      => ['produit', 'guide'],
        'mode'            => 'preview',
        'render_template' => $theme_dir . '/blocks/reponse-directe/render.php',
        'supports'        => [
            'align'  => false,
            'anchor' => true,
        ],
    ]);

    // ── FAQ Section ────────────────────────────────────
    acf_register_block_type([
        'name'            => 'faq-section',
        'title'           => 'Section FAQ',
        'description'     => 'Accordion FAQ avec items editables',
        'category'        => 'expressfinance',
        'icon'            => 'editor-help',
        'keywords'        => ['faq', 'questions', 'accordion'],
        'post_types'      => ['page', 'produit', 'guide'],
        'mode'            => 'preview',
        'render_template' => $theme_dir . '/blocks/faq-section/render.php',
        'supports'        => [
            'align'  => ['wide', 'full'],
            'anchor' => true,
        ],
    ]);

    // ── Avantages Section ──────────────────────────────
    acf_register_block_type([
        'name'            => 'avantages-section',
        'title'           => 'Section Avantages',
        'description'     => 'Grille 2x2 d\'avantages avec icones et CTA',
        'category'        => 'expressfinance',
        'icon'            => 'awards',
        'keywords'        => ['avantages', 'benefices', 'grille'],
        'post_types'      => ['page', 'produit'],
        'mode'            => 'preview',
        'render_template' => $theme_dir . '/blocks/avantages-section/render.php',
        'supports'        => [
            'align'  => ['wide', 'full'],
            'anchor' => true,
        ],
    ]);

    // ── Simulateur ─────────────────────────────────────
    acf_register_block_type([
        'name'            => 'simulateur',
        'title'           => 'Simulateur de credit',
        'description'     => 'Simulateur de credit interactif avec calcul de mensualites en temps reel',
        'category'        => 'expressfinance',
        'icon'            => 'calculator',
        'keywords'        => ['simulateur', 'credit', 'calculette', 'mensualite'],
        'post_types'      => ['produit', 'page', 'post', 'guide'],
        'mode'            => 'preview',
        'render_template' => $theme_dir . '/blocks/simulateur/render.php',
        'supports'        => [
            'align'    => ['wide', 'full'],
            'anchor'   => true,
            'multiple' => false,
        ],
    ]);

    // ── Field group: Simulateur ──────────────────────
    acf_add_local_field_group([
        'key'      => 'group_block_simulateur',
        'title'    => 'Simulateur de credit',
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/simulateur']]],
        'fields'   => [
            [
                'key'           => 'field_sim_product_code',
                'label'         => 'Code produit simulateur',
                'name'          => 'product_code',
                'type'          => 'select',
                'choices'       => [
                    'PAT'        => 'Pret personnel (PAT)',
                    'PAnew'      => 'Voiture neuve (PAnew)',
                    'PAnewoccase'=> 'Occasion moins de 3 ans (PAnewoccase)',
                    'PAoccase'   => 'Occasion plus de 3 ans (PAoccase)',
                    'PT'         => 'Travaux renovation (PT)',
                    'PE'         => 'Travaux energie (PE)',
                    'REGR'       => 'Regroupement (REGR)',
                    'PH'         => 'Credit hypothecaire (PH)',
                    'PATCL'      => 'Pret personnel bareme legal (PATCL)',
                ],
                'default_value' => 'PAT',
                'instructions'  => 'Selectionnez le code produit CSV correspondant au type de credit.',
            ],
            [
                'key'           => 'field_sim_title',
                'label'         => 'Titre du simulateur',
                'name'          => 'sim_title',
                'type'          => 'text',
                'default_value' => '',
                'instructions'  => 'Laisser vide pour generer automatiquement "Simulez {titre du post}".',
            ],
        ],
    ]);

    // ── Field group: CTA Block ─────────────────────────
    acf_add_local_field_group([
        'key'      => 'group_block_cta',
        'title'    => 'Bloc CTA',
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/cta-block']]],
        'fields'   => [
            [
                'key'           => 'field_cta_heading',
                'label'         => 'Titre',
                'name'          => 'cta_heading',
                'type'          => 'text',
                'default_value' => 'Pret a realiser votre projet ?',
            ],
            [
                'key'           => 'field_cta_text',
                'label'         => 'Texte',
                'name'          => 'cta_text',
                'type'          => 'textarea',
                'rows'          => 2,
                'default_value' => 'Simulez votre credit et obtenez une reponse en 24h.',
            ],
            [
                'key'           => 'field_cta_button_text',
                'label'         => 'Texte du bouton',
                'name'          => 'cta_button_text',
                'type'          => 'text',
                'default_value' => 'Simuler mon credit',
            ],
            [
                'key'           => 'field_cta_button_url',
                'label'         => 'URL du bouton',
                'name'          => 'cta_button_url',
                'type'          => 'url',
                'default_value' => '/#content-sim',
            ],
        ],
    ]);

    // ── Field group: FAQ Section ───────────────────────
    acf_add_local_field_group([
        'key'      => 'group_block_faq',
        'title'    => 'Section FAQ',
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/faq-section']]],
        'fields'   => [
            [
                'key'           => 'field_faq_title',
                'label'         => 'Titre de la section',
                'name'          => 'faq_title',
                'type'          => 'text',
                'default_value' => 'Questions & Reponses',
            ],
            [
                'key'        => 'field_faq_items',
                'label'      => 'Questions',
                'name'       => 'faq_items',
                'type'       => 'repeater',
                'layout'     => 'block',
                'min'        => 1,
                'max'        => 20,
                'sub_fields' => [
                    [
                        'key'   => 'field_faq_question',
                        'label' => 'Question',
                        'name'  => 'question',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_faq_answer',
                        'label' => 'Reponse',
                        'name'  => 'answer',
                        'type'  => 'wysiwyg',
                        'toolbar' => 'basic',
                        'media_upload' => 0,
                    ],
                ],
            ],
        ],
    ]);

    // ── Field group: Avantages Section ─────────────────
    acf_add_local_field_group([
        'key'      => 'group_block_avantages',
        'title'    => 'Section Avantages',
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/avantages-section']]],
        'fields'   => [
            [
                'key'           => 'field_avantages_title',
                'label'         => 'Titre de la section',
                'name'          => 'avantages_title',
                'type'          => 'text',
                'default_value' => 'L\'avantage de choisir Express Finance',
            ],
            [
                'key'        => 'field_avantages_items',
                'label'      => 'Avantages',
                'name'       => 'avantages_items',
                'type'       => 'repeater',
                'layout'     => 'block',
                'min'        => 1,
                'max'        => 8,
                'sub_fields' => [
                    [
                        'key'   => 'field_avantage_icon',
                        'label' => 'Icone (classe Bootstrap Icons)',
                        'name'  => 'icon',
                        'type'  => 'text',
                        'instructions' => 'Ex: bi-hand-thumbs-up, bi-lightning, bi-clock, bi-person-check',
                        'default_value' => 'bi-hand-thumbs-up',
                    ],
                    [
                        'key'   => 'field_avantage_titre',
                        'label' => 'Titre',
                        'name'  => 'titre',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_avantage_texte',
                        'label' => 'Texte',
                        'name'  => 'texte',
                        'type'  => 'textarea',
                        'rows'  => 3,
                    ],
                ],
            ],
            [
                'key'           => 'field_avantages_cta_text',
                'label'         => 'Texte du bouton CTA',
                'name'          => 'avantages_cta_text',
                'type'          => 'text',
                'default_value' => 'Simuler mon credit',
            ],
            [
                'key'           => 'field_avantages_cta_url',
                'label'         => 'URL du bouton CTA',
                'name'          => 'avantages_cta_url',
                'type'          => 'url',
                'default_value' => '/',
            ],
        ],
    ]);
});

// ── Auto-insert H2 anchors for [toc] shortcode ────────
add_filter('the_content', function ($content) {
    if (is_admin() || !is_singular()) {
        return $content;
    }
    $counter = 0;
    $content = preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/si', function ($matches) use (&$counter) {
        $counter++;
        $attrs = $matches[1];
        if (strpos($attrs, 'id=') !== false) {
            return $matches[0];
        }
        return '<h2' . $attrs . ' id="section-' . $counter . '">' . $matches[2] . '</h2>';
    }, $content);
    return $content;
}, 1);
