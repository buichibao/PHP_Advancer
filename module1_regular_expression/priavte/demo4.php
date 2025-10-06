<?php
$sub = 'ABCD';
$partent = '/[ABC]/';
$check = preg_match($partent,$sub);

echo $check;

?>