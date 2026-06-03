<?php
require_once 'db.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mssv = trim($_POST['mssv']);
    $hoten = trim($_POST['hoten']);
    $diem_php = $_POST['diem_php'];
    $diem_mysql = $_POST['diem_mysql'];
    $diem_html = $_POST['diem_html'];

    // 1. Kiểm tra không cho để trống dữ liệu [cite: 9]
    if ($mssv === "" || $hoten === "" || $diem_php === "" || $diem_mysql === "" || $diem_html === "") {
        $error = "❌ Vui lòng điền đầy đủ tất cả các trường dữ liệu, không được bỏ trống!";
    } 
    // 2. Kiểm tra không cho nhập điểm ngoài khoảng từ 0 đến 10 [cite: 8]
    elseif ($diem_php < 0 || $diem_php > 10 || $diem_mysql < 0 || $diem_mysql > 10 || $diem_html < 0 || $diem_html > 10) {
        $error = "❌ Điểm số các môn học bắt buộc phải nằm trong khoảng từ 0 đến 10!";
    } else {
        // 3. Kiểm tra trùng mã sinh viên trong MySQL
        $stmt = $conn->prepare("SELECT COUNT(*) FROM sinhvien WHERE mssv = :mssv");
        $stmt->execute(['mssv' => $mssv]);
        if ($stmt->fetchColumn() > 0) {
            $error = "❌ Mã sinh viên này đã tồn tại trên cơ sở dữ liệu! Vui lòng kiểm tra lại.";
        }
    }

    // Nếu không lỗi -> Thực hiện Insert [cite: 10]
    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO sinhvien (mssv, hoten, diem_php, diem_mysql, diem_html) VALUES (:mssv, :hoten, :diem_php, :diem_mysql, :diem_html)");
        $stmt->execute([
            'mssv' => $mssv,
            'hoten' => $hoten,
            'diem_php' => (float)$diem_php,
            'diem_mysql' => (float)$diem_mysql,
            'diem_html' => (float)$diem_html
        ]);
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Mới Sinh Viên</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 25px; background-color: #f8f9fa; }
        .form-container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h3 { text-align: center; color: #0056b3; text-transform: uppercase; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ced4da; border-radius: 4px; }
        .btn-submit { background-color: #28a745; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; width: 100%; margin-top: 10px; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #007bff; text-decoration: none; }
        .error { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-weight: bold; text-align: center; }
    </style>
</head>
<body>

<div class="form-container">
    <h3>Thêm Mới Sinh Viên</h3>
    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

    <form action="add.php" method="POST">
        <div class="form-group">
            <label>Mã sinh viên:</label>
            <input type="text" name="mssv" value="<?php echo isset($_POST['mssv']) ? htmlspecialchars($_POST['mssv']) : ''; ?>">
        </div>
        <div class="form-group">
            <label>Họ tên:</label>
            <input type="text" name="hoten" value="<?php echo isset($_POST['hoten']) ? htmlspecialchars($_POST['hoten']) : ''; ?>">
        </div>
        <div class="form-group">
            <label>Điểm PHP:</label>
            <input type="number" step="0.1" name="diem_php" value="<?php echo isset($_POST['diem_php']) ? htmlspecialchars($_POST['diem_php']) : ''; ?>">
        </div>
        <div class="form-group">
            <label>Điểm MySQL:</label>
            <input type="number" step="0.1" name="diem_mysql" value="<?php echo isset($_POST['diem_mysql']) ? htmlspecialchars($_POST['diem_mysql']) : ''; ?>">
        </div>
        <div class="form-group">
            <label>Điểm HTML/CSS:</label>
            <input type="number" step="0.1" name="diem_html" value="<?php echo isset($_POST['diem_html']) ? htmlspecialchars($_POST['diem_html']) : ''; ?>">
        </div>
        <button type="submit" class="btn-submit">Lưu Thay Đổi</button>
    </form>
    <a href="index.php" class="btn-back">⬅ Quay lại danh sách</a>
</div>

</body>
</html>