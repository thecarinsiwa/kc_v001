<?php
// Script pour lire les premières lignes d'un fichier Excel avec PhpSpreadsheet
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$inputFileName = __DIR__ . '/database/MOBILISATION_DES_FEMMES_all_versions_labels_2025_08_06_15_22_45.xlsx';

try {
    // Utilisation du mode streaming pour lire seulement les premières lignes
    $reader = IOFactory::createReaderForFile($inputFileName);
    $reader->setReadDataOnly(true);
    $spreadsheet = $reader->load($inputFileName);
    $sheet = $spreadsheet->getActiveSheet();
    $rowIterator = $sheet->getRowIterator();
    $count = 0;
    foreach ($rowIterator as $row) {
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);
        $rowData = [];
        foreach ($cellIterator as $cell) {
            $rowData[] = $cell->getValue();
        }
        print_r($rowData);
        $count++;
        if ($count >= 5) break;
    }
} catch(Exception $e) {
    echo 'Erreur lors de la lecture du fichier Excel : ',  $e->getMessage();
}
