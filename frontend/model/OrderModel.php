<?php
//Database::getInstance() để sử dụng các thao tác với cơ sở dữ liệu
require_once('Database.php');//nhúng
class OrderModel {
    // Lấy tất cả đơn hàng
    public function getAllOrder() {
        $sql ="SELECT * FROM orders";
        return Database::getInstance()->getAll($sql);
    }
    // Thêm mới đơn hàng
    public function createOrder($data) {
        $sql = "INSERT INTO orders (TenSP, quantity, TongTien, TenKhachHang, DiaChi, SoDienThoai, created_at, gmail, status)
                VALUES (?, ?, ?, ?, ?, ?, NOW(), ?, ?)";
        $params=array_values($data);
        return Database::getInstance()->execute($sql,$params);
    }
    // Xóa đơn hàng
    public function deleteOrder($id) {
        $sql = "DELETE FROM orders WHERE id = ?";
        return Database::getInstance()->execute($sql,[$id]);
    }
}
?>
