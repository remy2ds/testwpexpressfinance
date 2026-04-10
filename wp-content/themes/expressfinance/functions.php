<?php
/**
 * Theme: expressfinance
 * functions.php — point d'entree
 */

// Charger les modules
require_once get_template_directory() . '/inc/cpt.php';
require_once get_template_directory() . '/inc/acf.php';
require_once get_template_directory() . '/inc/enqueue.php';
require_once get_template_directory() . '/inc/shortcodes.php';
require_once get_template_directory() . '/inc/blocks.php';
require_once get_template_directory() . '/inc/patterns.php';
require_once get_template_directory() . '/inc/schema.php';
require_once get_template_directory() . '/inc/seo.php';

/**
 * Theme setup
 */
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo', [
        'height'      => 104,
        'width'       => 203,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    add_theme_support('html5', [
        'search-form', 'comment-form', 'comment-list',
        'gallery', 'caption', 'style', 'script',
    ]);

    add_theme_support('editor-color-palette', [
        ['name' => 'Primary',   'slug' => 'primary',   'color' => '#c48f7d'],
        ['name' => 'Red CTA',   'slug' => 'red',       'color' => '#D30404'],
        ['name' => 'Secondary', 'slug' => 'secondary', 'color' => '#3c4d6c'],
        ['name' => 'Dark',      'slug' => 'dark',      'color' => '#1f2126'],
    ]);
    add_theme_support('disable-custom-colors');

    add_image_size('org-card',     400, 300, true);
    add_image_size('guide-card',   600, 400, true);
    add_image_size('product-hero', 800, 500, true);

    register_nav_menus([
        'header-menu' => 'Menu principal (header)',
        'footer-menu' => 'Menu footer (liens legaux)',
        'lang-menu'   => 'Selecteur de langue',
    ]);
});

/**
 * Auto-create required pages (runs once per missing page)
 */
add_action('init', function () {
    $pages = [
        'template' => 'Styleguide',
    ];
    foreach ($pages as $slug => $title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post([
                'post_title'   => $title,
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ]);
        }
    }
});

/**
 * Clean up WP nav menu classes — ne garder que l'essentiel
 */
add_filter('nav_menu_css_class', function ($classes, $item, $args) {
    $keep = ['menu-item'];
    if (in_array('current-menu-item', $classes))      $keep[] = 'is-active';
    if (in_array('current-page-ancestor', $classes))   $keep[] = 'is-active';
    if (in_array('current-menu-ancestor', $classes))   $keep[] = 'is-active';
    if (in_array('menu-item-has-children', $classes))  $keep[] = 'has-children';
    foreach ($classes as $cls) {
        if (strpos($cls, 'menu-icon-') === 0) {
            $keep[] = $cls;
        }
        if ($cls === 'menu-group-heading' || $cls === 'menu-cta') {
            $keep[] = $cls;
        }
    }
    return $keep;
}, 10, 3);

add_filter('nav_menu_item_id', '__return_empty_string');

/**
 * Inject icons into nav menu item titles
 */
add_filter('nav_menu_item_title', function ($title, $item) {
    $icon_map = [
        'menu-icon-personal'     => 'bi-wallet2',
        'menu-icon-car'          => 'bi-car-front',
        'menu-icon-renovation'   => 'bi-house-gear',
        'menu-icon-consolidation'=> 'bi-arrow-repeat',
        'menu-icon-energy'       => 'bi-lightning-charge',
        'menu-icon-calculator'   => 'bi-calculator',
        'menu-icon-bank'         => 'bi-bank',
        'menu-icon-chart'        => 'bi-graph-up',
        'menu-icon-grid'         => 'bi-grid',
    ];
    foreach ($item->classes as $cls) {
        if (isset($icon_map[$cls])) {
            return '<i class="bi ' . esc_attr($icon_map[$cls]) . ' menu-icon"></i>' . esc_html($title);
        }
    }
    return $title;
}, 10, 2);

add_filter('nav_menu_submenu_css_class', function () {
    return ['sub-menu'];
});

/**
 * Widget areas (sidebars)
 */
add_action('widgets_init', function () {
    register_sidebar([
        'name'          => 'Footer colonne 1',
        'id'            => 'footer-col-1',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ]);
    register_sidebar([
        'name'          => 'Footer colonne 2',
        'id'            => 'footer-col-2',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ]);
    register_sidebar([
        'name'          => 'Sidebar articles',
        'id'            => 'sidebar-blog',
        'before_widget' => '<aside class="maillage">',
        'after_widget'  => '</aside>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ]);
});
