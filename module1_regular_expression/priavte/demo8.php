<?php
/*
* Kiểm tra email có hợp lệ hay không ?
* - cấu trúc : username@domain.ext
*/
$subject = "baobc@gmail.com";
$partent = "/^[a-z][a-z-_\.0-9]{2,}@[a-z][a-z-_\.0-9]{1,}\.[a-z]{2,}$/";
$check   = preg_match($partent,$subject);
var_dump($check);
?>