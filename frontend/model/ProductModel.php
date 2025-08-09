<?php
    //Database::getInstance() để sử dụng các thao tác với cơ sở dữ liệu
    require_once('Database.php');//nhúng
    class ProductModel{
        //Lấy tất cả sản phẩm
        public function getAllProduct(){
            $sql="SELECT * FROM SanPham";
            return Database::getInstance()->getAll($sql);
        }
        public function getAllProductLimit($click){
            // echo $click;
            if($click==1){
                $sql="SELECT * FROM SanPham limit 10";
            }else{
                $quantity=$click*10;
                $sql="SELECT * FROM SanPham limit $quantity";
            }
            return Database::getInstance()->getAll($sql);
        }
        //Lấy sản phẩm nổi bật
        public function getHotProduct(){
            $sql="SELECT * FROM SanPham WHERE Hot=1 AND status = 0 LIMIT 12";
            return Database::getInstance()->getAll($sql);
        }
        //Lấy sản phẩm theo danh mục
        public function getProByCate($id){
            if($id==2){
                $sql="SELECT * FROM SanPham WHERE IDDanhMuc=2 AND status = 0";
            }else{
                $sql="SELECT * FROM SanPham WHERE IDDanhMuc=$id";
            
            }
            return Database::getInstance()->getAll($sql);
        }
        //lấy sản phẩm theo id
        public function getProductById($id){
            $sql="SELECT * FROM SanPham WHERE IDSanPham=$id";
            return Database::getInstance()->getOne($sql);
        }
        //Lấy sản phẩm liên quan
        public function getRelateProduct($id){
            $sql="SELECT * FROM SanPham WHERE IDDanhMuc=(SELECT IDDanhMuc FROM SanPham WHERE IDSanPham=$id) AND IDSanPham!=$id";
            return Database::getInstance()->getAll($sql);
        }
        //Lấy tên danh mục và số lượng sản phẩm theo danh mục
        public function getcoutProByCate(){
            $sql="SELECT TenDanhMuc, COUNT(IDSanPham) as SOLUONG FROM SanPham INNER JOIN DanhMuc ON SanPham.IDDanhMuc=DanhMuc.IDDanhMuc GROUP BY TenDanhMuc";
            return Database::getInstance()->getAll($sql);
        }
        //done thêm sản phẩm cho trang admin
        public function addProduct($data){
            $sql="INSERT INTO SanPham(IDDanhMuc,TenSanPham,GiaTien,Hot,SoLuong,MoTa,QuaTang,ThongSo1,ThongSo2,HinhAnh) VALUES (?,?,?,?,?,?,?,?,?,?)";
            $params=array_values($data);
            return Database::getInstance()->execute($sql,$params);
        }
        //Sửa sản phẩm
        public function editProduct($data){
            $sql="UPDATE SanPham SET IDDanhMuc=?,TenSanPham=?,GiaTien=?,Hot=?,SoLuong=?,MoTa=?,QuaTang=?,ThongSo1=?,ThongSo2=?,HinhAnh=? WHERE IDSanPham=?";
            $params=array_values($data);
            return Database::getInstance()->execute($sql,$params);
        }
        //done xóa sản phẩm
        public function deleteProduct($id){
            $sql="DELETE FROM SanPham WHERE IDSanPham=?";
            return Database::getInstance()->execute($sql,[$id]);
        }
        //an san pham
        public function hiddenProduct($id){
            $sql ="UPDATE SanPham SET status = 1 WHERE IDSanPham=$id";
            return Database::getInstance()->execute($sql);
        }
        //hien thi san pham
        public function enableProduct($id){
            $sql ="UPDATE SanPham SET status = 0 WHERE IDSanPham=$id";
            return Database::getInstance()->execute($sql);
        }
        //them binh luan
        public function addComment($data){
            $sql ="INSERT INTO comments (name, comment, post_id) VALUES (?, ?, ?)";
            $params=array_values($data);
            return Database::getInstance()->execute($sql,$params);
        }
        //lay binh luan
        public function getCommentByProductId($id){
            $sql="SELECT * FROM comments WHERE post_id=$id";
            return Database::getInstance()->getAll($sql);
        }
        //xoa binh luan
        public function deleteComment($id){
            $sql="DELETE FROM comments WHERE id=?";
            return Database::getInstance()->execute($sql,[$id]);
        }
        //Lấy tất cả comment
        public function getAllComments() {
            $sql = "SELECT * FROM comments"; 
            return Database::getInstance()->getAll($sql);
        }
        //Tìm kiếm sản phẩm
        public function searchProByName($name) {
            $sql = "SELECT * FROM SanPham WHERE TenSanPham LIKE '%$name%'";
            return Database::getInstance()->getAll($sql);
        }
        
    }
?>