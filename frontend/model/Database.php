<?php
    class Database{
        private $host = "localhost";
        private $username = "root";
        private $password = "";
        private $database = "tgdd";
        private $conn;

        //Kiểm tra database đã tạo chưa, để tạo mới Database
        public static $instance;
        public static function getInstance(){
            if(!self::$instance){
                self::$instance = new Database();
            }
            return self::$instance;
        }
        
        public function __construct(){
            try{
                // Tạo kết nối đến database theo phương thức PDO
                $this->conn = new PDO("mysql:host=$this->host;dbname=$this->database", $this->username, $this->password);
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                // echo "Connect thành công";
            }catch(PDOException $e){
                echo "Connection failed: ".$e->getMessage();
            }
        }
        // Dùng cho câu lệnh SQL dạng INSERT, UPDATE hoặc DELETE
        public function execute($sql,$params = []){
            $stmt = $this->conn->prepare($sql);//Chuẩn bị câu lệnh SQL để thực thi
            return $stmt->execute( $params);//Thực thi câu lệnh SQL đã chuẩn bị
        }
        
        //Dùng cho câu lệnh SELECT
        public function getAll($sql){
            $stmt = $this->conn->prepare($sql);//Chuẩn bị câu lệnh SQL để thực thi
            $stmt->execute();                                //Thực thi câu lệnh SQL đã chuẩn bị
            //Lấy tất cả dữ liệu từ một truy vấn SELECT
            return $stmt->fetchAll();                       //Lấy tất cả kết quả truy vấn SQL
        }                                                   //Trả về: Mảng chứa tất cả các dòng dữ liệu
        //Lấy một dòng dữ liệu duy nhất từ truy vấn SELECT
        public function getOne($sql){
            $stmt = $this->conn->prepare($sql);//Chuẩn bị câu lệnh SQL để thực thi
            $stmt->execute();                                //Thực thi câu lệnh SQL đã chuẩn bị
            //Lấy 1 dữ liệu
            return $stmt->fetch();                          //Trả về: mảng chứa thông tin của một dòng
        }
    }    

?>


