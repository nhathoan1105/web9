<?php
include "config.php";
include "db_module.php";

$msg = "";
if (isset($_POST['submit'])) {
    $ten = $_POST['ten'];
    if (insertDanhMuc($conn, $ten)) {
        $msg = "✅ Thêm danh mục thành công!";
    } else {
        $msg = "❌ Lỗi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm danh mục</title>
</head>
<body class="container mt-4">
    <h2>Thêm mới danh mục</h2>
    <?php if ($msg != "") echo "<div class='alert alert-info'>$msg</div>"; ?>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Tên danh mục</label>
            <input type="text" name="ten" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Thêm</button>
        <a href="index.php" class="btn btn-secondary">Về trang chủ</a>
    </form>
</body>
</html>
