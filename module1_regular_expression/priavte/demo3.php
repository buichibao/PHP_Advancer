<?php
$phone ='0945896269';
$partent = '!^0[0-9]{9}$!';
$check = preg_match($partent,$phone,$matches);

var_dump($matches); // là mảng chứa chuỗi so khớp

?>