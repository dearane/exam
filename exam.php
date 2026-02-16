<?php

$json = file_get_contents("dataset.json");
$people = json_decode($json);

$count = 0;

foreach ($people as $person) {

    if (empty($person->children)) {

        echo "Name   : {$person->first_name} {$person->last_name}" . PHP_EOL;
        echo "Age    : {$person->age}" . PHP_EOL;
        echo "Gender : {$person->gender}" . PHP_EOL;
        echo "-----------------------------" . PHP_EOL;

        $count++;
    }
}

echo "Total with no children: $count" . PHP_EOL;

?>
