<?php
require_once 'db.php';
$error = "";

if (!isset($_GET['mssv'])) {
    header("Location: index.php");
    exit();
}

$mssv = $_GET['mssv'];

// Lấy thông tin hiện tại của sinh viên để đổ vào Form
$stmt = $conn->prepare("SELECT * FROM sinhvien WHERE mssv = :mssv");
$stmt->execute(['mssv' => $mssv]);
$sv = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$sv) {
    die("❌ Không tìm thấy sinh viên này trong hệ thống!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hoten = trim($_POST['hoten']);
    $diem_php = $_POST['diem_php'];
    $diem_mysql = $_POST['diem_mysql'];
    $diem_html = $_POST['diem_html'];

    // Kiểm tra ràng buộc dữ liệu [cite: 8, 9]
    if ($hoten === "" || $diem_php === "" || $diem_mysql === "" || $diem_html === "") {
        $error = "❌ Vui lòng điền đầy đủ thông tin, không được để trống!";
    } elseif ($diem_php < 0 || $diem_php > 10 || $diem_mysql < 0 || $diem_mysql > 10 || $diem_html < 0 || $diem_html > 10) {
        $error = "❌ Điểm số các môn học bắt buộc phải nằm trong khoảng từ 0 đến 10!";
    }

    // Nếu không lỗi -> Tiến hành Cập nhật dữ liệu [cite: 10]
    if (empty($error)) {
        $stmt = $conn->prepare("UPDATE sinhvien SET hoten = :hoten, diem_php = :diem_php, diem_mysql = :diem_mysql, diem_html = :diem_html WHERE mssv = :mssv");
        $stmt->execute([
            'hoten' => $hoten,
            'diem_php' => (float)$diem_php,
            'diem_mysql' => (float)$diem_mysql,
            'diem_html' => (float)$diem_html,
            'mssv' => $mssv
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
    <title>Sửa Thông Tin Sinh Viên</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 25px; background-color: #f8f9fa; }
        .form-container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h3 { text-align: center; color: #0056b3; text-transform: uppercase; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ced4da; border-radius: 4px; }
        input[readonly] { background-color: #e9ecef; color: #495057; cursor: not-allowed; }
        .btn-submit { background-color: #ffc107; color: #212529; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; width: 100%; margin-top: 10px; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #007bff; text-decoration: none; }
        .error { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-weight: bold; text-align: center; }
    </style>
</head>
<body>

<div class="form-container">
    <h3>Sửa Thông Tin Sinh Viên</h3>
    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label>Mã sinh viên (Không thể sửa):</label>
            <input type="text" name="mssv" value="<?php echo htmlspecialchars($sv['mssv']); ?>" readonly>
        </div>
        <div class="form-group">
            <label>Họ tên:</label>
            <input type="text" name="hoten" value="<?php echo htmlspecialchars(isset($_POST['hoten']) ? $_POST['hoten'] : $sv['hoten']); ?>">
        </div>
        <div class="form-group">
            <label>Điểm PHP:</label>
            <input type="number" step="0.1" name="diem_php" value="<?php echo htmlspecialchars(isset($_POST['diem_php']) ? $_POST['diem_php'] : $sv['diem_php']); ?>">
        </div>
        <div class="form-group">
            <label>Điểm MySQL:</label>
            <input type="number" step="0.1" name="diem_mysql" value="<?php echo htmlspecialchars(isset($_POST['diem_mysql']) ? $_POST['diem_mysql'] : $sv['diem_mysql']); ?>">
        </div>
        <div class="form-group">
            <label>Điểm HTML/CSS:</label>
            <input type="number" step="0.1" name="diem_html" value="<?php echo htmlspecialchars(isset($_POST['diem_html']) ? $_POST['diem_html'] : $sv['diem_html']); ?>">
        </div>
        <button type="submit" class="btn-submit">Cập Nhật Thông Tin</button>
    </form>
    <a href="index.php" class="btn-back">⬅ Quay lại danh sách</a>
</div>

</body>
</html>