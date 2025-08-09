<?php 

    class ProductController{
        //thuộc tính
        private $productModel;      //Khai báo
        private $categoryModel;     //Khai báo
        //khởi tạo
        public function __construct(){
            require_once('model/ProductModel.php');//nhúng
            $this->productModel = new ProductModel();//Tạo đối tượng $productModel để sử dụng các phương thức từ model
            require_once('model/CategoryModel.php');//nhúng
            $this->categoryModel = new CategoryModel();//Tạo đối tượng $categorytModel để sử dụng các phương thức từ model
        }
        //tạo trang chủ hiển thị giao diện
        public function renderHome(){
            $productsHot=$this->productModel->getHotProduct();            //Lấy danh sách sản phẩm hot  
            $productsCate1=$this->productModel->getProByCate(1);     //Lấy sản phẩm thuộc danh mục có ID = 1  
            $productsCate2=$this->productModel->getProByCate(2); //Lấy sản phẩm thuộc danh mục có ID = 2 
            require_once('view/home.php');//nhúng
        }
        //tạo trang sản phẩm hiển thị giao diện
        public function renderProduct($id, $click) {
            if (isset($_POST['search']) && ($_POST['search'])) {
                $keyword = $_POST['search'];
                $products = $this->productModel->searchProByName($keyword); 
            } elseif ($id) {
                $products = $this->productModel->getProByCate($id);
            } else {
                $products = $this->productModel->getAllProductLimit($click);
            }
            $categories = $this->categoryModel->getAllCategory();
            require_once('view/product.php');
        }
        
         
        //tạo trang chi tiết để hiển thị chi tiết sản phẩm
        public function renderDetail($id,$data){
            $product=$this->productModel->getProductById($id);//lấy sản phẩm có ID = $id
            $relateProduct = $this->productModel->getRelateProduct($id);//lấy danh sách sản phẩm liên quan
            $comments = $this->productModel->getCommentByProductId($id);
            require_once('view/detail.php');//nhúng
            if(!empty($data)){
                $this->productModel->addComment($data);
                header("Location: index.php?page=detail&id=$id");
            }
        }

        
    }

?>
