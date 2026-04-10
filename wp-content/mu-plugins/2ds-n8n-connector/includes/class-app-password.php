<?php
/**
 * Auto-creation d'un utilisateur service et Application Password pour n8n.
 *
 * A l'activation du plugin, cree un utilisateur dedie "n8n-service"
 * avec le role Editor et genere un Application Password pour que n8n
 * puisse utiliser l'API REST WordPress sans toucher aux comptes admin.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class N8N_App_Password {

    const APP_NAME       = 'n8n-connector';
    const SERVICE_USER   = 'francis';
    const SERVICE_EMAIL  = 'francis@2ds.be';
    const SERVICE_ROLE   = 'editor';
    const OPTION_UUID     = '2ds_n8n_app_password_uuid';
    const OPTION_PASSWORD = '2ds_n8n_app_password';
    const OPTION_USER_ID  = '2ds_n8n_app_password_user_id';

    /**
     * Creer l'utilisateur service + Application Password a l'activation du plugin.
     */
    public static function create_on_activation() {
        // Verifier que la fonctionnalite existe (WP 5.6+)
        if ( ! class_exists( 'WP_Application_Passwords' ) ) {
            return;
        }

        // Ne pas recreer si deja existant
        if ( get_option( self::OPTION_UUID ) ) {
            return;
        }

        // Creer ou recuperer l'utilisateur service
        $user_id = self::ensure_service_user();
        if ( ! $user_id ) {
            return;
        }

        // Verifier qu'il n'y a pas deja un app password "n8n-connector" pour cet user
        $existing = WP_Application_Passwords::get_user_application_passwords( $user_id );
        foreach ( $existing as $app ) {
            if ( $app['name'] === self::APP_NAME ) {
                update_option( self::OPTION_UUID, $app['uuid'] );
                update_option( self::OPTION_USER_ID, $user_id );
                return;
            }
        }

        // Creer le nouveau Application Password
        $result = WP_Application_Passwords::create_new_application_password(
            $user_id,
            [
                'name' => self::APP_NAME,
            ]
        );

        if ( is_wp_error( $result ) ) {
            error_log( '[2DS N8N Connector] Erreur creation Application Password: ' . $result->get_error_message() );
            return;
        }

        list( $password, $info ) = $result;

        update_option( self::OPTION_PASSWORD, $password );
        update_option( self::OPTION_UUID, $info['uuid'] );
        update_option( self::OPTION_USER_ID, $user_id );

        $user = get_user_by( 'ID', $user_id );
        error_log( '[2DS N8N Connector] Application Password cree pour ' . $user->user_login . ' (role: ' . self::SERVICE_ROLE . ')' );
    }

    /**
     * Creer l'utilisateur service s'il n'existe pas, ou le recuperer.
     */
    private static function ensure_service_user() {
        $user = get_user_by( 'login', self::SERVICE_USER );

        if ( $user ) {
            return $user->ID;
        }

        // Creer l'utilisateur avec un mot de passe aleatoire (jamais utilise directement)
        $random_pass = wp_generate_password( 40, true, true );

        $user_id = wp_insert_user( [
            'user_login'   => self::SERVICE_USER,
            'user_pass'    => $random_pass,
            'user_email'   => self::SERVICE_EMAIL,
            'display_name' => 'Francis',
            'role'         => self::SERVICE_ROLE,
        ] );

        if ( is_wp_error( $user_id ) ) {
            error_log( '[2DS N8N Connector] Erreur creation utilisateur service: ' . $user_id->get_error_message() );
            return null;
        }

        error_log( '[2DS N8N Connector] Utilisateur service cree: ' . self::SERVICE_USER . ' (ID=' . $user_id . ')' );

        return $user_id;
    }

    /**
     * Revoquer l'Application Password et supprimer l'utilisateur service.
     */
    public static function revoke() {
        if ( ! class_exists( 'WP_Application_Passwords' ) ) {
            return;
        }

        $uuid    = get_option( self::OPTION_UUID );
        $user_id = get_option( self::OPTION_USER_ID );

        if ( $uuid && $user_id ) {
            WP_Application_Passwords::delete_application_password( $user_id, $uuid );
        }

        // Supprimer l'utilisateur service (reassigner son contenu a l'admin ID 1)
        $service_user = get_user_by( 'login', self::SERVICE_USER );
        if ( $service_user ) {
            require_once ABSPATH . 'wp-admin/includes/user.php';
            wp_delete_user( $service_user->ID, 1 );
            error_log( '[2DS N8N Connector] Utilisateur service supprime: ' . self::SERVICE_USER );
        }
    }

    /**
     * Recuperer le mot de passe stocke (pour affichage dans les settings).
     */
    public static function get_stored_password() {
        return get_option( self::OPTION_PASSWORD, '' );
    }

    /**
     * Recuperer le login de l'utilisateur service.
     */
    public static function get_username() {
        $user_id = get_option( self::OPTION_USER_ID );
        if ( ! $user_id ) {
            return '';
        }
        $user = get_user_by( 'ID', $user_id );
        return $user ? $user->user_login : '';
    }
}
