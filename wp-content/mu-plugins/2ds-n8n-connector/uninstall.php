<?php
/**
 * Nettoyage a la desinstallation du plugin.
 *
 * Supprime toutes les options et revoque l'Application Password cree.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Charger la classe pour revoquer l'Application Password
require_once __DIR__ . '/includes/class-app-password.php';
N8N_App_Password::revoke();

// Supprimer toutes les options du plugin
$options = [
    '2ds_n8n_webhook_url',
    '2ds_n8n_webhook_secret',
    '2ds_n8n_events',
    '2ds_n8n_app_password',
    '2ds_n8n_app_password_uuid',
    '2ds_n8n_app_password_user_id',
];

foreach ( $options as $option ) {
    delete_option( $option );
}
