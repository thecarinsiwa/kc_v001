<?php
// Script d'importation des données Excel dans la base MySQL
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

// Paramètres de connexion MySQL
$host = 'localhost';
$db   = 'kc_v001'; // À adapter
$user = 'root';      // À adapter
$pass = '';          // À adapter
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

$inputFileName = __DIR__ . '/database/MOBILISATION_DES_FEMMES_all_versions_labels_2025_08_06_15_22_45.xlsx';
$reader = IOFactory::createReaderForFile($inputFileName);
$reader->setReadDataOnly(true);
$spreadsheet = $reader->load($inputFileName);
$sheet = $spreadsheet->getActiveSheet();
$rowIterator = $sheet->getRowIterator();


// Correspondance entre les colonnes Excel et la table SQL
$columnMap = [
    'start' => 'start',
    'end' => 'end',
    'Nom du formateur' => 'nom_formateur',
    '1. id correspondant' => 'id_correspondant',
    '2. nom trouvé' => 'nom_trouve',
    '2.1 nom corrigé' => 'nom_corrige',
    '3. postnom trouvé' => 'postnom_trouve',
    '3.1. postnom corrigé' => 'postnom_corrige',
    '4. prenom trouvé' => 'prenom_trouve',
    '4.1 prenom corrigé' => 'prenom_corrige',
    '5. telephone1' => 'telephone1',
    '5. telephone1 corrigé' => 'telephone1_corrige',
    '5. telephone2' => 'telephone2',
    '5. telephone2 corrigé' => 'telephone2_corrige',
    '5. telephone3' => 'telephone3',
    '5. telephone3 corrigé' => 'telephone3_corrige',
    '6. Secteur trouvé' => 'secteur_trouve',
    '6. Secteur corrigé' => 'secteur_corrige',
    '7. activite trouvé' => 'activite_trouve',
    '7. activite corrigé' => 'activite_corrige',
    '8. Ville trouvé' => 'ville_trouve',
    '8.1 Ville corrigé' => 'ville_corrige',
    '9. Commune trouvé' => 'commune_trouve',
    '9. Commune corrigé' => 'commune_corrige',
    '10. Quartier trouvé' => 'quartier_trouve',
    '10.1 Quartier corrigé' => 'quartier_corrige',
    '11. adresse trouvé' => 'adresse_trouve',
    '11.1 adresse corrigé' => 'adresse_corrige',
    '12. Structure' => 'structure',
    "14.a. Quel type de pièce d'identité possédez-vous ?" => 'type_piece_identite',
    'Si autre, précisez' => 'autre_piece',
    "14. N° Pièce d'identité" => 'numero_piece_identite',
    '15. Confirmez vous votre participation à la formation FIP ?' => 'confirmation_participation',
    '16. Si oui, quel horaire vous convient-il  ?' => 'horaire',
    '17. Dans quelle langue souhaiteriez-vous recevoir le support de formation ?' => 'langue_support',
    'Si oui, quel numéro' => 'numero_si_oui',
    'Photo de la femmes' => 'photo_femme',
    'Photo de la femmes_URL' => 'photo_femme_url',
    '21. Ou souhaitez-vous suivre la formation' => 'lieu_formation',
    '_id' => '_id',
    '_uuid' => '_uuid',
    '_submission_time' => '_submission_time',
    '_validation_status' => '_validation_status',
    '_notes' => '_notes',
    '_status' => '_status',
    '_submitted_by' => '_submitted_by',
    '__version__' => '__version__',
    '_tags' => '_tags',
    '_index' => '_index',
];

$columns = [];
$first = true;
$count = 0;
foreach ($rowIterator as $row) {
    $cellIterator = $row->getCellIterator();
    $cellIterator->setIterateOnlyExistingCells(false);
    $rowData = [];
    foreach ($cellIterator as $cell) {
        $rowData[] = $cell->getValue();
    }
    if ($first) {
        $columns = $rowData;
        // Construction de la liste des colonnes SQL à partir du mapping
        $sqlColumns = [];
        foreach ($columns as $col) {
            if (isset($columnMap[$col])) {
                $sqlColumns[] = '`' . $columnMap[$col] . '`';
            }
        }
        $first = false;
        continue;
    }
    // Vérifier si la ligne est vide (toutes les cellules vides)
    $isEmpty = true;
    foreach ($rowData as $cell) {
        if (!is_null($cell) && $cell !== '') {
            $isEmpty = false;
            break;
        }
    }
    if ($isEmpty) {
        continue;
    }
    // Préparation de la requête d'insertion
    $placeholders = rtrim(str_repeat('?,', count($sqlColumns)), ',');
    $sql = "INSERT INTO femmes_mobilisation (" . implode(",", $sqlColumns) . ") VALUES ($placeholders)";
    // Filtrer les données selon le mapping
    $filteredData = [];
    foreach ($columns as $i => $col) {
        if (isset($columnMap[$col])) {
            $filteredData[] = $rowData[$i];
        }
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($filteredData);
    $count++;
}
echo "Import terminé : $count lignes insérées.";
