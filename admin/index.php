<?php 
    session_start();
    // ob_start();
    if(!isset($_SESSION['user']['VaiTro']) || $_SESSION['user']['VaiTro']!=1) {
        header('Location: ../frontend/index.php?page=loginpage');
    }
    require_once('view/header.php');
    require_once('controller/CategoryController.php');
    require_once('controller/ProductController.php');
    require_once('controller/UserController.php');
    require_once('controller/OrderController.php');
    $categoryController = new CategoryController();
    $productController = new ProductController();
    $userController = new UserController();
    $orderController = new OrderController();
    $page=$_GET['page'] ?? 'category';
    switch($page){
        case "category":
            $categoryController->renderCategory();
            break;
        case "product":
            $productController->renderProduct();
            break;
        case "user":
            $userController->renderUser();
            break;
        case "comment":
            $productController->renderComment();
            break;
        case "order":
            $orderController->renderOrder();
            break;
        case "showaddcate":
            $categoryController->renderAddCate();
            break;
        case "showaddpro":
            $productController->renderAddPro();
            break;
        case "addcate":
            $data=$_POST;
            $data['HinhAnh'] = $_FILES['HinhAnh']['name'];
            move_uploaded_file($_FILES['HinhAnh']['tmp_name'],"../public/img/".$_FILES['HinhAnh']['name']);
            $categoryController->addCategory($data);
            break;
        case "addpro":
            $data=$_POST;
            $data['HinhAnh'] = $_FILES['HinhAnh']['name'];
            move_uploaded_file($_FILES['HinhAnh']['tmp_name'],"../public/img/".$_FILES['HinhAnh']['name']);
            $productController->addProduct($data);
            break;
        case "deletecate":
            if(isset($_GET['id'])) $id=$_GET['id'];
            $categoryController->deleteCategory($id);
            break;
        case "deletepro":
            if(isset($_GET['id'])) $id=$_GET['id'];
            $productController->deleteProduct($id);
            break;
        case "deletecomment":
            if(isset($_GET['id'])) $id=$_GET['id'];
            $productController->deleteComment($id);
            break;
        case "deleteorder":
            if(isset($_GET['id'])) $id=$_GET['id'];
            $orderController->deleteOrder($id);
            break;
        case "showeditcate":
            if(isset($_GET['id'])) $id=$_GET['id'];
            $categoryController->renderEditCate($id);
            break;
        case "showeditpro":
            if(isset($_GET['id'])) $id=$_GET['id'];
            $productController->renderEditPro($id);
            break;
        case "editcate":
            $data=$_POST;
            $data['HinhAnh'] = $_FILES['HinhAnh']['name'];
            move_uploaded_file($_FILES['HinhAnh']['tmp_name'],"../public/img/".$_FILES['HinhAnh']['name']);
            $data['id']=$_GET['id'];
            $categoryController->editCategory($data);
            break;
        case "editpro":
            $data=$_POST;
            $data['HinhAnh'] = $_FILES['HinhAnh']['name'];
            move_uploaded_file($_FILES['HinhAnh']['tmp_name'],"../public/img/".$_FILES['HinhAnh']['name']);
            $data['id']=$_GET['id'];
            $productController->editProduct($data);
            break;
        case "statistic":
            require_once('controller/StatisticController.php');
            $statisticController = new StatisticController();
            $statisticController ->renderStatistic();
            break;
        case "an":
            if(isset($_GET['id'])) $id=$_GET['id'];
            $productController->hiddenProduct($id);
            break;
        case "hien":
            if(isset($_GET['id'])) $id=$_GET['id'];
            $productController->enableProduct($id);
            break;
        case "toggleBlockUser":
            $userController->toggleBlockUser();
            break;
        case "logout":
            $userController->logout();
            break;
    }
    require_once('view/footer.php');

?>