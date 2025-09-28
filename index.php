<?php

$user = [
['name' => 'Davide', 'surname' => 'Cariola', 'gender' => 'NB'],
['name' => 'Mario', 'surname' => 'Rossi', 'gender' => 'M'],
['name' => 'Lucia', 'surname' => 'Verdi', 'gender' => 'F'],

];

foreach ($user as $value) {
    if ($user['gender'] == 'M') {
        echo "Bungiorno sig. " .$user['name'] . " ".$user['surname'] . "\n";
    } else ($user['gender'] == 'F') {
        echo "Bungiorno sig.ra. " .$user['name'] . " ".$user['surname'] . "\n";
    } else {
        echo "Bungiorno " .$user['name'] . " ".$user['surname'] . "\n";
    }
}