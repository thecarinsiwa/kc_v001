<?php
// proxy_kobo_image.php
// Usage: proxy_kobo_image.php?url=URL_ENCODED_IMAGE_URL

$token = 'e50513b79d828ec86d98d664ac81c2d1f146ff30'; // Remplacez par votre token KoboToolbox

if (!isset($_GET['url'])) {
    http_response_code(400);
    exit('Missing url');
}

$url = $_GET['url'];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Token ' . $token
]);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$data = curl_exec($ch);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($data === false) {
    http_response_code(404);
    echo 'Erreur cURL : ' . $curlError;
    exit('Image not found');
}
if ($httpCode !== 200) {
    http_response_code($httpCode);
    echo 'Erreur HTTP KoboToolbox : ' . $httpCode . "<br>";
    echo 'Content-Type retourné : ' . htmlspecialchars($contentType) . "<br>";
    echo 'Réponse brute :<br><pre>' . htmlspecialchars($data) . '</pre>';
    exit;
}

header('Content-Type: ' . $contentType);
echo $data;
