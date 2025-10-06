<?php
/* 
 Kiểm tra username có hợp lệ hay không
 -Chứa : chữ thường, chữ số , _ và -
 -Bắt đầu bằng chữ thường
*/
$subject = 'h1oangan_web#';
$partent = '/^[a-z][a-z0-9_-]*$/';

$check = preg_match($partent,$subject);
var_dump($check);


/*
* Kiểm tra 1 số điện thoại có hợp lệ hay không
  bắt đầu bằng số 0 và có 10 chữ số
*/

$subject = '0956896269';
$partent = '/^[0]\d{9}/';

$check = preg_match($partent,$subject);
var_dump($check);


$subject = 'bui chi bao';
$partent = '/^[a-z]+\s[a-z]+\s[a-z]+/';

$check = preg_match($partent,$subject);
var_dump($check);
?>