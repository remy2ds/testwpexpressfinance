<?php
/**
 * Page de settings admin pour le N8N Connector.
 *
 * Ajoute un sous-menu dans Settings > N8N Connector
 * avec les champs : webhook URL, secret, evenements, Application Password.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class N8N_Settings {

    const OPTION_GROUP = '2ds_n8n_settings';

    /**
     * Liste des evenements supportes avec labels.
     */
    public static function get_available_events() {
        return [
            'post_published'    => 'Post publie',
            'post_updated'      => 'Post mis a jour',
            'post_deleted'      => 'Post supprime',
            'page_published'    => 'Page publiee',
            'page_updated'      => 'Page mise a jour',
            'media_uploaded'    => 'Media uploade',
            'category_created'  => 'Categorie creee',
            'category_updated'  => 'Categorie mise a jour',
        ];
    }

    public static function init() {
        if ( ! is_admin() ) {
            return;
        }

        add_action( 'admin_menu', [ __CLASS__, 'add_menu' ] );
        add_action( 'admin_init', [ __CLASS__, 'register_settings' ] );
        add_action( 'wp_ajax_n8n_test_connection', [ __CLASS__, 'ajax_test_connection' ] );
    }

    public static function add_menu() {
        add_options_page(
            'N8N Connector',
            'N8N Connector',
            'manage_options',
            '2ds-n8n-connector',
            [ __CLASS__, 'render_page' ]
        );
    }

    public static function render_page() {
        include N8N_CONNECTOR_DIR . 'admin/settings-page.php';
    }

    public static function register_settings() {
        // Webhook URL
        register_setting( self::OPTION_GROUP, '2ds_n8n_webhook_url', [
            'type'              => 'string',
            'sanitize_callback' => 'esc_url_raw',
            'default'           => '',
        ] );

        // Secret (genere a l'activation, modifiable)
        register_setting( self::OPTION_GROUP, '2ds_n8n_webhook_secret', [
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => '',
        ] );

        // Evenements actifs (array de clefs)
        register_setting( self::OPTION_GROUP, '2ds_n8n_events', [
            'type'              => 'array',
            'sanitize_callback' => [ __CLASS__, 'sanitize_events' ],
            'default'           => [],
        ] );

        // Section connexion
        add_settings_section(
            '2ds_n8n_section_connection',
            'Connexion N8N',
            function () {
                echo '<p>Configurez l\'URL du webhook n8n et le secret d\'authentification.</p>';
            },
            '2ds-n8n-connector'
        );

        add_settings_field(
            '2ds_n8n_webhook_url',
            'Webhook URL',
            [ __CLASS__, 'render_field_url' ],
            '2ds-n8n-connector',
            '2ds_n8n_section_connection'
        );

        add_settings_field(
            '2ds_n8n_webhook_secret',
            'Secret partage',
            [ __CLASS__, 'render_field_secret' ],
            '2ds-n8n-connector',
            '2ds_n8n_section_connection'
        );

        // Section evenements
        add_settings_section(
            '2ds_n8n_section_events',
            'Evenements',
            function () {
                echo '<p>Selectionnez les evenements WordPress a envoyer vers n8n.</p>';
            },
            '2ds-n8n-connector'
        );

        add_settings_field(
            '2ds_n8n_events',
            'Evenements actifs',
            [ __CLASS__, 'render_field_events' ],
            '2ds-n8n-connector',
            '2ds_n8n_section_events'
        );

        // Section Application Password
        add_settings_section(
            '2ds_n8n_section_app_password',
            'Application Password (pour n8n)',
            function () {
                echo '<p>Ce mot de passe permet a n8n d\'acceder a l\'API REST WordPress. ';
                echo 'Copiez-le dans le credential <code>wordpressApi</code> cote n8n.</p>';
            },
            '2ds-n8n-connector'
        );

        add_settings_field(
            '2ds_n8n_app_password_display',
            'Identifiants',
            [ __CLASS__, 'render_field_app_password' ],
            '2ds-n8n-connector',
            '2ds_n8n_section_app_password'
        );
    }

    // --- Rendu des champs ---

    public static function render_field_url() {
        $value = get_option( '2ds_n8n_webhook_url', '' );
        echo '<input type="text" name="2ds_n8n_webhook_url" value="' . esc_attr( $value ) . '" ';
        echo 'class="regular-text code" placeholder="https://xxxXPR.cloud2ds.be/webhook/wp-events" />';
        echo '<p class="description">URL complete du Webhook Trigger dans votre workflow n8n (ex: https://xxxXPR.cloud2ds.be/webhook/wp-events).</p>';
    }

    public static function render_field_secret() {
        $value = get_option( '2ds_n8n_webhook_secret', '' );
        echo '<input type="text" name="2ds_n8n_webhook_secret" value="' . esc_attr( $value ) . '" ';
        echo 'class="regular-text code" />';
        echo '<p class="description">Modifiable : utilisez le meme secret sur tous les WordPress pointant vers le meme VPS n8n.</p>';
    }

    public static function render_field_events() {
        $active_events = get_option( '2ds_n8n_events', [] );
        if ( ! is_array( $active_events ) ) {
            $active_events = [];
        }

        foreach ( self::get_available_events() as $key => $label ) {
            $checked = in_array( $key, $active_events, true ) ? 'checked' : '';
            echo '<label style="display:block;margin-bottom:6px;">';
            echo '<input type="checkbox" name="2ds_n8n_events[]" value="' . esc_attr( $key ) . '" ' . $checked . ' /> ';
            echo esc_html( $label );
            echo '</label>';
        }
    }

    public static function render_field_app_password() {
        $password = N8N_App_Password::get_stored_password();
        $username = N8N_App_Password::get_username();

        if ( $password ) {
            echo '<table class="form-table" style="margin:0;">';
            echo '<tr><th style="padding:4px 10px 4px 0;">URL</th><td><code>' . esc_html( get_site_url() ) . '</code></td></tr>';
            echo '<tr><th style="padding:4px 10px 4px 0;">Username</th><td><code>' . esc_html( $username ) . '</code></td></tr>';
            echo '<tr><th style="padding:4px 10px 4px 0;">Password</th><td>';
            echo '<input type="text" value="' . esc_attr( $password ) . '" class="regular-text code" readonly id="n8n-app-password" />';
            echo ' <button type="button" class="button button-secondary" onclick="navigator.clipboard.writeText(document.getElementById(\'n8n-app-password\').value);this.textContent=\'Copie !\';">Copier</button>';
            echo '</td></tr>';
            echo '</table>';
        } else {
            echo '<p><em>Aucun Application Password genere. Le plugin va en creer un automatiquement au prochain chargement.</em></p>';
        }
    }

    /**
     * Sanitize la liste des evenements.
     */
    public static function sanitize_events( $input ) {
        if ( ! is_array( $input ) ) {
            return [];
        }
        $valid_keys = array_keys( self::get_available_events() );
        return array_values( array_intersect( $input, $valid_keys ) );
    }

    /**
     * AJAX : tester la connexion vers le webhook n8n.
     */
    public static function ajax_test_connection() {
        check_ajax_referer( '2ds_n8n_test_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Permission refusee.' );
        }

        $url    = get_option( '2ds_n8n_webhook_url', '' );
        $secret = get_option( '2ds_n8n_webhook_secret', '' );

        if ( empty( $url ) ) {
            wp_send_json_error( 'Webhook URL non configuree.' );
        }

        $response = wp_remote_post( $url, [
            'body'    => wp_json_encode( [
                'site_url'  => get_site_url(),
                'site_name' => get_bloginfo( 'name' ),
                'event'     => 'test_connection',
                'timestamp' => current_time( 'c' ),
                'data'      => [
                    'message' => 'Test de connexion depuis ' . get_site_url(),
                    'plugin_version' => N8N_CONNECTOR_VERSION,
                ],
            ] ),
            'headers' => [
                'Content-Type'     => 'application/json',
                'X-Webhook-Secret' => $secret,
                'X-WP-Site'        => get_site_url(),
            ],
            'timeout' => 15,
        ] );

        if ( is_wp_error( $response ) ) {
            wp_send_json_error( 'Erreur: ' . $response->get_error_message() );
        }

        $code = wp_remote_retrieve_response_code( $response );

        if ( $code >= 200 && $code < 300 ) {
            wp_send_json_success( 'Connexion reussie (HTTP ' . $code . ').' );
        } else {
            wp_send_json_error( 'Reponse n8n: HTTP ' . $code );
        }
    }
}
