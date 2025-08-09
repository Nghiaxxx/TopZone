<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thế giới di động</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <link rel="stylesheet" href="../public/css/find.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="icon" type="img/png" href="../public/img/toplo.png">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>
    <nav>
        <div class="container">
            <ul>
                <!-- <li><a href="?page=home"><img style="width: 150px; margin-top: 10px;" src="../public/img/logotgdd.webp" alt=""></a></li> -->
                <li><a href="?page=home"><img style="width: 100px; margin-top: 10px;" src="../public/img/toplo.png" alt=""></a></li>
                <li><a style="font: 15px Roboto,sans-serif; font-weight:600;" href="?page=home">Trang chủ</a></li>
                <li class="menu-item">
                <a style="font: 15px Roboto,sans-serif; font-weight:600;" href="?page=product">Sản phẩm</a>
                <ul class="dropdown">
                    <li><a href="?page=product">Điện thoại</a></li>
                    <li><a href="?page=product">Laptop</a></li>
                    <li><a href="?page=product">Tablet</a></li>
                    <li><a href="?page=product">Phụ kiện</a></li>
                </ul>
            </li>
                <li><a style="font: 15px Roboto,sans-serif; font-weight:600;" href="?page=news">Tin tức</a>
                <li><a style="font: 15px Roboto,sans-serif; font-weight:600;" href="?page=contact">Liên hệ</a>
                <li><a style="font: 15px Roboto,sans-serif; font-weight:600;" href="?page=about">Giới thiệu</a>
                <li><a href="?page=cart"><button>
                    <i class="fa-solid fa-cart-shopping"></i>
                                 <span style="margin-left: 5px;">
                                <?php  if(isset($_SESSION['cart'])){
                                        $total=0;
                                        foreach($_SESSION['cart'] as $p){
                                        $total+=$p['quantity'];
                                        }
                                        echo $total;}
                                        ?>
                            </span></button></a>
                </li>
                <ul class="special-group">
                <div class="tim-container">
                    <form action="?page=product" method="POST">
                        <input class="tim-checkbox" type="checkbox" checked="">
                        <div class="tim-mainbox">
                            <div class="tim-icon-container">
                                <svg viewBox="0 0 512 512" height="1em" xmlns="http://www.w3.org/2000/svg" class="tim-search-icon">
                                    <path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"></path>
                                </svg>
                            </div>
                            <input class="tim-search-input" placeholder="Tìm kiếm sản phẩm" type="text" name="search" required>
                            </form>
                        </div>
                    </div> 
                <li class="special"><a style="font: 15px Roboto,sans-serif; font-weight:600;" href=""><i class="fas fa-receipt"></i></a></li>
                <?php if(isset($_SESSION['user'])) { ?>
                <li><a style="font: 15px Roboto,sans-serif; font-weight:600;" href="?page=logout">Đăng xuất</a></li>
                    <?php } else { ?>
                <li class="special"><a style="font: 14px Roboto,sans-serif; font-weight:600;" href="?page=loginpage"><i class="fa-solid fa-user"></i></a></li>
                    <?php } ?>
                </ul>
            </ul>
        </div>
    </nav>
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


   