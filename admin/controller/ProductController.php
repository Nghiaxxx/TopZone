<?php 
ob_start();
    class ProductController{
        //thuộc tính
        private $productModel;
        private $categoryModel;
        //khởi tạo
        public function __construct(){
            require_once('../frontend/model/ProductModel.php');
            $this->productModel = new ProductModel();
            require_once('../frontend/model/CategoryModel.php');
            $this->categoryModel = new CategoryModel();
        }
        //Tao trang danh muc
        public function renderProduct(){
            $products=$this->productModel->getAllProduct();
            require_once('view/product.php');
        }
        //show bên addpro
        public function renderAddPro(){
            $categories = $this->categoryModel->getAllCategory(); // lấy tất cả danh mục bên CategoryModel
            require_once('view/addpro.php');
        }
        //thêm sản phẩm
        public function addProduct($data){
            $this->productModel->addProduct($data);
            header('location: index.php?page=product');
        }

        //xóa sản phẩm
        public function deleteProduct($id){
            $this->productModel->deleteProduct($id);
            header('location: index.php?page=product');
        }
         //show bên editpro
        public function renderEditPro($id){
            $product=$this->productModel->getProductById($id);
            $categories = $this->categoryModel->getAllCategory();//new
            require_once('view/editpro.php');
        }
        //sửa sản phẩm
        public function editProduct($data){
            $product=$this->productModel->editProduct($data);
            require_once('view/editpro.php');
            header('location: index.php?page=product');
            exit();
        }
        public function renderComment() {
            $comments = $this->productModel->getAllComments(); // Lấy tất cả bình luận từ model
            require_once('view/comment.php'); // Gọi file view để hiển thị
        }
        public function deleteComment($id){
            $this->productModel->deleteComment($id);
            header('location: index.php?page=product');
        }

        public function hiddenProduct($id){
            $this->productModel->hiddenProduct($id);
            header('Location: index.php?page=product');
        }
        public function enableProduct($id){
            $this->productModel->enableProduct($id);
            header('Location: index.php?page=product');
        }
        
    }

?>