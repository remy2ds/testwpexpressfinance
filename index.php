<?php
/**
 * index.php — Front controller creditauto.lu
 *
 * Controle d'acces par IP + mot de passe pour les environnements alpha/beta.
 * Les VIP (IPs connues, bots SEO, outils audit) passent directement.
 * Les autres visiteurs sur alpha/beta voient un formulaire mot de passe.
 * Sur le domaine de production, tout le monde passe directement.
 *
 * @package creditauto
 */

// Bloquer l'acces direct a wp-admin/wp-login via ce front controller
if (strpos($_SERVER['REQUEST_URI'], 'wp-admin') !== false || strpos($_SERVER['REQUEST_URI'], 'wp-login') !== false) {
    die('Acces interdit');
}

/**
 * Verifie si une IP se trouve dans une plage CIDR
 */
function ip_in_range($ip, $range) {
    if (strpos($range, '/') === false) {
        return $ip === $range;
    }

    list($subnet, $bits) = explode('/', $range);
    $bits = (int)$bits;

    $ip_bin     = inet_pton($ip);
    $subnet_bin = inet_pton($subnet);

    if ($ip_bin === false || $subnet_bin === false) {
        return false;
    }

    $ip_length  = strlen($ip_bin); // 4 pour IPv4, 16 pour IPv6
    $full_bytes = (int)floor($bits / 8);
    $partial_bits = $bits % 8;

    $mask = str_repeat("\xff", $full_bytes);
    if ($partial_bits > 0) {
        $mask .= chr(0xff << (8 - $partial_bits));
    }
    $mask = str_pad($mask, $ip_length, "\0");

    return ($ip_bin & $mask) === ($subnet_bin & $mask);
}

/**********************************
 * Configuration des domaines
 **********************************/

$MAIN  = "https://creditauto.lu";
$BETA  = "https://beta.creditauto.lu";
$ALPHA = "https://alpha.creditauto.lu";

/**********************************
 * Recuperation IP et User Agent
 **********************************/
$ip        = $_SERVER['REMOTE_ADDR'];
$userAgent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';

/**********************************
 * IPs VIP (acces sans mot de passe)
 **********************************/
$vip_ips = [
    // Equipe 2DS / FIMAX
    "95.182.157.144",   // steven (ancien)
    "95.182.212.109",   // steven
    "109.89.21.186",    // denis

    // Services
    "4.182.212.136",    // n8n Azure
    "151.80.233.218",   // n8n xxxXPR

    // Bots SEO (plages CIDR)
    "85.208.98.128/25", // Semrush
    "85.208.98.32/28",  // Semrush
    "85.208.98.48/28",  // Semrush
];

/**********************************
 * Detection user agents specifiques
 **********************************/
$isScreamingFrog = (stripos($userAgent, 'Screaming Frog') !== false);
$isSemrush       = (stripos($userAgent, 'SiteAuditBot') !== false);
$isPageSpeed     = (stripos($userAgent, 'Chrome-Lighthouse') !== false)
                || (stripos($userAgent, 'PageSpeed') !== false);
$isWpRocket      = (stripos($userAgent, 'WP-Rocket') !== false);

/**********************************
 * Calcul du statut VIP
 **********************************/
$isVIP = false;
foreach ($vip_ips as $vip_range) {
    if (ip_in_range($ip, $vip_range)) {
        $isVIP = true;
        break;
    }
}
$isVIP = $isVIP || $isScreamingFrog || $isPageSpeed || $isSemrush || $isWpRocket;

/**********************************
 * Verification du domaine
 **********************************/
$currentDomain = $_SERVER["SERVER_NAME"];
$mainDomain    = parse_url($MAIN, PHP_URL_HOST);

// Sur le domaine de production, pas de controle d'acces
if ($currentDomain === $mainDomain) {
    $isVIP = true;
}

/**********************************
 * Controle d'acces (alpha/beta uniquement)
 **********************************/
if (!$isVIP && !isset($_COOKIE['accesBeta2ds'])) {

    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    // Pages profondes : rediriger vers la production
    if ($path !== '/' && $path !== '/index.php') {
        header("Location: " . $MAIN . $_SERVER['REQUEST_URI']);
        exit;
    }

    // Log des acces bloques
    $dateTime = date("Y-m-d H:i:s");
    $country  = isset($_SERVER['GEOIP_COUNTRY_NAME']) ? $_SERVER['GEOIP_COUNTRY_NAME'] : "Inconnu";
    $logEntry = $ip . "," . $dateTime . "," . $country . "\n";
    @file_put_contents(__DIR__ . "/index.csv", $logEntry, FILE_APPEND);

    // Traitement du formulaire mot de passe
    $password_correct = "creditauto";
    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
        if ($_POST['password'] === $password_correct) {
            $token = bin2hex(random_bytes(16));
            setcookie("accesBeta2ds", $token, time() + 86400, "/");
            header("Location: " . $_SERVER['REQUEST_URI']);
            exit;
        } else {
            $error = "Mot de passe incorrect.";
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="robots" content="noindex, nofollow">
        <title>Acces Protege — credit-auto.lu</title>
        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body {
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                flex-direction: column;
                background-color: #f5f7f8;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                color: #01202C;
            }
            .logo {
                margin-bottom: 32px;
            }
            .logo img {
                max-width: 200px;
                height: auto;
            }
            .password-container {
                background: #fff;
                padding: 32px;
                border: 1px solid #e0e0e0;
                border-radius: 12px;
                text-align: center;
                width: 90%;
                max-width: 380px;
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            }
            .password-container h2 {
                font-size: 1.2rem;
                font-weight: 600;
                margin-bottom: 20px;
                color: #01202C;
            }
            input[type="password"] {
                padding: 12px 16px;
                font-size: 15px;
                margin-bottom: 12px;
                width: 100%;
                border: 1px solid #ccc;
                border-radius: 8px;
                outline: none;
                transition: border-color 0.2s;
            }
            input[type="password"]:focus {
                border-color: #5DB3B6;
            }
            input[type="submit"] {
                padding: 12px 24px;
                font-size: 15px;
                font-weight: 600;
                background-color: #5DB3B6;
                color: #fff;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                width: 100%;
                transition: background-color 0.2s;
            }
            input[type="submit"]:hover {
                background-color: #4a9fa2;
            }
            .error {
                color: #E23F17;
                margin-bottom: 12px;
                font-size: 14px;
            }
            .env-badge {
                position: fixed;
                bottom: 12px;
                right: 12px;
                background: #01202C;
                color: #5DB3B6;
                padding: 6px 14px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 6px;
                z-index: 9999;
                letter-spacing: 0.5px;
            }
        </style>
    </head>
    <body>
        <a href="<?php echo $MAIN; ?>" class="logo">
            <img src="/wp-content/themes/creditauto/assets/img/logoCAuto.png"
                 alt="credit-auto.lu">
        </a>
        <div class="password-container">
            <h2>Acces Protege</h2>
            <?php if ($error): ?>
                <p class="error"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <form method="post">
                <input type="password" name="password"
                       placeholder="Entrez le mot de passe" required autocomplete="off">
                <input type="submit" value="Valider">
            </form>
        </div>
        <?php if ($currentDomain !== $mainDomain): ?>
        <div class="env-badge">
            <?php echo htmlspecialchars($currentDomain); ?>
        </div>
        <?php endif; ?>
    </body>
    </html>
    <?php
    exit;
}

// Chargement de WordPress
define('WP_USE_THEMES', true);
require __DIR__ . '/wp-blog-header.php';
