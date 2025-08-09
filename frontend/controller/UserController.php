<?php 
    class UserController{
        private $userModel;
        //khởi tạo
        public function __construct(){
            require_once('model/UserModel.php');//nhúng
            $this->userModel = new UserModel();
        }

        public function renderLogin(){
            require_once('view/login.php');//nhúng
        }
         //đăng nhập
        public function login($data){ //Nhận dữ liệu $data từ form đăng nhập
            $user=$this->userModel->getUser($data);//Gọi phương thức getUser trong UserModel
            if($user){
                   // Kiểm tra xem người dùng có bị chặn không
                if ($user['is_blocked'] == 1) {
                echo "Tài khoản của bạn đã bị chặn. Vui lòng liên hệ quản trị viên.";
                exit;
                }
                echo "OK";
                $_SESSION['user']=$user;
                if($user['VaiTro']==1){
                    header('Location: ../admin/index.php');//Admin (VaiTro = 1): Đến trang quản trị (../admin/index.php)
                }else{
                    header('Location: index.php');        //Người dùng đến trang chủ (index.php).
                }
            }else{
                header('Location: index.php?page=loginpage');//Nếu không có người dùng chuyển hướng về trang đăng nhập
            }
        }
        //đăng xuất
        public function logout(){
            unset($_SESSION['user']); //Xóa session của người dùng
            header('location: index.php');//Chuyển hướng về trang chủ
        }
        //show đăng ký
        public function renderRegister(){
            require_once('view/register.php');//nhúng
        }
        public function register($data){
            $result=$this->userModel->addUser($data);//Gọi phương thức addUser trong UserModel để thêm người dùng mới
            if($result){                                   //Nếu đăng ký thành công
                header('Location: index.php?page=loginpage');//Chuyển hướng về trang đăng nhập
            }
        }
        //show user
        public function renderUser(){
            $users=$this->userModel->getAllUser();//Gọi phương thức getAllUser trong UserModel để lấy danh sách người dùng
            require_once('view/user.php');//nhúng
        }
    }
?>