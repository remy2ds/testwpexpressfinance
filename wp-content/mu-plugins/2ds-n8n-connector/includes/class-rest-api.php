<?php
/**
 * Endpoints REST custom pour le N8N Connector.
 *
 * - GET  /wp-json/2ds-n8n/v1/status  — statut du plugin (public)
 * - GET  /wp-json/2ds-n8n/v1/config  — config detaillee (admin auth)
 * - POST /wp-json/2ds-n8n/v1/test    — recevoir un ping depuis n8n
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class N8N_Rest_API {

    const NAMESPACE = '2ds-n8n/v1';

    public static function register_routes() {
        // Status : public
        register_rest_route( self::NAMESPACE, '/status', [
            'methods'             => 'GET',
            'callback'            => [ __CLASS__, 'get_status' ],
            'permission_callback' => '__return_true',
        ] );

        // Config : admin uniquement
        register_rest_route( self::NAMESPACE, '/config', [
            'methods'             => 'GET',
            'callback'            => [ __CLASS__, 'get_config' ],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );

        // Test : verification par secret
        register_rest_route( self::NAMESPACE, '/test', [
            'methods'             => 'POST',
            'callback'            => [ __CLASS__, 'handle_test' ],
            'permission_callback' => [ __CLASS__, 'verify_secret' ],
        ] );
    }

    /**
     * GET /status — verifier que le plugin est actif.
     */
    public static function get_status() {
        $events = get_option( '2ds_n8n_events', [] );

        return rest_ensure_response( [
            'active'         => true,
            'version'        => N8N_CONNECTOR_VERSION,
            'site_url'       => get_site_url(),
            'site_name'      => get_bloginfo( 'name' ),
            'events_enabled' => is_array( $events ) ? $events : [],
            'webhook_configured' => ! empty( get_option( '2ds_n8n_webhook_url', '' ) ),
        ] );
    }

    /**
     * GET /config — informations detaillees du site (authentifie).
     */
    public static function get_config() {
        $active_plugins = get_option( 'active_plugins', [] );
        $plugin_names   = array_map( function ( $p ) {
            return explode( '/', $p )[0];
        }, $active_plugins );

        // Detecter les plugins connus
        $known_plugins = [
            'wpml'    => false,
            'yoast'   => false,
            'rankmath' => false,
            'woocommerce' => false,
        ];
        foreach ( $active_plugins as $plugin ) {
            $p = strtolower( $plugin );
            if ( strpos( $p, 'sitepress-multilingual-cms' ) !== false || strpos( $p, 'wpml' ) !== false ) {
                $known_plugins['wpml'] = true;
            }
            if ( strpos( $p, 'wordpress-seo' ) !== false ) {
                $known_plugins['yoast'] = true;
            }
            if ( strpos( $p, 'seo-by-rank-math' ) !== false ) {
                $known_plugins['rankmath'] = true;
            }
            if ( strpos( $p, 'woocommerce' ) !== false ) {
                $known_plugins['woocommerce'] = true;
            }
        }

        // Types de posts publics
        $post_types = get_post_types( [ 'public' => true ], 'names' );

        // Taxonomies publiques
        $taxonomies = get_taxonomies( [ 'public' => true ], 'names' );

        // Langues WPML
        $languages = [];
        if ( $known_plugins['wpml'] && function_exists( 'icl_get_languages' ) ) {
            $wpml_langs = icl_get_languages( 'skip_missing=0' );
            $languages  = array_keys( $wpml_langs );
        }

        return rest_ensure_response( [
            'site_url'     => get_site_url(),
            'site_name'    => get_bloginfo( 'name' ),
            'wp_version'   => get_bloginfo( 'version' ),
            'php_version'  => phpversion(),
            'timezone'     => wp_timezone_string(),
            'locale'       => get_locale(),
            'post_types'   => array_values( $post_types ),
            'taxonomies'   => array_values( $taxonomies ),
            'plugins'      => $known_plugins,
            'languages'    => $languages,
            'connector'    => [
                'version'        => N8N_CONNECTOR_VERSION,
                'events_enabled' => get_option( '2ds_n8n_events', [] ),
                'webhook_url'    => get_option( '2ds_n8n_webhook_url', '' ),
            ],
        ] );
    }

    /**
     * POST /test — recevoir un ping depuis n8n (verifie par secret).
     */
    public static function handle_test( $request ) {
        return rest_ensure_response( [
            'status'   => 'ok',
            'site_url' => get_site_url(),
            'message'  => 'Connexion bidirectionnelle validee.',
            'received' => $request->get_json_params(),
        ] );
    }

    /**
     * Verifier le secret dans le header X-Webhook-Secret.
     */
    public static function verify_secret( $request ) {
        $expected = get_option( '2ds_n8n_webhook_secret', '' );
        $received = $request->get_header( 'X-Webhook-Secret' );

        if ( empty( $expected ) || empty( $received ) ) {
            return false;
        }

        return hash_equals( $expected, $received );
    }
}
