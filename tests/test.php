<?php

class Test
{
    public string $montant;

    function test()
    {
        if (is_int(value: $this->montant)) {
            echo 'Entier' . PHP_EOL;
        } else {
            echo 'Autre' . PHP_EOL;
        }
    }
}
$oj = new Test();
$oj->montant = 25;
$montant = $oj->montant ;
if (is_int(value: $oj->montant)) {
    echo 'Entier' . PHP_EOL;
} else {
    echo 'Autre' . PHP_EOL;
}

$oj->montant = '25';
$montant = $oj->montant ;

if (is_int(value: $oj->montant)) {
    echo 'Entier' . PHP_EOL;
} else {
    echo 'Autre' . PHP_EOL;
}

