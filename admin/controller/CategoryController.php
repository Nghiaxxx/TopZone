<?php 
    class CategoryController{
        //thuộc tính
        private $categoryModel;
        //khởi tạo
        public function __construct(){
            require_once('../frontend/model/CategoryModel.php');
            $this->categoryModel = new CategoryModel();
        }
        //Tao trang danh muc
        public function renderCategory(){
            $categories=$this->categoryModel->getAllCategory();
            require_once('view/category.php');
        }
        //show thêm danh mục
        public function renderAddCate(){
            require_once('view/addcate.php');
        }
        //thêm danh mục
        public function addCategory($data){
            $this->categoryModel->addCategory($data);
            header('location: index.php?page=category');
        }
        //Xóa danh mục
        public function deleteCategory($id){
            $this->categoryModel->deleteCategory($id);
            header('location: index.php?page=category');
        }
        //show sửa danh mục
        public function renderEditCate($id){
            $category=$this->categoryModel->getCategoryById($id);
            require_once('view/editcate.php');
        }
        //sửa danh mục
        public function editCategory($data){
            $category=$this->categoryModel->editCategory($data);
            require_once('view/editcate.php');
            header('location: index.php?page=category');
        }
    }

?>