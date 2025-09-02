<?php
$path_file = __DIR__ . DIRECTORY_SEPARATOR . 'data.csv';


function csv_tableau(string $fichier, string $separateur = ';') : array
{
    $liste = [];
    $data = file(filename: $fichier);
    // On supprime la première ligne qui contient le titre
    unset($data[0]);
    foreach($data as $ligne)
    {
        $liste[] = explode(separator: $separateur, string: trim(string: $ligne));
    }

    return $liste;
}

var_dump(csv_tableau(fichier: $path_file));