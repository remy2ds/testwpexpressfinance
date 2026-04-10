<?php
/**
 * inc/shortcodes.php — Shortcodes
 */

// ── [simulateur] — Placeholder pour le simulateur de credit ──
add_shortcode('simulateur', function ($atts) {
    $atts = shortcode_atts([
        'style' => 'default',
    ], $atts);

    $class = 'simulator-placeholder';
    if ($atts['style'] === 'hero') {
        $class .= ' simulator-placeholder-hero';
    }

    ob_start();
    ?>
    <div class="<?php echo esc_attr($class); ?>">
        <i class="bi bi-calculator"></i>
        <span>Simulateur de credit</span>
        <small>Calcul de mensualites en temps reel</small>
    </div>
    <?php
    return ob_get_clean();
});

// ── [toc] — Table des matieres auto-generee ─────────────────
add_shortcode('toc', function ($atts) {
    $atts = shortcode_atts([
        'title' => 'Sommaire',
    ], $atts);

    $post = get_post();
    if (!$post) {
        return '';
    }

    preg_match_all('/<h2[^>]*>(.*?)<\/h2>/si', $post->post_content, $matches);
    if (empty($matches[1])) {
        return '';
    }

    $items = [];
    foreach ($matches[1] as $heading) {
        $items[] = wp_strip_all_tags($heading);
    }

    ob_start();
    ?>
    <nav class="toc" aria-label="<?php echo esc_attr($atts['title']); ?>">
        <strong><?php echo esc_html($atts['title']); ?></strong>
        <ol>
            <?php foreach ($items as $i => $item) : ?>
            <li><a href="#section-<?php echo $i + 1; ?>"><?php echo esc_html($item); ?></a></li>
            <?php endforeach; ?>
        </ol>
    </nav>
    <?php
    return ob_get_clean();
});
