<?php
$phone = '0945896269';
$partent = '/^0[0-9]{9}$/';
$check = preg_match($partent , $phone);

if($check){
    echo $phone.' là số điện thoại';
}else {
    echo $phone.' không là số điện thoại';
}

?>