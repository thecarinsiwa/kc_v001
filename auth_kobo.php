<?php
// auth_kobo.php : exemple détaillé d'authentification à l'API KoboToolbox
// Ce script montre comment obtenir un token, vérifier sa validité et l'utiliser pour des requêtes API.

// 1. Authentification par token (recommandé)
$token = 'e50513b79d828ec86d98d664ac81c2d1f146ff30'; // À remplacer par votre token personnel KoboToolbox

// Exemple d'appel API avec le token
function kobo_api_get($url, $token) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Token ' . $token
    ]);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);
    return [
        'body' => $response,
        'http_code' => $httpCode,
        'content_type' => $contentType
    ];
}

// Exemple : vérifier le token en listant les projets KoboToolbox
$api_url = 'https://kf.kobotoolbox.org/api/v2/assets/';
$result = kobo_api_get($api_url, $token);

if ($result['http_code'] === 200) {
    echo "<h3>Connexion réussie à l'API KoboToolbox !</h3>";
    echo "<pre>" . htmlspecialchars($result['body']) . "</pre>";
} else {
    echo "<h3>Erreur d'authentification ou d'accès à l'API KoboToolbox</h3>";
    echo "Code HTTP : " . $result['http_code'] . "<br>";
    echo "Réponse : <pre>" . htmlspecialchars($result['body']) . "</pre>";
}

// 2. Authentification par login/mot de passe (non recommandé, mais possible)
// $username = 'VOTRE_EMAIL';
// $password = 'VOTRE_MOT_DE_PASSE';
// $ch = curl_init($api_url);
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
// $response = curl_exec($ch);
// curl_close($ch);
// echo $response;

// Note : Le token est la méthode la plus sécurisée et recommandée par KoboToolbox.
