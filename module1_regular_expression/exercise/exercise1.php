<?php

$phone = '0945896269';
$partent = '/^(0|\+84)[\d]{9}$/';
$check = preg_match($partent,$phone);
var_dump($check);
?>