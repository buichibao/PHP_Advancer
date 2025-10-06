<?php

$url = 'https://unicode.vn/khoa-hoc/lap-trinh-php';
$partent = '~^(https|http)\://[\w-\.]+/[\w-\.]+/[\w-\.]+$~';
$check = preg_match($partent, $phone);
var_dump($check);

?>
