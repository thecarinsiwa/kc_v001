<?php
// download_photo.php : télécharge la photo de KoboToolbox et la sauvegarde localement
$host = 'localhost';
$db   = 'kc_v001_kasai';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
$token = 'e50513b79d828ec86d98d664ac81c2d1f146ff30'; // Remplacez par votre token KoboToolbox

if (!isset($_GET['id'])) {
    exit('ID manquant');
}
$id = (int)$_GET['id'];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    $stmt = $pdo->prepare('SELECT photo_femme_url, photo_femme FROM femmes_mobilisation WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row || empty($row['photo_femme_url']) || empty($row['photo_femme'])) {
        exit('Aucune photo trouvée pour cet enregistrement.');
    }
    $url = $row['photo_femme_url'];
    $filename = basename($row['photo_femme']);
    $uploadDir = __DIR__ . '/uploads/image_profile/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $localPath = $uploadDir . $filename;

    // Télécharger l'image avec authentification
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Token ' . $token
    ]);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $data = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);

    if ($httpCode !== 200 || !$data) {
        exit('Erreur lors du téléchargement de la photo. Code HTTP : ' . $httpCode);
    }
    file_put_contents($localPath, $data);

    // Proposer le téléchargement à l'utilisateur
    header('Content-Description: File Transfer');
    header('Content-Type: ' . $contentType);
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($localPath));
    readfile($localPath);
    exit;
} catch (Exception $e) {
    exit('Erreur : ' . $e->getMessage());
}
