<?php
/**
 * Template de la page Settings > N8N Connector.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$webhook_url   = get_option( '2ds_n8n_webhook_url', '' );
$webhook_secret = get_option( '2ds_n8n_webhook_secret', '' );
$active_events = get_option( '2ds_n8n_events', [] );
if ( ! is_array( $active_events ) ) {
    $active_events = [];
}
$app_password  = N8N_App_Password::get_stored_password();
$app_username  = N8N_App_Password::get_username();
$all_events    = N8N_Settings::get_available_events();
?>
<div class="wrap">
    <h1>2DS N8N Connector</h1>

    <form method="post" action="options.php">
        <?php settings_fields( N8N_Settings::OPTION_GROUP ); ?>

        <h2>Connexion N8N</h2>
        <p>Configurez l'URL du webhook n8n et le secret d'authentification.</p>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><label for="2ds_n8n_webhook_url">Webhook URL</label></th>
                <td>
                    <input type="text" id="2ds_n8n_webhook_url" name="2ds_n8n_webhook_url"
                           value="<?php echo esc_attr( $webhook_url ); ?>"
                           style="pointer-events:auto !important; user-select:text !important; opacity:1 !important; background:#fff !important; color:#1d2327 !important; position:relative; z-index:10; width:400px;"
                           placeholder="https://xxxXPR.cloud2ds.be/webhook/wp-events" />
                    <p class="description">URL complete du Webhook Trigger dans votre workflow n8n.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="2ds_n8n_webhook_secret">Secret partage</label></th>
                <td>
                    <input type="text" id="2ds_n8n_webhook_secret" name="2ds_n8n_webhook_secret"
                           value="<?php echo esc_attr( $webhook_secret ); ?>"
                           class="regular-text code" />
                    <button type="button" class="button button-secondary" id="n8n-regen-secret">
                        Regenerer
                    </button>
                    <button type="button" class="button button-secondary"
                            onclick="navigator.clipboard.writeText(document.getElementById('2ds_n8n_webhook_secret').value);this.textContent='Copie !';">
                        Copier
                    </button>
                    <p class="description">
                        Genere automatiquement. <strong>Modifiable</strong> : utilisez le meme secret sur tous les WordPress qui pointent vers le meme VPS n8n.
                        Copiez cette valeur dans le noeud &laquo; Verifier Secret &raquo; du workflow n8n.
                    </p>
                </td>
            </tr>
        </table>

        <h2>Evenements</h2>
        <p>Selectionnez les evenements WordPress a envoyer vers n8n.</p>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row">Evenements actifs</th>
                <td>
                    <?php foreach ( $all_events as $key => $label ) :
                        $checked = in_array( $key, $active_events, true ) ? 'checked' : '';
                    ?>
                        <label style="display:block;margin-bottom:6px;">
                            <input type="checkbox" name="2ds_n8n_events[]"
                                   value="<?php echo esc_attr( $key ); ?>" <?php echo $checked; ?> />
                            <?php echo esc_html( $label ); ?>
                        </label>
                    <?php endforeach; ?>
                </td>
            </tr>
        </table>

        <h2>Application Password (pour n8n)</h2>
        <p>Ce mot de passe permet a n8n d'acceder a l'API REST WordPress.
           Copiez-le dans le credential <code>wordpressApi</code> cote n8n.</p>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row">Identifiants</th>
                <td>
                    <?php if ( $app_password ) : ?>
                        <table style="margin:0;border-collapse:collapse;">
                            <tr>
                                <td style="padding:4px 10px 4px 0;"><strong>URL</strong></td>
                                <td><code><?php echo esc_html( get_site_url() ); ?></code></td>
                            </tr>
                            <tr>
                                <td style="padding:4px 10px 4px 0;"><strong>Username</strong></td>
                                <td><code><?php echo esc_html( $app_username ); ?></code></td>
                            </tr>
                            <tr>
                                <td style="padding:4px 10px 4px 0;"><strong>Password</strong></td>
                                <td>
                                    <input type="text" value="<?php echo esc_attr( $app_password ); ?>"
                                           class="regular-text code" readonly id="n8n-app-password" />
                                    <button type="button" class="button button-secondary"
                                            onclick="navigator.clipboard.writeText(document.getElementById('n8n-app-password').value);this.textContent='Copie !';">
                                        Copier
                                    </button>
                                </td>
                            </tr>
                        </table>
                    <?php else : ?>
                        <p><em>Aucun Application Password genere. Le plugin va en creer un automatiquement au prochain chargement.</em></p>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <?php submit_button( 'Enregistrer' ); ?>
    </form>

    <hr />

    <h2>Tester la connexion</h2>
    <p>Envoie un evenement <code>test_connection</code> vers votre webhook n8n.</p>
    <button type="button" class="button button-primary" id="n8n-test-btn">
        Tester la connexion
    </button>
    <span id="n8n-test-result" style="margin-left:12px;"></span>

    <hr />

    <h2>Informations</h2>
    <table class="widefat" style="max-width:600px;">
        <tbody>
            <tr>
                <td><strong>Version du plugin</strong></td>
                <td><?php echo esc_html( N8N_CONNECTOR_VERSION ); ?></td>
            </tr>
            <tr>
                <td><strong>Type</strong></td>
                <td><code>mu-plugin</code> (charge automatiquement)</td>
            </tr>
            <tr>
                <td><strong>URL du site</strong></td>
                <td><code><?php echo esc_html( get_site_url() ); ?></code></td>
            </tr>
            <tr>
                <td><strong>Endpoint status</strong></td>
                <td><code><?php echo esc_html( get_rest_url( null, '2ds-n8n/v1/status' ) ); ?></code></td>
            </tr>
            <tr>
                <td><strong>Endpoint config</strong></td>
                <td><code><?php echo esc_html( get_rest_url( null, '2ds-n8n/v1/config' ) ); ?></code></td>
            </tr>
        </tbody>
    </table>
</div>

<script>
// Force le champ URL a etre editable
(function() {
    var urlField = document.getElementById('2ds_n8n_webhook_url');
    if (urlField) {
        urlField.removeAttribute('readonly');
        urlField.removeAttribute('disabled');
        urlField.style.pointerEvents = 'auto';
        urlField.style.userSelect = 'text';
        urlField.style.webkitUserSelect = 'text';
        urlField.tabIndex = 0;
        urlField.addEventListener('click', function() {
            this.focus();
        });
    }
})();

// Regenerer le secret
document.getElementById('n8n-regen-secret').addEventListener('click', function() {
    if (!confirm('Regenerer le secret ? Vous devrez mettre a jour le workflow n8n.')) return;
    var chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    var secret = '';
    for (var i = 0; i < 40; i++) {
        secret += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    document.getElementById('2ds_n8n_webhook_secret').value = secret;
});

document.getElementById('n8n-test-btn').addEventListener('click', function() {
    var btn = this;
    var result = document.getElementById('n8n-test-result');
    btn.disabled = true;
    result.textContent = 'Envoi en cours...';
    result.style.color = '#666';

    var data = new FormData();
    data.append('action', 'n8n_test_connection');
    data.append('nonce', '<?php echo esc_js( wp_create_nonce( '2ds_n8n_test_nonce' ) ); ?>');

    fetch(ajaxurl, { method: 'POST', body: data })
        .then(function(r) { return r.json(); })
        .then(function(resp) {
            if (resp.success) {
                result.textContent = resp.data;
                result.style.color = '#00a32a';
            } else {
                result.textContent = resp.data;
                result.style.color = '#d63638';
            }
            btn.disabled = false;
        })
        .catch(function(err) {
            result.textContent = 'Erreur reseau: ' + err.message;
            result.style.color = '#d63638';
            btn.disabled = false;
        });
});
</script>
