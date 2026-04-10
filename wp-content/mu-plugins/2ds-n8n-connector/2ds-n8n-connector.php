<?php
/**
 * Plugin Name: 2DS N8N Connector
 * Plugin URI:  https://github.com/2ds-DevRoot/xxx-VPS-N8N
 * Description: Connecte WordPress a n8n : webhooks sortants, Application Password auto, endpoints REST status/config.
 * Version:     1.0.0
 * Author:      2DS
 * Author URI:  https://2ds.be
 * License:     GPL-2.0-or-later
 * Text Domain: 2ds-n8n-connector
 * Requires at least: 5.6
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'N8N_CONNECTOR_VERSION', '1.0.0' );
define( 'N8N_CONNECTOR_FILE', __FILE__ );
define( 'N8N_CONNECTOR_DIR', plugin_dir_path( __FILE__ ) );
define( 'N8N_CONNECTOR_URL', plugin_dir_url( __FILE__ ) );

// Charger les classes
require_once N8N_CONNECTOR_DIR . 'includes/class-app-password.php';
require_once N8N_CONNECTOR_DIR . 'includes/class-settings.php';
require_once N8N_CONNECTOR_DIR . 'includes/class-webhooks.php';
require_once N8N_CONNECTOR_DIR . 'includes/class-rest-api.php';
require_once N8N_CONNECTOR_DIR . 'includes/class-rest-extensions.php';

/**
 * Auto-setup pour mu-plugin : generer secret + Application Password si absents.
 * Remplace register_activation_hook qui ne fonctionne pas en mu-plugin.
 */
add_action( 'init', function () {
    // Generer un secret partage si absent
    if ( ! get_option( '2ds_n8n_webhook_secret' ) ) {
        update_option( '2ds_n8n_webhook_secret', wp_generate_password( 40, false ) );
    }

    // Creer l'Application Password pour n8n si absent
    if ( ! get_option( '2ds_n8n_app_password_uuid' ) ) {
        N8N_App_Password::create_on_activation();
    }
}, 5 );

// Initialiser les composants
add_action( 'init', function () {
    N8N_Settings::init();
    N8N_Webhooks::init();
    N8N_Rest_Extensions::init();
} );

add_action( 'rest_api_init', function () {
    N8N_Rest_API::register_routes();
} );
