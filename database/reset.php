<?php

/**
 * reset.php
 * Réinitialise la base en local : recrée schéma + recharge seed.sql
 * NE JAMAIS exécuter en production.
 */

if (!in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', "localhost:8000"], true)) {
    die('❌ Ce script ne peut être exécuté qu\'en local.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['confirm'])) {
    // affichage du formulaire de confirmation
    echo '<!doctype html><html lang="fr"><head><meta charset="utf-8"><title>Reset BDD</title></head><body style="font-family:Arial;max-width:800px;margin:30px auto;">';
    echo '<h1>Réinitialisation (dev uniquement)</h1>';
    echo '<p style="background:#f8d7da;padding:12px;border-radius:6px;">⚠️ Cette action va supprimer toutes les données et recharger le seed.sql. IRRÉVERSIBLE.</p>';
    echo '<form method="post"><input type="hidden" name="confirm" value="1"><button type="submit" style="padding:10px 16px;">Oui, réinitialiser</button></form>';
    echo '<p><a href="../public/index.php">Annuler</a></p>';
    echo '</body></html>';
    exit;
}


function loadEnvSimple($path)
{
    $env = [];
    if (!is_readable($path)) return $env;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l) {
        $l = trim($l);
        if ($l === '' || $l[0] === '#') continue;
        if (strpos($l, '=') === false) continue;
        list($k, $v) = explode('=', $l, 2);
        $v = trim($v);
        if ((substr($v, 0, 1) === '"' && substr($v, -1) === '"') || (substr($v, 0, 1) == "'" && substr($v, -1) == "'")) $v = substr($v, 1, -1);
        $env[trim($k)] = $v;
    }
    return $env;
}
$envPath = __DIR__ . '/../.env';
$config = loadEnvSimple($envPath);

$schemaFile = __DIR__ . '/schema.sql';
$seedFile = __DIR__ . '/seed.sql';
if (!is_readable($schemaFile) || !is_readable($seedFile)) {
    die('Fichiers schema.sql ou seed.sql manquants');
}

try {
    $dsn = "mysql:host={$config['DB_HOST']}:{$config['DB_PORT']};dbname={$config['DB_NAME']};charset=utf8mb4";
    $pdo = new PDO($dsn, $config['DB_USER'], $config['DB_PASS'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo '<p>Connexion OK</p>';
    echo '<p>Application du schéma...</p>';
    $pdo->exec(file_get_contents($schemaFile));
    echo '<p>Schéma appliqué</p>';
    echo '<p>Chargement des données de test...</p>';
    $pdo->exec(file_get_contents($seedFile));
    echo '<p>Seed inséré</p>';
    echo '<p><a href="../public/index.php">Retour</a></p>';
} catch (PDOException $e) {
    echo '<h2>Erreur</h2><pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
