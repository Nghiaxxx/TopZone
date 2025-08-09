<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;1,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../public/css/styleadminn.css">
    <link rel="stylesheet" href="../public/css/cssadmin.css">
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script
    src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js">
    </script>

</head>
<body>
    <div class="row">
        <div class="col-md-2 ">
            <div class="logo"><h1 class="text-center"><span>NHÓM</span><span class="text-white">7</span></h1></div>
            <hr>
            <p><i class="bi bi-pie-chart-fill me-2"></i><a  href="?page=statistic"> Quản lý thống kê</a></p>
            <p><i class="bi bi-tag-fill me-2"></i><a  href="?page=category"> Quản lý danh mục</a></p>
            <p><i class="bi bi-box-seam me-2"></i><a  href="?page=product"> Quản lý sản phẩm</a></p>
            <p><i class="bi bi-people-fill me-2"></i><a  href="?page=user"> Quản lý người dùng</a></p>
            <p><i class="bi bi-cart-fill me-2"></i><a  href="?page=order"> Quản lý đơn hàng</a></p>
            <p><i class="bi bi-chat-left-text-fill me-2"></i><a  href="?page=comment"> Quản lý bình luận</a></p>
            <hr>
            <div class="logout">
                <a href="?page=logout">         
                 <button>Đăng xuất</button>
                 </a>  
            </div>
        </div>
        <div class="col-md-10">
            <div class="top">
                <p>TRANG QUẢN TRỊ WEBSITE NHÓM 7</p>
                <div><span>Admin</span><img width="40px" height="40px" src="../public/img/vk.jpg" alt=""></div>
            </div>
            <div class="content">
            <button id="backToTop" style="display: none; position: fixed; bottom: 30px; right: 30px; background-color: #d7d7d7; color: white; border: none; padding: 10px 15px; border-radius: 50%; font-size: 1.5rem; cursor: pointer;"><i class="fa-solid fa-chevron-up"></i></button>
<script>
    const backToTopButton = document.getElementById('backToTop');
    window.onscroll = function () {
        if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
            backToTopButton.style.display = "block";
        } else {
            backToTopButton.style.display = "none";
        }
    };
    backToTopButton.onclick = function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };
</script>
<style>
    #backToTop {
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        transition: opacity 0.3s ease, transform 0.3s ease;
    }
    #backToTop:hover {
        background-color: #d7d7d7;
        transform: scale(1.1);
    }
</style>