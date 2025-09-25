<?php
include "config.php";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trang chủ</title>
  <!-- Bootstrap 4.1.3 -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
  <style>
    body { background-color: #f8f9fa; }
    .sidebar { min-height: 100vh; border-right: 1px solid #dee2e6; }
    .sidebar .nav-link.active { background-color: #007bff; color: #fff !important; }
  </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="index.php">Hệ thống Quản lý Hàng hóa</a>
</nav>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-2 bg-light sidebar p-3">
      <h5 class="mb-3">Danh mục</h5>
      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="nav-link <?php echo !isset($_GET['id_dm']) ? 'active' : ''; ?>" href="index.php">Tất cả sản phẩm</a>
        </li>
        <?php
        $sql = "SELECT * FROM tbl_danhmuc";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
          $active = (isset($_GET['id_dm']) && $_GET['id_dm'] == $row['id']) ? 'active' : '';
          echo '<li class="nav-item">
                  <a class="nav-link '.$active.'" href="index.php?id_dm='.$row['id'].'">'.$row['ten'].'</a>
                </li>';
        }
        ?>
      </ul>
      <div class="mt-4">
        <a href="themdm.php" class="btn btn-primary btn-sm btn-block">+ Thêm danh mục</a>
        <a href="themsp.php" class="btn btn-success btn-sm btn-block">+ Thêm sản phẩm</a>
      </div>
    </div>

    <!-- Content -->
    <div class="col-10 p-4">
      <h4 class="mb-4">
        <?php echo isset($_GET['id_dm']) ? "Sản phẩm theo danh mục" : "Tất cả sản phẩm"; ?>
      </h4>
      <div class="row">
        <?php
        if (isset($_GET['id_dm'])) {
          $id_dm = intval($_GET['id_dm']);
          $sql_sp = "SELECT * FROM tbl_sanpham WHERE id_dm=$id_dm";
        } else {
          $sql_sp = "SELECT * FROM tbl_sanpham";
        }
        $result_sp = $conn->query($sql_sp);

        if ($result_sp->num_rows > 0) {
          while ($sp = $result_sp->fetch_assoc()) {
            echo '
            <div class="col-md-3 mb-4">
              <div class="card h-100 shadow-sm">
                <div class="card-body">
                  <h5 class="card-title">'.htmlspecialchars($sp['ten']).'</h5>
                  <p class="card-text text-muted">'.htmlspecialchars($sp['mota']).'</p>
                  <p class="text-danger font-weight-bold">'.number_format($sp['gia'], 0, ',', '.').' VND</p>
                </div>
              </div>
            </div>';
          }
        } else {
          echo "<p>Không có sản phẩm nào.</p>";
        }
        ?>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap 4.1.3 JS -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
</body>
</html>
