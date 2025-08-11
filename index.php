<?php
// Connexion à la base de données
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
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Erreur connexion MySQL : ' . $e->getMessage());
}

// Gestion des suppressions
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare('DELETE FROM femmes_mobilisation WHERE id = ?')->execute([$id]);
    header('Location: index.php');
    exit;
}

// Récupération des données (limité à 100 pour l'affichage)
$stmt = $pdo->query('SELECT * FROM femmes_mobilisation ORDER BY id DESC LIMIT 100');
$rows = $stmt->fetchAll();

// Affichage HTML
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Femmes Mobilisation - Liste</title>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        a.button { padding: 2px 8px; background: #007bff; color: #fff; text-decoration: none; border-radius: 3px; }
        a.button.delete { background: #dc3545; }
    </style>
</head>
<body>
    <h1>Femmes Mobilisation - Liste</h1>
    <a href="index.php?add=1" class="button">Ajouter</a>
    <div class="table-responsive">
    <table id="datatable-femmes" class="table table-striped table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Postnom</th>
            <th>Prénom</th>
            <th>Téléphone</th>
            <th>Secteur</th>
            <th>Ville</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['id'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['nom_trouve'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['postnom_trouve'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['prenom_trouve'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['telephone1'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['secteur_trouve'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['ville_trouve'] ?? '') ?></td>
            <td>
                <a href="edit_femme.php?id=<?= $row['id'] ?>" class="button">Modifier</a>
                <a href="index.php?delete=<?= $row['id'] ?>" class="button delete" onclick="return confirm('Supprimer cette entrée ?');">Supprimer</a>
                <?php if (!empty($row['photo_femme_url']) && !empty($row['photo_femme'])): ?>
                <a href="download_photo.php?id=<?= $row['id'] ?>" class="button" style="background:#28a745;">Télécharger photo</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php if (isset($_GET['add']) || isset($_GET['edit'])): 
        $edit = isset($_GET['edit']);
        $id = $edit ? (int)$_GET['edit'] : 0;
        $data = [
            'nom_trouve' => '', 'postnom_trouve' => '', 'prenom_trouve' => '',
            'telephone1' => '', 'secteur_trouve' => '', 'ville_trouve' => ''
        ];
        if ($edit) {
            $stmt = $pdo->prepare('SELECT * FROM femmes_mobilisation WHERE id = ?');
            $stmt->execute([$id]);
            $data = $stmt->fetch();
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fields = ['nom_trouve','postnom_trouve','prenom_trouve','telephone1','secteur_trouve','ville_trouve'];
            $values = array_map('trim', array_intersect_key($_POST, array_flip($fields)));
            if ($edit) {
                $sql = "UPDATE femmes_mobilisation SET nom_trouve=?, postnom_trouve=?, prenom_trouve=?, telephone1=?, secteur_trouve=?, ville_trouve=? WHERE id=?";
                $pdo->prepare($sql)->execute([...array_values($values), $id]);
            } else {
                $sql = "INSERT INTO femmes_mobilisation (nom_trouve, postnom_trouve, prenom_trouve, telephone1, secteur_trouve, ville_trouve) VALUES (?,?,?,?,?,?)";
                $pdo->prepare($sql)->execute(array_values($values));
            }
            header('Location: index.php');
            exit;
        }
    ?>
    <h2><?= $edit ? 'Modifier' : 'Ajouter' ?> une entrée</h2>
    <form method="post">
        <label>Nom : <input name="nom_trouve" value="<?= htmlspecialchars($data['nom_trouve']) ?>" required></label><br>
        <label>Postnom : <input name="postnom_trouve" value="<?= htmlspecialchars($data['postnom_trouve']) ?>"></label><br>
        <label>Prénom : <input name="prenom_trouve" value="<?= htmlspecialchars($data['prenom_trouve']) ?>"></label><br>
        <label>Téléphone : <input name="telephone1" value="<?= htmlspecialchars($data['telephone1']) ?>"></label><br>
        <label>Secteur : <input name="secteur_trouve" value="<?= htmlspecialchars($data['secteur_trouve']) ?>"></label><br>
        <label>Ville : <input name="ville_trouve" value="<?= htmlspecialchars($data['ville_trouve']) ?>"></label><br>
        <button type="submit">Enregistrer</button>
        <a href="index.php">Annuler</a>
    </form>
    <?php endif; ?>
    <!-- jQuery, Bootstrap, DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#datatable-femmes').DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json"
                },
                pageLength: 25
            });
        });
    </script>
</body>
</html>
