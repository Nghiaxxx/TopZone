<?php

require_once('model/OrderModel.php');

class OrderController {
    private $orderModel;

    public function __construct() {
        require_once('model/OrderModel.php');//nhúng
        $this->orderModel = new OrderModel();
    }

    // Hiển thị danh sách đơn hàng
    public function renderOrder() {
        $orders=$this->orderModel->getAllOrder();
        require_once('view/order.php');
    }

    // Tạo mới một đơn hàng
    public function createOrder($data) {
        // Lấy thông tin người nhận
        $TenKhachHang = $data['TenKhachHang'];
        $DiaChi = $data['DiaChi'];
        $SoDienThoai = $data['SoDienThoai'];
        $gmail = $data['gmail'];
        
        // Lấy các sản phẩm trong giỏ hàng
        $cart = $_SESSION['cart'];
        $totalPrice = 0;
        
        // Tính tổng tiền
        foreach ($cart as $item) {
            $totalPrice += $item['quantity'] * $item['GiaTien'];
        }
    
        // Lưu thông tin đơn hàng vào database
        $orderData = [
            'TenSP' => json_encode(array_column($cart, 'TenSanPham')), // Lưu tên sản phẩm
            'quantity' => json_encode(array_column($cart, 'SoLuong')), // Lưu số lượng
            'TongTien' => $totalPrice,
            'TenKhachHang' => $TenKhachHang,
            'DiaChi' => $DiaChi,
            'SoDienThoai' => $SoDienThoai,  
            'gmail' => $gmail,
            'status' => 'Đang xử lý', // Mặc định trạng thái là "Đang xử lý"
        ];
    
        // Gọi Model để lưu đơn hàng vào DB
        $orderModel = new OrderModel();
        $orderModel->createOrder($orderData);
        
        // Xóa giỏ hàng sau khi đặt hàng
        unset($_SESSION['cart']);
        
        require_once('view/endorder.php');
    }
     // Xóa đơn hàng
     public function deleteOrder($id) {
        if ($this->orderModel->deleteOrder($id)) {
            return "Đơn hàng đã bị xóa";
        }
        return "Đơn hàng xóa không thành công";
    }
}
?>
