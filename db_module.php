<?php
// Lấy tất cả danh mục
function getAllDanhMuc($conn) {
    $sql = "SELECT * FROM tbl_danhmuc ORDER BY id DESC";
    return $conn->query($sql);
}

// Thêm danh mục
function insertDanhMuc($conn, $ten) {
    $ten = $conn->real_escape_string($ten);
    $sql = "INSERT INTO tbl_danhmuc (ten) VALUES ('$ten')";
    return $conn->query($sql);
}

// Lấy tất cả sản phẩm
function getAllSanPham($conn) {
    $sql = "SELECT * FROM tbl_sanpham ORDER BY id DESC";
    return $conn->query($sql);
}

// Lấy sản phẩm theo danh mục
function getSanPhamByDanhMuc($conn, $id_dm) {
    $id_dm = intval($id_dm);
    $sql = "SELECT * FROM tbl_sanpham WHERE id_dm = $id_dm ORDER BY id DESC";
    return $conn->query($sql);
}

// Thêm sản phẩm
function insertSanPham($conn, $ten, $mota, $gia, $id_dm) {
    $ten = $conn->real_escape_string($ten);
    $mota = $conn->real_escape_string($mota);
    $gia = floatval($gia);
    $id_dm = intval($id_dm);

    $sql = "INSERT INTO tbl_sanpham (ten, mota, gia, id_dm) 
            VALUES ('$ten', '$mota', '$gia', '$id_dm')";
    return $conn->query($sql);
}
?>
