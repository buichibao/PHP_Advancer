<?php
/*
*Kiểm tra mật khẩu với điều kiện
 - Bắt đầu bằng chữ cái, kết thúc bằng số
 - Độ dài >=6
*/

// $password = 'abc123';
// $partent  = '/^[a-zA-Z][A-Za-z0-9]{5,}/';
// $check = preg_match($partent,$password);
// echo $check;

$password = 'abc123a';
$partent1  = '/^[a-z]/';
$partent2  = '/[0-9]$/';
if(strlen($password)>= 6 && preg_match($partent1,$password) && preg_match($partent2,$password)){
    echo 'Mật khẩu hợp lệ';
}else {
    echo 'Mật khẩu không hợp lệ';
}

?>