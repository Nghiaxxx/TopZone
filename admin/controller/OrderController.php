<?php 

    class OrderController{
     private $orderModel;
    
     //khởi tạo
     public function __construct(){
         require_once('../frontend/model/OrderModel.php');
         $this->orderModel = new OrderModel();
     }
     //Tao trang danh muc
     public function renderOrder() {
        $orders=$this->orderModel->getAllOrder();
        require_once('view/order.php');
    }
    // public function updateOrder($id, $data) {
    //     if ($this->orderModel->updateOrder($id, $data)) {
    //         return "Cập nhật đơn hàng thành công";
    //     }
    //     return "Cập nhật đơn hàng không thành công";
    // }

    // Xóa đơn hàng
    public function deleteOrder($id) {
        $this->orderModel->deleteOrder($id);
        header('location: index.php?page=order');
        
    }
    
}
?>