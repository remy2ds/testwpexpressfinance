<?php
/**
 * MU-Plugin: Auto-create and update navigation menus for expressfinance.lu
 * Version: 1.0
 */
add_action('init', function () {
    $current_version = '2.0';
    $stored_version  = get_option('2ds_menu_version', '');

    if ($stored_version === $current_version) {
        return;
    }

    // ── Menu Principal ────────────────────────────────────
    $menu_name = 'Menu Principal';
    $menu      = wp_get_nav_menu_object($menu_name);
    if ($menu) {
        wp_delete_nav_menu($menu->term_id);
    }
    $menu_id = wp_create_nav_menu($menu_name);

    $nos_credits = wp_update_nav_menu_item($menu_id, 0, [
        'menu-item-title'  => 'Nos credits',
        'menu-item-url'    => home_url('/credits/'),
        'menu-item-status' => 'publish',
        'menu-item-type'   => 'custom',
    ]);

    $credit_items = [
        ['Pret personnel', '/credits/pret-personnel/', 'menu-icon-personal'],
        ['Credit voiture', '/credits/credit-voiture/', 'menu-icon-car'],
        ['Credit travaux', '/credits/credit-travaux/', 'menu-icon-renovation'],
        ['Credit energie', '/credits/credit-energie/', 'menu-icon-energy'],
        ['Regroupement', '/credits/regroupement-de-credits/', 'menu-icon-consolidation'],
        ['Credit hypothecaire', '/credits/credit-hypothecaire/', 'menu-icon-bank'],
    ];

    foreach ($credit_items as $item) {
        wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-title'     => $item[0],
            'menu-item-url'       => home_url($item[1]),
            'menu-item-status'    => 'publish',
            'menu-item-type'      => 'custom',
            'menu-item-parent-id' => $nos_credits,
            'menu-item-classes'   => $item[2],
        ]);
    }

    wp_update_nav_menu_item($menu_id, 0, [
        'menu-item-title'  => 'Organismes',
        'menu-item-url'    => home_url('/organismes/'),
        'menu-item-status' => 'publish',
        'menu-item-type'   => 'custom',
    ]);

    wp_update_nav_menu_item($menu_id, 0, [
        'menu-item-title'  => 'Guides',
        'menu-item-url'    => home_url('/guide-pratique/'),
        'menu-item-status' => 'publish',
        'menu-item-type'   => 'custom',
    ]);

    wp_update_nav_menu_item($menu_id, 0, [
        'menu-item-title'   => 'Simuler mon credit',
        'menu-item-url'     => home_url('/#content-sim'),
        'menu-item-status'  => 'publish',
        'menu-item-type'    => 'custom',
        'menu-item-classes' => 'menu-cta',
    ]);

    $locations = get_theme_mod('nav_menu_locations', []);
    $locations['header-menu'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);

    // ── Menu Footer ──────────────────────────────────────
    $footer_name = 'Menu Footer';
    $footer_menu = wp_get_nav_menu_object($footer_name);
    if ($footer_menu) {
        wp_delete_nav_menu($footer_menu->term_id);
    }
    $footer_id = wp_create_nav_menu($footer_name);

    $footer_items = [
        ['Nos credits', '/credits/'],
        ['Organismes', '/organismes/'],
        ['Guides pratiques', '/guide-pratique/'],
        ['FAQ', '/faq/'],
        ['A propos', '/a-propos/'],
        ['Contact', '/contact/'],
        ['Mentions legales', '/mentions-legales/'],
    ];

    foreach ($footer_items as $item) {
        wp_update_nav_menu_item($footer_id, 0, [
            'menu-item-title'  => $item[0],
            'menu-item-url'    => home_url($item[1]),
            'menu-item-status' => 'publish',
            'menu-item-type'   => 'custom',
        ]);
    }

    $locations['footer-menu'] = $footer_id;
    set_theme_mod('nav_menu_locations', $locations);

    update_option('2ds_menu_version', $current_version);
}, 99);
