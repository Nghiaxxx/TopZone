<?php 

    class UserController{
     private $userModel;
    
     //khởi tạo
     public function __construct(){
         require_once('../frontend/model/UserModel.php');
         $this->userModel = new UserModel();
     }
     //Tao trang danh muc
     public function renderUser(){
         $users=$this->userModel->getAllUser();
         require_once('view/user.php');
     }
     public function logout(){
        unset($_SESSION['user']);
        header('location: index.php');
    }
       // Chặn/mở chặn người dùng
       public function toggleBlockUser() {
        if (isset($_GET['id']) && isset($_GET['block'])) {
            $userId = $_GET['id'];
            $Status = $_GET['block']; // 1: Chặn, 0: Mở chặn
            $this->userModel->toggleBlockUser($userId,  $Status);
            // Quay lại trang quản lý người dùng
            header("Location: index.php?page=user");
        }
    }
    }
?>