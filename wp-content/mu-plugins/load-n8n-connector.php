<?php
/**
 * MU-Plugin Loader: 2DS N8N Connector
 *
 * Charge le plugin 2DS N8N Connector en tant que mu-plugin.
 * Les mu-plugins sont charges automatiquement avant les plugins classiques,
 * ne peuvent pas etre desactives via l'admin, et n'ont pas de hooks activation/desactivation.
 *
 * @see https://github.com/2ds-DevRoot/xxx-VPS-N8N/tree/master/wp-plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/2ds-n8n-connector/2ds-n8n-connector.php';
