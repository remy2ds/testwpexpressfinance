<?php
/**
 * inc/seo.php — Meta description, canonical, Open Graph, hreflang, title filters
 */

add_action('wp_head', function () {
    $desc = '';
    $title = '';
    $image = get_template_directory_uri() . '/assets/img/og-default.png';
    $url = '';
    $type = 'website';

    if (is_front_page()) {
        $title = 'Express Finance Luxembourg : simulateur et comparateur de credit | expressfinance.lu';
        $desc  = 'Simulez votre credit au Luxembourg : pret personnel, auto, travaux, regroupement. TAEG des 5,95%. Reponse en 24h. Courtier agree CSSF.';
        $url   = home_url('/');

    } elseif (is_singular('produit')) {
        $type  = 'product';
        $title = get_the_title() . ' au Luxembourg : taux et simulation | expressfinance.lu';
        $desc  = get_the_excerpt();
        if (! $desc) {
            $taeg = expressfinance_get_field('taeg_min');
            $mmin = expressfinance_get_field('montant_min');
            $mmax = expressfinance_get_field('montant_max');
            $desc = get_the_title() . ' au Luxembourg';
            if ($taeg) $desc .= ' des ' . $taeg . '% TAEG';
            if ($mmin && $mmax) $desc .= '. De ' . number_format($mmin, 0, ',', ' ') . ' a ' . number_format($mmax, 0, ',', ' ') . ' EUR';
            $desc .= '. Simulez en ligne, reponse rapide. Courtier agree CSSF.';
        }
        $url = get_permalink();
        if (has_post_thumbnail()) {
            $image = get_the_post_thumbnail_url(null, 'large');
        }

    } elseif (is_singular('organisme')) {
        $type  = 'article';
        $title = get_the_title() . ' : credit et taux | expressfinance.lu';
        $desc  = get_the_excerpt();
        if (! $desc) {
            $taeg = expressfinance_get_field('taeg');
            $desc = 'Decouvrez les offres de credit ' . get_the_title();
            if ($taeg) $desc .= ' des ' . $taeg . '% TAEG';
            $desc .= '. Conditions, taux, simulation au Luxembourg.';
        }
        $url = get_permalink();
        if (has_post_thumbnail()) {
            $image = get_the_post_thumbnail_url(null, 'large');
        }

    } elseif (is_singular('guide')) {
        $type  = 'article';
        $title = get_the_title() . ' | expressfinance.lu';
        $desc  = get_the_excerpt();
        if (! $desc) {
            $desc = get_the_title() . ' — Guide pratique credit Luxembourg par Express Finance, courtier agree CSSF.';
        }
        $url = get_permalink();

    } elseif (is_post_type_archive('produit')) {
        $title = 'Nos credits au Luxembourg : toutes nos solutions | expressfinance.lu';
        $desc  = 'Pret personnel, credit auto, travaux, regroupement de credits. Comparez les taux et simulez en ligne. TAEG des 5,95%.';
        $url   = get_post_type_archive_link('produit');

    } elseif (is_post_type_archive('organisme')) {
        $title = 'Organismes de credit au Luxembourg | expressfinance.lu';
        $desc  = 'Comparez les banques et organismes de credit : BGL, Spuerkeess, Raiffeisen, BIL, ING. Taux, conditions et avis.';
        $url   = get_post_type_archive_link('organisme');

    } elseif (is_post_type_archive('guide')) {
        $title = 'Guides pratiques credit Luxembourg | expressfinance.lu';
        $desc  = 'Tout savoir sur le credit : taux, fiscalite, documents, comparatifs. Guides rediges par des experts.';
        $url   = get_post_type_archive_link('guide');

    } elseif (is_page()) {
        $title = get_the_title() . ' | expressfinance.lu';
        $desc  = get_the_excerpt() ?: '';
        $url   = get_permalink();

    } else {
        $title = wp_get_document_title();
        $url   = home_url($_SERVER['REQUEST_URI'] ?? '/');
    }

    if (mb_strlen($desc) > 155) {
        $desc = mb_substr($desc, 0, 152) . '...';
    }

    if ($desc) {
        echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    }
    if ($url) {
        echo '<link rel="canonical" href="' . esc_url($url) . '">' . "\n";
    }
    if ($url) {
        echo '<link rel="alternate" hreflang="fr-lu" href="' . esc_url($url) . '">' . "\n";
        echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($url) . '">' . "\n";
    }

    echo '<meta property="og:locale" content="fr_LU">' . "\n";
    echo '<meta property="og:type" content="' . esc_attr($type) . '">' . "\n";
    if ($title) echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    if ($desc) echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    if ($url) echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:site_name" content="expressfinance.lu">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";

    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    if ($title) echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    if ($desc) echo '<meta name="twitter:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($image) . '">' . "\n";

}, 1);

// ── Filter document title ──────────────────────────────────
add_filter('document_title_parts', function ($title_parts) {
    if (is_front_page()) {
        $title_parts['title'] = 'Express Finance Luxembourg : simulateur et comparateur de credit';
        $title_parts['tagline'] = '';
    } elseif (is_singular('produit')) {
        $title_parts['title'] = get_the_title() . ' au Luxembourg : taux et simulation';
    } elseif (is_singular('organisme')) {
        $title_parts['title'] = get_the_title() . ' : credit et taux';
    } elseif (is_post_type_archive('produit')) {
        $title_parts['title'] = 'Nos credits au Luxembourg : toutes nos solutions';
    } elseif (is_post_type_archive('organisme')) {
        $title_parts['title'] = 'Organismes de credit au Luxembourg';
    } elseif (is_post_type_archive('guide')) {
        $title_parts['title'] = 'Guides pratiques credit Luxembourg';
    }
    return $title_parts;
});

add_filter('document_title_separator', function () {
    return '|';
});

add_filter('document_title_parts', function ($title_parts) {
    if (! is_front_page() && empty($title_parts['site'])) {
        $title_parts['site'] = 'expressfinance.lu';
    }
    return $title_parts;
}, 20);

// ── Fix lang attribute fr-FR → fr-LU ──────────────────────
add_filter('language_attributes', function ($output) {
    return str_replace('fr-FR', 'fr-LU', $output);
});

// ── Exclude dev pages from sitemap ─────────────────────────
add_filter('wp_sitemaps_posts_query_args', function ($args, $post_type) {
    if ($post_type === 'page') {
        $exclude_slugs = ['template', 'demos'];
        $exclude_ids = [];
        foreach ($exclude_slugs as $slug) {
            $page = get_page_by_path($slug);
            if ($page) $exclude_ids[] = $page->ID;
            $nested = get_page_by_path('template/' . $slug);
            if ($nested) $exclude_ids[] = $nested->ID;
        }
        if (! empty($exclude_ids)) {
            $args['post__not_in'] = array_merge(
                $args['post__not_in'] ?? [],
                $exclude_ids
            );
        }
    }
    return $args;
}, 10, 2);
