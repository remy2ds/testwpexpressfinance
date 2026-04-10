<?php
/**
 * inc/schema.php — JSON-LD dynamique
 */
add_action('wp_head', function () {
    $schema = [];

    // ── Organization (toutes pages) ──────────────────────
    $schema[] = [
        '@type'       => 'Organization',
        'name'        => 'Express Finance',
        'legalName'   => 'FIMAX Sarl',
        'url'         => home_url(),
        'logo'        => get_template_directory_uri() . '/assets/img/logo-lu.png',
        'telephone'   => '+352-20-33-14-12',
        'address'     => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => '13 rue de Reims',
            'postalCode'      => 'L-2417',
            'addressLocality' => 'Luxembourg',
            'addressCountry'  => 'LU',
        ],
    ];

    // ── WebSite + SearchAction (homepage) ─────────────────
    if (is_front_page()) {
        $schema[] = [
            '@type'          => 'WebSite',
            'name'           => 'Credit Express',
            'url'            => home_url(),
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => home_url('/?s={search_term_string}'),
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    // ── LoanOrCredit + FinancialService (single-organisme) ─
    if (is_singular('organisme')) {
        $org_taeg        = expressfinance_get_field('taeg');
        $org_montant_min = expressfinance_get_field('montant_min');
        $org_montant_max = expressfinance_get_field('montant_max');
        $org_duree_min   = expressfinance_get_field('duree_min');
        $org_duree_max   = expressfinance_get_field('duree_max');
        $org_type        = expressfinance_get_field('type_organisme');
        $org_site_web    = expressfinance_get_field('site_web');
        $org_delai       = expressfinance_get_field('delai_reponse');

        $org_type_labels = [
            'banque'    => 'BankOrCreditUnion',
            'courtier'  => 'FinancialService',
            'organisme' => 'FinancialService',
        ];

        $provider = [
            '@type' => $org_type_labels[$org_type] ?? 'FinancialService',
            'name'  => get_the_title(),
            'url'   => $org_site_web ?: get_permalink(),
        ];
        if ($org_site_web) {
            $provider['sameAs'] = $org_site_web;
        }

        $loan = [
            '@type'    => 'LoanOrCredit',
            'name'     => 'Credit ' . get_the_title(),
            'loanType' => 'Pret a la consommation',
            'currency' => 'EUR',
            'provider' => $provider,
        ];

        if ($org_taeg) {
            $loan['annualPercentageRate'] = (float) $org_taeg;
        }
        if ($org_montant_min || $org_montant_max) {
            $loan['amount'] = ['@type' => 'MonetaryAmount', 'currency' => 'EUR'];
            if ($org_montant_min) $loan['amount']['minValue'] = (float) $org_montant_min;
            if ($org_montant_max) $loan['amount']['maxValue'] = (float) $org_montant_max;
        }
        if ($org_duree_min || $org_duree_max) {
            $loan['loanTerm'] = ['@type' => 'QuantitativeValue', 'unitCode' => 'MON'];
            if ($org_duree_min) $loan['loanTerm']['minValue'] = (int) $org_duree_min;
            if ($org_duree_max) $loan['loanTerm']['maxValue'] = (int) $org_duree_max;
        }

        $schema[] = $loan;
    }

    // ── FinancialProduct + LoanOrCredit (single-produit) ─
    if (is_singular('produit')) {
        $taeg_min      = expressfinance_get_field('taeg_min');
        $montant_min   = expressfinance_get_field('montant_min');
        $montant_max   = expressfinance_get_field('montant_max');
        $duree_min     = expressfinance_get_field('duree_min');
        $duree_max     = expressfinance_get_field('duree_max');
        $type_credit   = expressfinance_get_field('type_credit');
        $mensualite_ex = expressfinance_get_field('mensualite_exemple');
        $montant_ex    = expressfinance_get_field('montant_exemple');
        $duree_ex      = expressfinance_get_field('duree_exemple');

        $type_credit_labels = [
            'pret_personnel'    => 'Pret personnel',
            'pret_auto'         => 'Credit voiture',
            'pret_travaux'      => 'Credit travaux',
            'pret_energie'      => 'Credit energie',
            'regroupement'      => 'Regroupement de credits',
            'pret_hypothecaire' => 'Credit hypothecaire',
        ];

        $loan = [
            '@type'    => 'LoanOrCredit',
            'name'     => get_the_title(),
            'loanType' => $type_credit_labels[$type_credit] ?? 'Pret a la consommation',
            'currency' => 'EUR',
        ];

        if ($taeg_min) {
            $loan['annualPercentageRate'] = (float) $taeg_min;
        }
        if ($montant_min || $montant_max) {
            $loan['amount'] = ['@type' => 'MonetaryAmount', 'currency' => 'EUR'];
            if ($montant_min) $loan['amount']['minValue'] = (float) $montant_min;
            if ($montant_max) $loan['amount']['maxValue'] = (float) $montant_max;
        }
        if ($duree_min || $duree_max) {
            $loan['loanTerm'] = ['@type' => 'QuantitativeValue', 'unitCode' => 'MON'];
            if ($duree_min) $loan['loanTerm']['minValue'] = (int) $duree_min;
            if ($duree_max) $loan['loanTerm']['maxValue'] = (int) $duree_max;
        }
        if ($mensualite_ex && $montant_ex && $duree_ex) {
            $loan['description'] = sprintf(
                'Exemple representatif : %s EUR/mois pour %s EUR sur %d mois a %s%% TAEG — sous reserve d\'acceptation du dossier.',
                number_format((float) $mensualite_ex, 0, ',', ' '),
                number_format((float) $montant_ex, 0, ',', ' '),
                (int) $duree_ex,
                $taeg_min ?: 'N/A'
            );
        }

        $schema[] = $loan;

        $financial_product = [
            '@type'       => 'FinancialProduct',
            'name'        => get_the_title(),
            'url'         => get_permalink(),
            'description' => get_the_excerpt() ?: wp_trim_words(get_the_content(), 30, '...'),
            'provider'    => [
                '@type'     => 'Organization',
                'name'      => 'Credit Express',
                'legalName' => 'FIMAX Sarl',
                'url'       => home_url(),
            ],
            'category'    => $type_credit_labels[$type_credit] ?? 'Credit a la consommation',
        ];

        if (has_post_thumbnail()) {
            $financial_product['image'] = get_the_post_thumbnail_url(null, 'large');
        }
        if ($montant_min && $montant_max) {
            $financial_product['offers'] = [
                '@type'          => 'AggregateOffer',
                'priceCurrency'  => 'EUR',
                'lowPrice'       => (float) $montant_min,
                'highPrice'      => (float) $montant_max,
                'offerCount'     => 1,
            ];
        }

        $financial_product['interestRate'] = $taeg_min ? ((float) $taeg_min) . '%' : null;
        $financial_product = array_filter($financial_product, function ($v) {
            return $v !== null;
        });

        $schema[] = $financial_product;
    }

    // ── FAQPage (toute page avec bloc acf/faq-section) ───
    if (is_singular()) {
        $post_content = get_post_field('post_content', get_the_ID());
        if (has_block('acf/faq-section', $post_content)) {
            $blocks = parse_blocks($post_content);
            $faq_entities = [];

            foreach ($blocks as $block_data) {
                if ($block_data['blockName'] !== 'acf/faq-section') {
                    continue;
                }
                $faq_items = $block_data['attrs']['data']['faq_items'] ?? null;

                if (empty($faq_items) && function_exists('acf_setup_meta')) {
                    if (!empty($block_data['attrs']['data'])) {
                        acf_setup_meta($block_data['attrs']['data'], $block_data['attrs']['id'] ?? '', true);
                        $faq_items = get_field('faq_items');
                        acf_reset_meta($block_data['attrs']['id'] ?? '');
                    }
                }

                if (!empty($faq_items) && is_array($faq_items)) {
                    foreach ($faq_items as $item) {
                        if (!empty($item['question']) && !empty($item['answer'])) {
                            $faq_entities[] = [
                                '@type'          => 'Question',
                                'name'           => wp_strip_all_tags($item['question']),
                                'acceptedAnswer' => [
                                    '@type' => 'Answer',
                                    'text'  => wp_strip_all_tags($item['answer']),
                                ],
                            ];
                        }
                    }
                }
            }

            if (!empty($faq_entities)) {
                $schema[] = [
                    '@type'      => 'FAQPage',
                    'mainEntity' => $faq_entities,
                ];
            }
        }
    }

    // ── BreadcrumbList (toutes sauf homepage) ────────────
    if (!is_front_page()) {
        $items = [['@type' => 'ListItem', 'position' => 1,
                    'name' => 'Accueil', 'item' => home_url()]];

        if (is_singular('organisme')) {
            $items[] = ['@type' => 'ListItem', 'position' => 2,
                        'name' => 'Organismes', 'item' => home_url('/organismes/')];
            $items[] = ['@type' => 'ListItem', 'position' => 3,
                        'name' => get_the_title()];
        } elseif (is_singular('guide')) {
            $items[] = ['@type' => 'ListItem', 'position' => 2,
                        'name' => 'Guides', 'item' => home_url('/guide-pratique/')];
            $items[] = ['@type' => 'ListItem', 'position' => 3,
                        'name' => get_the_title()];
        } elseif (is_singular('produit')) {
            $items[] = ['@type' => 'ListItem', 'position' => 2,
                        'name' => 'Credits', 'item' => home_url('/credits/')];
            $items[] = ['@type' => 'ListItem', 'position' => 3,
                        'name' => get_the_title()];
        }

        $schema[] = [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }

    // Sortie JSON-LD
    if (!empty($schema)) {
        $output = ['@context' => 'https://schema.org'];
        if (count($schema) === 1) {
            $output = array_merge($output, $schema[0]);
        } else {
            $output['@graph'] = $schema;
        }
        echo '<script type="application/ld+json">' .
             wp_json_encode($output, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) .
             '</script>' . "\n";
    }
});
