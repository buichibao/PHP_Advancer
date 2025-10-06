<?php

$subject = "#a123456";
$partent = "/[^\w]+/";
$check   = preg_match($partent,$subject);
var_dump($check);
?>