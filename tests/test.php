<?php
/*
function param(...$param): void
{
    for($i = 0; $i < count(value: $param); $i++)
    {
        var_dump(value: $param[$i]);
    }
}

param(1);
param(1,2,3);
param(['nom' => 'Tano', 'age' => 36]);
param('Papa', 'Maman');
*/

function liste_pages(?string $dossier = null): array
{
    $dossier = $dossier ?: dirname(path: __DIR__, levels: 1) . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'Controller' . DIRECTORY_SEPARATOR;
    $liste_pages = [];
    $dossiers = glob(pattern: $dossier . '*');

    if ($dossiers) {
        foreach ($dossiers as $file) {
            $files = explode(separator: DIRECTORY_SEPARATOR, string: $file);
            $file_extension = $files[count(value: $files) - 1];
            $nom_fichier = explode(separator: '.', string: $file_extension)[0];            
            //$liste_pages[] = $nom_fichier;
            $liste_pages[] = str_replace(search: 'Controller', replace: '', subject: $nom_fichier);
        }
    }

    return $liste_pages;
}

//$path =  dirname(path: __DIR__, levels: 1) . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'Controller' . DIRECTORY_SEPARATOR;

var_dump(liste_pages());
