<?php 
    session_start();//Bắt đầu phiên làm việc || https://websitehcm.com/
    ob_start();//quản lý bộ đệm đầu ra || https://websitehcm.com/
    // session_unset(); //Xóa dữ liệu trong Session || https://websitehcm.com/
    require_once('view/header.php');//Nhúng hiển thị giao diện đầu trang
    $page = isset($_GET['page']) ? $_GET['page'] : 'home';// mặc định 'home'
    switch ($page){ //điều hướng đến các trang khác nhau dựa trên giá trị của $page
        case 'home';
            require_once('controller/ProductController.php'); //Nhúng
            $productController = new ProductController();//Tạo đối tượng
            $productController ->renderHome();//hiển thị trang
            break;//thoát khỏi vòng lặp 
        case 'product':
            if(isset($_GET['click'])){
                if(isset($_SESSION['click'])){
                    $_SESSION['click']++;
                }else{
                    $_SESSION['click']=1;
                }
            }else{
                $_SESSION['click']=1;
            };
            $click=$_SESSION['click'];
            require_once('controller/ProductController.php');//Nhúng
            $productController = new ProductController();//Tạo đối tượng
            $id =isset($_GET['id']) ? $_GET['id'] : "";//Lấy ID danh mục từ URL
            $productController ->renderProduct($id,$click);//hiển thị trang
            break;//thoát khỏi vòng lặp 
        case "detail":
            $id=$_GET['id'];//Lấy ID sản phẩm từ URL
            $data=isset($_POST) ? $_POST:'';
            require_once('controller/ProductController.php');//Nhúng
            $productController = new ProductController();//Tạo đối tượng
            $productController ->renderDetail($id,$data);//hiển thị trang
            break;//thoát khỏi vòng lặp
        case "addcart":
            $id=$_POST['id'];           //Lấy thông tin sản phẩm và số lượng
            $quantity=$_POST['quantity'];//Lấy thông tin sản phẩm và số lượng
            require_once('controller/CartController.php');//Nhúng
            $cartController = new CartController();//Tạo đối tượng
            $cartController ->addCart($id,$quantity);//Thêm sản phẩm vào giỏ hàng
            break;//thoát khỏi vòng lặp 
        case "cart":
            if (isset($_GET['action']) && $_GET['action'] === 'remove') {//Nếu có hành động remove, xóa sản phẩm khỏi giỏ hàng
            $id = $_GET['id']; 
            require_once('controller/CartController.php');//Nhúng
            $cartController = new CartController();//Tạo đối tượng
            $cartController->removeItem($id); 
            } else {                                                    //Nếu không, hiển thị trang giỏ hàng
            require_once('controller/CartController.php');//Nhúng
            $cartController = new CartController();//Tạo đối tượng
            $cartController ->renderCart();//hiển thị trang
            }
            break;//thoát khỏi vòng lặp 
        case "increase":
            $id=$_GET['id'];
            require_once('controller/CartController.php');//Nhúng
            $cartController = new CartController();//Tạo đối tượng
            $cartController ->increaseQuantity($id);
            break;//thoát khỏi vòng lặp 
        case "decrease":
            $id=$_GET['id'];
            require_once('controller/CartController.php');//Nhúng
            $cartController = new CartController();//Tạo đối tượng
            $cartController ->decreaseQuantity($id);
            break;//thoát khỏi vòng lặp 
        case "remove":
            $id = $_GET['id']; 
            require_once('controller/CartController.php');//Nhúng
            $cartController = new CartController();//Tạo đối tượng
            $cartController->removeItem($id); 
            break;//thoát khỏi vòng lặp 
        case "loginpage":
            require_once('controller/UserController.php');//Nhúng
            $userController = new UserController();//Tạo đối tượng
            $userController ->renderLogin();//hiển thị trang
            break;//thoát khỏi vòng lặp 
        case "login":
            $data=$_POST; //nếu lỗi thêm if isset vô
            require_once('controller/UserController.php');//Nhúng
            $userController = new UserController();//Tạo đối tượng
            $userController ->login($data);
            break;//thoát khỏi vòng lặp 
        case "logout":
            require_once('controller/UserController.php');//Nhúng
            $userController = new UserController();//Tạo đối tượng
            $userController ->logout();
            break;//thoát khỏi vòng lặp 
        case "registerpage":
            require_once('controller/UserController.php');//Nhúng
            $userController = new UserController();//Tạo đối tượng
            $userController ->renderRegister();//hiển thị trang
            break;//thoát khỏi vòng lặp 
        case "register":
            $data=$_POST;
            require_once('controller/UserController.php');//Nhúng
            $userController = new UserController();//Tạo đối tượng
            $userController ->register($data);
            break; //thoát khỏi vòng lặp 
        case 'order': // Hiển thị danh sách đơn hàng
            require_once('controller/OrderController.php');
            $orderController = new OrderController();
            $orders = $orderController->renderOrder(); // Lấy danh sách đơn hàng
            require_once('view/order.php'); // Hiển thị giao diện danh sách đơn hàng
            break;
        case 'createOrder': // Tạo đơn hàng
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST; // Lấy dữ liệu từ form
            require_once('controller/OrderController.php');
            $orderController = new OrderController();
            $message = $orderController->createOrder($data); // Thêm mới đơn hàng
            echo $message; // Hiển thị thông báo
            } else {
            require_once('view/createOrder.php'); // Hiển thị form tạo đơn hàng
            }
            break;
        case 'deleteOrder': // Xóa đơn hàng
            $id = isset($_GET['id']) ? $_GET['id'] : null;
            require_once('controller/OrderController.php');
            $orderController = new OrderController();
            $message = $orderController->deleteOrder($id); // Xóa đơn hàng
            echo $message; // Hiển thị thông báo
            break;
        case "news":
            require_once('controller/NewsController.php');
            $newsController = new NewsController();
            $newsController->renderNews();
            break;
        case "contact":
            require_once('controller/ContactController.php');
            $contactController = new ContactController();
            $contactController->renderContact();
            break;
        case "about":
            require_once('controller/AboutController.php');
            $aboutController = new AboutController();
            $aboutController->renderAbout();
            break;
        default:
            break;//thoát khỏi vòng lặp 
    }
    require_once('view/footer.php');    

?>