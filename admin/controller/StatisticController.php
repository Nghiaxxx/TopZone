<?php 
    class StatisticController{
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
        public function renderStatistic(){
            $products=$this->productModel->getAllProduct();
            $coutProByCate = $this->productModel ->getcoutProByCate();
            require_once('view/statistic.php');
        }
    }
?>