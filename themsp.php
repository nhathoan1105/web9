<?php
include "config.php";
include "db_module.php";

$msg = "";
if (isset($_POST['submit'])) {
    $ten = $_POST['ten'];
    $mota = $_POST['mota'];
    $gia = $_POST['gia'];
    $id_dm = $_POST['id_dm'];

    if (insertSanPham($conn, $ten, $mota, $gia, $id_dm)) {
        $msg = "✅ Thêm sản phẩm thành công!";
    } else {
        $msg = "❌ Lỗi: " . $conn->error;
    }
}
$danhmucs = getAllDanhMuc($conn);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>
</head>
<body class="container mt-4">
    <h2>Thêm mới sản phẩm</h2>
    <?php if ($msg != "") echo "<div class='alert alert-info'>$msg</div>"; ?>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text" name="ten" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="mota" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Giá</label>
            <input type="number" name="gia" class="form-control" step="0.01" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Danh mục</label>
            <select name="id_dm" class="form-select" required>
                <?php while ($row = $danhmucs->fetch_assoc()) { ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo $row['ten']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Thêm</button>
        <a href="index.php" class="btn btn-secondary">Về trang chủ</a>
    </form>
</body>
</html>
