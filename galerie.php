<?php
// galerie.php : affiche toutes les images kobocollect de la base
$host = 'localhost';
$db   = 'kc_v001';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    $stmt = $pdo->query('SELECT id, nom_trouve, photo_femme_url FROM femmes_mobilisation WHERE photo_femme_url IS NOT NULL AND photo_femme_url != ""');
    $rows = $stmt->fetchAll();
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Galerie des photos KoboCollect</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <style>
        .gallery-img { max-width: 180px; max-height: 180px; object-fit: cover; border-radius: 8px; margin-bottom: 8px; }
        .gallery-card { margin-bottom: 24px; }
        .dataTables_wrapper { margin-top: 24px; }
    </style>
</head>
<body class="container mt-4">
    <h1>Galerie des photos KoboCollect</h1>
    <table id="galerie-table" class="display" style="width:100%">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Nom</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><img src="proxy_kobo_image.php?url=<?= urlencode($row['photo_femme_url']) ?>" class="gallery-img" alt="Photo de <?= htmlspecialchars($row['nom_trouve'] ?? '') ?>"></td>
                <td><?= htmlspecialchars($row['nom_trouve'] ?? 'Inconnu') ?></td>
                <td><a href="edit_femme.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Modifier</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <!-- jQuery et DataTables -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#galerie-table').DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json"
            },
            pageLength: 24,
            columnDefs: [
                { orderable: false, targets: 0 }
            ]
        });
    });
    </script>
</body>
</html>
