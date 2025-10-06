<?php

$sub = 'buichibao2202@gmail.com';
$partent = '/[a-z]{2,}/';

$check = preg_match($partent,$sub, $matches);

print_r($matches);


?>