<?php
/**
 * inc/enqueue.php — Scripts & Styles
 * Auto-compile SCSS comme dans la LP (scssphp)
 */

// Auto-compilation SCSS au chargement (dev/alpha/beta)
add_action('init', function () {
    $theme_dir = get_template_directory();
    $scss_dir  = $theme_dir . '/assets/scss';
    $css_file  = $theme_dir . '/assets/css/theme.css';

    // Verifier si recompilation necessaire
    $needs_compile = !file_exists($css_file);

    if (!$needs_compile && is_dir($scss_dir)) {
        $css_time = filemtime($css_file);
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($scss_dir, RecursiveDirectoryIterator::SKIP_DOTS)
        );
        foreach ($iterator as $file) {
            if ($file->getExtension() === 'scss' && $file->getMTime() > $css_time) {
                $needs_compile = true;
                break;
            }
        }
    }

    if ($needs_compile && file_exists($scss_dir . '/styles.scss')) {
        $scssphp_path = $theme_dir . '/lib/scssphp-1.12.1/scss.inc.php';
        if (file_exists($scssphp_path)) {
            require_once $scssphp_path;
            if (file_exists($css_file)) {
                unlink($css_file);
            }
            try {
                $compiler = new ScssPhp\ScssPhp\Compiler();
                $compiler->setImportPaths([$scss_dir]);
                $compiler->setOutputStyle(ScssPhp\ScssPhp\OutputStyle::COMPRESSED);
                $scss_content = file_get_contents($scss_dir . '/styles.scss');
                $css = $compiler->compileString($scss_content)->getCss();
                $css_dir = dirname($css_file);
                if (!is_dir($css_dir)) {
                    mkdir($css_dir, 0755, true);
                }
                file_put_contents($css_file, $css);
            } catch (Exception $e) {
                error_log('expressfinance SCSS compile error: ' . $e->getMessage());
            }
        }
    }
});

add_action('wp_enqueue_scripts', function () {

    $ver = wp_get_theme()->get('Version');
    $theme_dir = get_template_directory();

    // ── CSS ──────────────────────────────────────────────
    // Bootstrap Icons (enqueue separement car scssphp perd le @font-face)
    wp_enqueue_style('bootstrap-icons',
        get_template_directory_uri() . '/assets/scss/bootstrap-icons/font/bootstrap-icons.min.css',
        [], '1.11.3'
    );

    // Theme principal (compile depuis SCSS via scssphp)
    if (file_exists($theme_dir . '/assets/css/theme.css')) {
        wp_enqueue_style('expressfinance-theme',
            get_template_directory_uri() . '/assets/css/theme.css',
            ['bootstrap-icons'], $ver
        );
    }

    // ── JS ───────────────────────────────────────────────
    // Bootstrap JS (accordion)
    wp_enqueue_script('bootstrap-js',
        get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js',
        [], '5.3.3', true
    );

    // Theme JS
    if (file_exists($theme_dir . '/assets/js/theme.js')) {
        wp_enqueue_script('expressfinance-theme-js',
            get_template_directory_uri() . '/assets/js/theme.js',
            [], $ver, true
        );
    }

    // Simulateur CSS/JS — charge sur produit, homepage, ou si bloc acf/simulateur present
    $load_sim = is_singular('produit') || is_front_page();
    if ( ! $load_sim && is_singular() ) {
        $post = get_queried_object();
        if ( $post && has_block( 'acf/simulateur', $post ) ) {
            $load_sim = true;
        }
    }

    if ( $load_sim ) {
        wp_enqueue_style('be2ds-sim-css',
            site_url('/simulator/css/sim.css'),
            ['expressfinance-theme'], '1.0'
        );
        // jQuery UI (slider)
        wp_enqueue_script('jquery-ui-slider',
            site_url('/simulator/js/jquery-ui.min.js'),
            ['jquery'], '1.0', true
        );
        // Nice Select (dropdown styling)
        wp_enqueue_script('nice-select',
            site_url('/simulator/js/jquery.nice-select.min.js'),
            ['jquery'], '1.0', true
        );
        // Simulateur DPI (legacy engine)
        wp_enqueue_script('dpi-sim-js',
            site_url('/simulator/js/dpi-Sim-plugins.js'),
            ['jquery', 'jquery-ui-slider', 'nice-select'], '1.0', true
        );
        // Simulateur PH (hypothecaire)
        wp_enqueue_script('dpi-sim-ph-js',
            site_url('/simulator/js/dpi-SimPH-plugins.js'),
            ['jquery', 'jquery-ui-slider', 'nice-select'], '1.0', true
        );
    }

});

/**
 * Admin : styles editeur Gutenberg
 */
add_action('enqueue_block_editor_assets', function () {
    $theme_dir = get_template_directory();
    if (file_exists($theme_dir . '/assets/css/theme.css')) {
        wp_enqueue_style('expressfinance-editor',
            get_template_directory_uri() . '/assets/css/theme.css',
            [], wp_get_theme()->get('Version')
        );
    }
});
