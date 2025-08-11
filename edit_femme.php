<?php
// edit_femme.php : page de modification d'une entrée femmes_mobilisation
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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM femmes_mobilisation WHERE id = ?');
$stmt->execute([$id]);
$data = $stmt->fetch();
if (!$data) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'nom_trouve','postnom_trouve','prenom_trouve','nom_corrige','postnom_corrige','prenom_corrige',
        'telephone1','telephone1_corrige','telephone2','telephone2_corrige','telephone3','telephone3_corrige',
        'secteur_trouve','secteur_corrige','activite_trouve','activite_corrige','ville_trouve','ville_corrige',
        'commune_trouve','commune_corrige','quartier_trouve','quartier_corrige','adresse_trouve','adresse_corrige',
        'structure','age','type_piece_identite','confirmation_participation','horaire','langue_support'
    ];
    $values = array_map('trim', array_intersect_key($_POST, array_flip($fields)));
    $set = implode(', ', array_map(fn($f) => "$f=?", $fields));
    $sql = "UPDATE femmes_mobilisation SET $set WHERE id=?";
    $pdo->prepare($sql)->execute([...array_values($values), $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une entrée</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>Modifier une entrée</h2>
    <form method="post" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <label class="form-label">Nom : <input class="form-control" name="nom_trouve" value="<?= htmlspecialchars($data['nom_trouve'] ?? '') ?>" required></label>
                <label class="form-label">Nom corrigé : <input class="form-control" name="nom_corrige" value="<?= htmlspecialchars($data['nom_corrige'] ?? '') ?>"></label>
                <label class="form-label">Postnom : <input class="form-control" name="postnom_trouve" value="<?= htmlspecialchars($data['postnom_trouve'] ?? '') ?>"></label>
                <label class="form-label">Postnom corrigé : <input class="form-control" name="postnom_corrige" value="<?= htmlspecialchars($data['postnom_corrige'] ?? '') ?>"></label>
                <label class="form-label">Prénom : <input class="form-control" name="prenom_trouve" value="<?= htmlspecialchars($data['prenom_trouve'] ?? '') ?>"></label>
                <label class="form-label">Prénom corrigé : <input class="form-control" name="prenom_corrige" value="<?= htmlspecialchars($data['prenom_corrige'] ?? '') ?>"></label>
                <label class="form-label">Structure : <input class="form-control" name="structure" value="<?= htmlspecialchars($data['structure'] ?? '') ?>"></label>
                <label class="form-label">Âge : <input class="form-control" name="age" value="<?= htmlspecialchars($data['age'] ?? '') ?>"></label>
            </div>
            <div class="col-md-4">
                <label class="form-label">Téléphone 1 : <input class="form-control" name="telephone1" value="<?= htmlspecialchars($data['telephone1'] ?? '') ?>"></label>
                <label class="form-label">Téléphone 1 corrigé : <input class="form-control" name="telephone1_corrige" value="<?= htmlspecialchars($data['telephone1_corrige'] ?? '') ?>"></label>
                <label class="form-label">Téléphone 2 : <input class="form-control" name="telephone2" value="<?= htmlspecialchars($data['telephone2'] ?? '') ?>"></label>
                <label class="form-label">Téléphone 2 corrigé : <input class="form-control" name="telephone2_corrige" value="<?= htmlspecialchars($data['telephone2_corrige'] ?? '') ?>"></label>
                <label class="form-label">Téléphone 3 : <input class="form-control" name="telephone3" value="<?= htmlspecialchars($data['telephone3'] ?? '') ?>"></label>
                <label class="form-label">Téléphone 3 corrigé : <input class="form-control" name="telephone3_corrige" value="<?= htmlspecialchars($data['telephone3_corrige'] ?? '') ?>"></label>
                <label class="form-label">Type pièce d'identité : <input class="form-control" name="type_piece_identite" value="<?= htmlspecialchars($data['type_piece_identite'] ?? '') ?>"></label>
                <label class="form-label">Confirmation participation : <input class="form-control" name="confirmation_participation" value="<?= htmlspecialchars($data['confirmation_participation'] ?? '') ?>"></label>
                <label class="form-label">Horaire : <input class="form-control" name="horaire" value="<?= htmlspecialchars($data['horaire'] ?? '') ?>"></label>
                <label class="form-label">Langue support : <input class="form-control" name="langue_support" value="<?= htmlspecialchars($data['langue_support'] ?? '') ?>"></label>
            </div>
            <div class="col-md-4">
                <label class="form-label">Secteur : <input class="form-control" name="secteur_trouve" value="<?= htmlspecialchars($data['secteur_trouve'] ?? '') ?>"></label>
                <label class="form-label">Secteur corrigé : <input class="form-control" name="secteur_corrige" value="<?= htmlspecialchars($data['secteur_corrige'] ?? '') ?>"></label>
                <label class="form-label">Activité : <input class="form-control" name="activite_trouve" value="<?= htmlspecialchars($data['activite_trouve'] ?? '') ?>"></label>
                <label class="form-label">Activité corrigée : <input class="form-control" name="activite_corrige" value="<?= htmlspecialchars($data['activite_corrige'] ?? '') ?>"></label>
                <label class="form-label">Ville : <input class="form-control" name="ville_trouve" value="<?= htmlspecialchars($data['ville_trouve'] ?? '') ?>"></label>
                <label class="form-label">Ville corrigée : <input class="form-control" name="ville_corrige" value="<?= htmlspecialchars($data['ville_corrige'] ?? '') ?>"></label>
                <label class="form-label">Commune : <input class="form-control" name="commune_trouve" value="<?= htmlspecialchars($data['commune_trouve'] ?? '') ?>"></label>
                <label class="form-label">Commune corrigée : <input class="form-control" name="commune_corrige" value="<?= htmlspecialchars($data['commune_corrige'] ?? '') ?>"></label>
                <label class="form-label">Quartier : <input class="form-control" name="quartier_trouve" value="<?= htmlspecialchars($data['quartier_trouve'] ?? '') ?>"></label>
                <label class="form-label">Quartier corrigé : <input class="form-control" name="quartier_corrige" value="<?= htmlspecialchars($data['quartier_corrige'] ?? '') ?>"></label>
                <label class="form-label">Adresse : <input class="form-control" name="adresse_trouve" value="<?= htmlspecialchars($data['adresse_trouve'] ?? '') ?>"></label>
                <label class="form-label">Adresse corrigée : <input class="form-control" name="adresse_corrige" value="<?= htmlspecialchars($data['adresse_corrige'] ?? '') ?>"></label>
            </div>
        </div>
        <div class="mt-3">
            <?php if (!empty($data['photo_femme_url'])): ?>
                <label class="form-label">Photo de la femme :</label><br>
                <a href="<?= htmlspecialchars($data['photo_femme_url']) ?>" target="_blank">
                    <?= htmlspecialchars($data['photo_femme_url']) ?>
                </a><br>
                <img src="proxy_kobo_image.php?url=<?= urlencode($data['photo_femme_url']) ?>" alt="Photo" style="max-width:200px;max-height:200px;margin-top:8px;">
            <?php else: ?>
                <span class="text-muted">Aucune photo disponible</span>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Enregistrer</button>
        <a href="index.php" class="btn btn-secondary mt-3">Annuler</a>
    </form>
</body>
</html>
