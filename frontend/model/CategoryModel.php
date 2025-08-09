<?php 
    //Database::getInstance() để sử dụng các thao tác với cơ sở dữ liệu
    require_once('Database.php');//nhúng
    class CategoryModel{
        //Lấy tất cả danh mục
        public function getAllCategory(){
            $sql="SELECT * FROM DanhMuc";//Trả về danh sách tất cả các danh mục có trong bảng DanhMuc
            return Database::getInstance()->getAll($sql);
        }
        //Xóa danh mục
        public function deleteCategory($id){
            $sql="DELETE FROM DanhMuc WHERE IDDanhMuc=?";//Xóa một danh mục theo IDDanhMuc được truyền vào
            return Database::getInstance()->execute($sql,[$id]);
        }
        //Lấy danh mục theo ID
        public function getCategoryById($id){
            $sql="SELECT * FROM DanhMuc WHERE IDDanhMuc =$id";//Trả về danh mục theo IDDanhMuc
            return Database::getInstance()->getOne($sql);
        }
        //Thêm danh mục
        public function addCategory($data){
            $sql="INSERT INTO DanhMuc(TenDanhMuc,HinhAnh) VALUES (?,?)";//Thêm danh mục mới vào bảng DanhMuc
            $params=array_values($data);
            return Database::getInstance()->execute($sql,$params);
        }
        //Sửa danh mục
        public function editCategory($data){
            $sql="UPDATE DanhMuc SET TenDanhMuc=?,HinhAnh=? WHERE IDDanhMuc=?";//Cập nhật danh mục 
            $params=array_values($data);
            return Database::getInstance()->execute($sql,$params);
        }
    }
    
?>