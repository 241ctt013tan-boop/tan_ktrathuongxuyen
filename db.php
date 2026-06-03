<?php
$host = "localhost";
$username = "root";
$password = ""; // Thay đổi nếu database của bạn có mật khẩu
$dbname = "quanlydiem";
$conn = mysqli_connect($host,$username,$password,$dbname);
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("❌ Kết nối cơ sở dữ liệu thất bại: " . $e->getMessage());
}
?>