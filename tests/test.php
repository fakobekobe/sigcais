<?php
$liste = ['papa', 'maman', 'fabien', 'jean', 'bebe'];
$data = ['djo', 'maman', 'kassi', 'claude', 'bebe'];
$data2 = $data;

for ($i = 0; $i < count(value: $data); $i++) {
    if (in_array(needle: $data[$i], haystack: $liste)) {
        unset($data2[$i]);
    }
}

var_dump(array_values($data2));

