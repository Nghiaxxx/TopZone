<?php 
     //Database::getInstance() để sử dụng các thao tác với cơ sở dữ liệu
    require_once('Database.php');//nhúng
    //Khai báo
    class UserModel{
        public function getUser($data){
            $sql="SELECT * FROM User WHERE Email='".$data['Email']."' AND Pass='".$data['Pass']."'"; //Kiểm tra thông tin đăng nhập của người dùng
            return Database::getInstance()->getOne($sql);//Truy vấn 1 dòng dữ liệu
        }
        //thêm user
        public function addUser($data){
            $sql="INSERT INTO User(Email,Pass,HoTen,DiaChi) VALUES(?,?,?,?)"; //thêm người dùng mới
            $params=array_values($data);                        //// Chuyển giá trị mảng $data thành danh sách các tham số
            return Database::getInstance()->execute($sql,$params);// Thực thi câu lệnh sql
        }
        //lấy tất cả user
        public function getAllUser(){
            $sql="SELECT * FROM User";      //  lấy tất cả user
            return Database::getInstance()->getAll($sql);//Truy xuất toàn bộ người dùng trong bảng User
        }
         // Chặn hoặc mở chặn người dùng
        public function toggleBlockUser($userId, $status) {
            $sql = "UPDATE User SET is_blocked = ? WHERE IDUser= ?";
            $params = [$status, $userId];
            return Database::getInstance()->execute($sql, $params);
        

    }
}
?>