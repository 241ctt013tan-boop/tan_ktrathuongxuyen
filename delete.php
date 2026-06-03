<?php
require_once 'db.php';

if (isset($_GET['mssv'])) {
    $mssv_xoa = $_GET['mssv'];
    
    // Thực thi câu lệnh xóa hàng trong Database theo khóa chính MSSV
    $stmt = $conn->prepare("DELETE FROM sinhvien WHERE mssv = :mssv");
    $stmt->execute(['mssv' => $mssv_xoa]);
}

// Chuyển hướng người dùng về trang chủ danh sách ngay lập tức
header("Location: index.php");
exit();
?>