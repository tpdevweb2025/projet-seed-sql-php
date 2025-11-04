<?php

/**
 * install.php
 * Installation de la base (mode dev / prod)
 *
 * Utilisation des migrations :
 *  - Dev  : /database/install.php?mode=dev
 *  - Prod : /database/install.php?mode=prod&confirm=1
 *
 * Sécurité : mode prod nécessite un paramètre supplémentaire : &confirm=1
 */

function loadEnv(string $path): array
{
    $env = [];
    if (!is_readable($path)) return $env;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (strpos($line, '=') === false) continue;
        list($k, $v) = explode('=', $line, 2);
        $v = trim($v);
        if ((substr($v, 0, 1) === '"' && substr($v, -1) === '"') || (substr($v, 0, 1) === "'" && substr($v, -1) === "'")) {
            $v = substr($v, 1, -1);
        }
        $env[trim($k)] = $v;
    }
    return $env;
}

$envPath = __DIR__ . '/../.env';
$config = loadEnv($envPath);

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'dev';
if (!in_array($mode, ['dev', 'prod'], true)) {
    http_response_code(400);
    echo "Mode invalide";
    exit;
}
if ($mode === 'prod' && (!isset($_GET['confirm']) || $_GET['confirm'] !== '1')) {
    // page de confirmation
    echo "<!doctype html><html lang='fr'><head><meta charset='utf-8'><title>Confirmer prod</title></head><body style='font-family:Arial;max-width:900px;margin:30px auto;'>";
    echo "<h1>Installation en production</h1>";
    echo "<p style='background:#fff3cd;padding:12px;border-radius:6px;'>⚠️ Vous avez demandé le mode <strong>prod</strong>. Pour confirmer, ajoutez <code>&confirm=1</code> à l'URL.</p>";
    echo "<p><a href='?mode=dev'>Lancer en mode dev</a></p>";
    echo "</body></html>";
    exit;
}

$schemaFile = __DIR__ . '/schema.sql';
$seedFile   = __DIR__ . '/seed.sql';
$prodFile   = __DIR__ . '/data_production.sql';

if (!is_readable($schemaFile)) {
    echo "schema.sql manquant";
    exit;
}
if ($mode === 'dev' && !is_readable($seedFile)) {
    echo "seed.sql manquant (mode dev)";
    exit;
}
if ($mode === 'prod' && !is_readable($prodFile)) {
    echo "data_production.sql manquant (mode prod)";
    exit;
}

$host = $config['DB_HOST'];
$port = $config['DB_PORT'];
$user = $config['DB_USER'];
$pass = $config['DB_PASS'];
$dbname = $config['DB_NAME'];

header('Content-Type: text/html; charset=utf-8');
echo "<!doctype html><html lang='fr'><head><meta charset='utf-8'><title>Installation BDD</title></head><body style='font-family:Arial;max-width:1000px;margin:20px auto;'>";
echo "<h1>Installation base de données</h1>";
echo "<p>Mode : <strong>" . htmlspecialchars($mode) . "</strong></p>";

try {
    $dsnNoDb = "mysql:host={$host}:{$port}";
    $pdo = new PDO($dsnNoDb, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo "<p style='color:green'>✓ Connexion MySQL OK</p>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p style='color:green'>✓ Base {$dbname} créée ou existante</p>";
    $dsn = "mysql:host={$host}:{$port};dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    echo "<h2>Installation du schéma...</h2>";
    $schemaSql = file_get_contents($schemaFile);
    $pdo->exec($schemaSql);
    echo "<p style='color:green'>✓ Schéma appliqué</p>";

    if ($mode === 'dev') {
        echo "<h2>Chargement des données de développement...</h2>";
        $seedSql = file_get_contents($seedFile);
        $pdo->exec($seedSql);
        echo "<p style='color:green'>✓ Données dev insérées</p>";
    } else {
        echo "<h2>Chargement des données de production...</h2>";
        $prodSql = file_get_contents($prodFile);
        $pdo->exec($prodSql);
        echo "<p style='color:green'>✓ Données prod insérées</p>";
    }

    echo "<h3>Installation terminée</h3>";
    echo "<p>Supprimez ou protégez le dossier <code>database/</code> après installation.</p>";
} catch (PDOException $e) {
    echo "<h2 style='color:red'>Erreur MySQL</h2>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    exit;
} catch (Exception $e) {
    echo "<h2 style='color:red'>Erreur</h2>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    exit;
}

echo "</body></html>";
