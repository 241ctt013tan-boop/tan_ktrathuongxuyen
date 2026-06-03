<?php
require_once 'db.php';

// Xử lý Tìm kiếm (Theo MSSV hoặc Họ tên)
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if (!empty($search)) {
    $stmt = $conn->prepare("SELECT * FROM sinhvien WHERE mssv LIKE :search OR hoten LIKE :search");
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $conn->query("SELECT * FROM sinhvien");
}
$danh_sach_sv = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Khởi tạo các biến để phục vụ Câu 4 (Thống kê toàn cục hệ thống)
$tong_sv = count($danh_sach_sv);
$tong_hoc_bong = 0;
$sv_gioi = 0; $sv_kha = 0; $sv_tb = 0; $sv_yeu = 0;

// Tính toán thống kê điểm cao nhất, thấp nhất, trung bình các môn học (Câu 4)
$stmt_stat = $conn->query("SELECT 
    MAX(diem_php) as max_php, MIN(diem_php) as min_php, AVG(diem_php) as avg_php,
    MAX(diem_mysql) as max_mysql, MIN(diem_mysql) as min_mysql, AVG(diem_mysql) as avg_mysql,
    MAX(diem_html) as max_html, MIN(diem_html) as min_html, AVG(diem_html) as avg_html
    FROM sinhvien");
$stats = $stmt_stat->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hệ Thống Quản Lý Điểm Sinh Viên</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 25px; background-color: #f8f9fa; color: #333; }
        .container { max-width: 1300px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { color: #0056b3; text-align: center; text-transform: uppercase; margin-bottom: 30px; }
        h3 { border-left: 5px solid #007bff; padding-left: 10px; margin-top: 30px; color: #495057; }
        .action-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 15px; }
        .btn { padding: 10px 20px; text-decoration: none; font-weight: bold; border-radius: 4px; color: white; display: inline-block; border: none; cursor: pointer;}
        .btn-add { background-color: #28a745; }
        .btn-add:hover { background-color: #218838; }
        .btn-edit { background-color: #ffc107; color: #212529; padding: 5px 10px; font-size: 13px; }
        .btn-delete { background-color: #dc3545; padding: 5px 10px; font-size: 13px; }
        .search-form input[type="text"] { padding: 10px; width: 250px; border: 1px solid #ced4da; border-radius: 4px; }
        .search-form button { background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; background: white; }
        th, td { border: 1px solid #dee2e6; padding: 12px; text-align: center; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f8f9fa; }
        .hb-du { color: #28a745; font-weight: bold; background: #e8f5e9; padding: 4px 8px; border-radius: 4px; }
        .hb-khong { color: #6c757d; }
        .dashboard, .subject-dashboard { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-top: 15px; }
        .card { background: #f1f3f5; padding: 15px; border-radius: 6px; text-align: center; border-top: 4px solid #6c757d; }
        .card.primary { border-top-color: #007bff; }
        .card.success { border-top-color: #28a745; }
        .card.warning { border-top-color: #ffc107; }
        .card.danger { border-top-color: #dc3545; }
        .card-num { font-size: 24px; font-weight: bold; margin-top: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Hệ Thống Quản Lý Điểm Học Tập Sinh Viên</h2>

    <div class="action-bar">
        <a href="add.php" class="btn btn-add">+ Thêm Mới Sinh Viên</a>
        
        <form class="search-form" method="GET" action="index.php">
            <input type="text" name="search" placeholder="Nhập MSSV hoặc Họ tên..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Tìm kiếm</button>
            <?php if(!empty($search)): ?>
                <a href="index.php" style="margin-left: 10px; color: #dc3545; text-decoration: none;">Xóa bộ lọc</a>
            <?php endif; ?>
        </form>
    </div>

    <h3>Danh Sách Sinh Viên</h3>
    <table>
        <thead>
            <tr>
                <th>MSSV</th>
                <th>Họ Tên</th>
                <th>PHP</th>
                <th>MySQL</th>
                <th>HTML/CSS</th>
                <th>ĐTB (Câu 2)</th>
                <th>Xếp Loại (Câu 2)</th>
                <th>Học Bổng (Câu 3)</th>
                <th>Hành Động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($danh_sach_sv)): ?>
                <tr>
                    <td colspan="9" style="color: #6c757d; font-style: italic;">Không tìm thấy dữ liệu sinh viên phù hợp!</td>
                </tr>
            <?php else: ?>
                <?php foreach ($danh_sach_sv as $sv): 
                    // --- CÂU 2: Tính Điểm Trung Bình ---
                    $dtb = ($sv['diem_php'] * 2 + $sv['diem_mysql'] * 2 + $sv['diem_html']) / 5;
                    
                    // Phân loại học lực 
                    if ($dtb >= 8) { $xep_loai = "Giỏi"; $sv_gioi++; } 
                    elseif ($dtb >= 6.5) { $xep_loai = "Khá"; $sv_kha++; } 
                    elseif ($dtb >= 5) { $xep_loai = "Trung bình"; $sv_tb++; } 
                    else { $xep_loai = "Yếu"; $sv_yeu++; }

                    // --- CÂU 3: Xét điều kiện Học bổng ---
                    if ($dtb >= 8.0 && $sv['diem_php'] >= 7.0 && $sv['diem_mysql'] >= 7.0 && $sv['diem_html'] >= 7.0) {
                        $hoc_bong = "<span class='hb-du'>Đủ điều kiện</span>";
                        $tong_hoc_bong++;
                    } else {
                        $hoc_bong = "<span class='hb-khong'>Không đủ điều kiện</span>";
                    }
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($sv['mssv']); ?></td>
                        <td><?php echo htmlspecialchars($sv['hoten']); ?></td>
                        <td><?php echo $sv['diem_php']; ?></td>
                        <td><?php echo $sv['diem_mysql']; ?></td>
                        <td><?php echo $sv['diem_html']; ?></td>
                        <td><strong><?php echo round($dtb, 2); ?></strong></td>
                        <td><?php echo $xep_loai; ?></td>
                        <td><?php echo $hoc_bong; ?></td>
                        <td>
                            <a class="btn btn-edit" href="edit.php?mssv=<?php echo urlencode($sv['mssv']); ?>">Sửa</a>
                            <a class="btn btn-delete" href="delete.php?mssv=<?php echo urlencode($sv['mssv']); ?>" onclick="return confirm('Bạn chắc chắn muốn xóa sinh viên này?')">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <h3>Câu 4: Bảng Thống Kê Điểm Toàn Diện Theo Môn Học</h3>
    <div class="subject-dashboard">
        <div class="card primary">
            <div>PHP Cao Nhất / Thấp Nhất / TB</div>
            <div class="card-num" style="color: #28a745;"><?php echo isset($stats['max_php']) ? $stats['max_php'] : 0; ?> / <?php echo isset($stats['min_php']) ? $stats['min_php'] : 0; ?> / <?php echo isset($stats['avg_php']) ? round($stats['avg_php'], 2) : 0; ?></div>
        </div>
        <div class="card warning">
            <div>MySQL Cao Nhất / Thấp Nhất / TB</div>
            <div class="card-num" style="color: #fd7e14;"><?php echo isset($stats['max_mysql']) ? $stats['max_mysql'] : 0; ?> / <?php echo isset($stats['min_mysql']) ? $stats['min_mysql'] : 0; ?> / <?php echo isset($stats['avg_mysql']) ? round($stats['avg_mysql'], 2) : 0; ?></div>
        </div>
        <div class="card success">
            <div>HTML/CSS Cao Nhất / Thấp Nhất / TB</div>
            <div class="card-num" style="color: #007bff;"><?php echo isset($stats['max_html']) ? $stats['max_html'] : 0; ?> / <?php echo isset($stats['min_html']) ? $stats['min_html'] : 0; ?> / <?php echo isset($stats['avg_html']) ? round($stats['avg_html'], 2) : 0; ?></div>
        </div>
    </div>

    <h3>Thống Kê Số Lượng Hệ Thống</h3>
    <div class="dashboard">
        <div class="card primary"><div>Tổng số SV</div><div class="card-num"><?php echo $tong_sv; ?></div></div>
        <div class="card success"><div>Nhận Học bổng</div><div class="card-num"><?php echo $tong_hoc_bong; ?></div></div>
        <div class="card success"><div>Học lực GIỎI</div><div class="card-num" style="color:#28a745;"><?php echo $sv_gioi; ?></div></div>
        <div class="card warning"><div>Học lực KHÁ</div><div class="card-num" style="color:#fd7e14;"><?php echo $sv_kha; ?></div></div>
        <div class="card"><div>Học lực TRUNG BÌNH</div><div class="card-num" style="color:#6c757d;"><?php echo $sv_tb; ?></div></div>
        <div class="card danger"><div>Học lực YẾU</div><div class="card-num" style="color:#dc3545;"><?php echo $sv_yeu; ?></div></div>
    </div>
</div>

</body>
</html>