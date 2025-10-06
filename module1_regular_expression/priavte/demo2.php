<?php
// preg_match
if(preg_match('/abc/','abcd')){
    echo 'Khớp';
}else {
    echo 'Không khớp';
}

//preg_match_all
preg_match_all('/23/','0923456723',$match);
print_r($match); // mỗi lần khớp thì lưu vào đây

//preg_replace()
$newphone = preg_replace('/45/','23','0945896245');
echo $newphone;
?>