<?php
// Kết nối đến cơ sở dữ liệu
$locahost ='localhost';
$username ='root';
$password ='baobc';
$database = 'bannhadat';
$conn = new mysqli($locahost, $username, $password, $database);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Truy vấn dữ liệu
$sql = "SELECT street, latitude, longitude, price FROM location";
$result = $conn->query($sql);

$locations = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $locations[] = $row;
    }
}
$conn->close();

// Trả về dữ liệu dưới dạng JSON
header('Content-Type: application/json');
echo json_encode($locations);
?>