<?php 
class CartController{
    private $productModel; //Khai báo
    //khởi tạo
    public function __construct(){
        require_once('model/ProductModel.php');//nhúng
        $this->productModel = new ProductModel();//Tạo đối tượng $productModel để sử dụng các phương thức từ model
    }
    
    public function addCart($id,$quantity){
        $product=$this->productModel->getProductById($id);//Lấy thông tin sản phẩm từ model dựa trên $id
        if(isset($_SESSION['cart'][$id])){                  //Nếu sản phẩm đã có trong giỏ hàng tăng số lượng
            $_SESSION['cart'][$id]['quantity']+=$quantity;  // Tăng số lượng nếu sản phẩm đã có trong giỏ
        }else{                                              //Nếu chưa có thêm sản phẩm vào giỏ kèm số lượng.
            $product['quantity']=$quantity;                 // Thêm số lượng vào sản phẩm mới
            $_SESSION['cart'][$id]=$product;                // Lưu sản phẩm vào giỏ
        }
        header('Location: index.php?page=cart');// Quay lại trang chủ
    }
    
    public function increaseQuantity($id){
        $_SESSION['cart'][$id]['quantity']+=1;                  // Tăng số lượng sản phẩm
        header('Location: index.php?page=cart');// Quay lại trang giỏ hàng
    }
    
    public function decreaseQuantity($id){
        if($_SESSION['cart'][$id]['quantity']>1){
            $_SESSION['cart'][$id]['quantity']--;               // Giảm số lượng sản phẩm (nếu > 1)
        }
        header('Location: index.php?page=cart');// Quay lại trang giỏ hàng
    }
    //Hiển thị giao diện giỏ hàng
    public function renderCart(){
        require_once('view/cart.php');//nhúng
    }

    public function removeItem($id) {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]); //// Xóa sản phẩm khỏi giỏ hàng
        }
        header('Location: index.php?page=cart'); // Quay lại trang giỏ hàng
    }
}
?>