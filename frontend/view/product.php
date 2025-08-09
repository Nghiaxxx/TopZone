<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../public/css/dongho.css">
    <link rel="stylesheet" href="../public/css/footpro.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="icon" type="img/png" href="../public/img/iconmini.png">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>
    <div class="owl-carousel">
        <img src="../public/img/9s.jpg" alt="">
        <img src="../public/img/8s.png" alt="">
        <img src="../public/img/7s.png" alt="">
        <img src="../public/img/6s.jpg" alt="">
        <img src="../public/img/5s.png" alt="">
        <img src="../public/img/4s.jpg" alt="">
        <img src="../public/img/3s.png" alt="">
        <img src="../public/img/2s.png" alt="">
        <img src="../public/img/1s.png" alt="">
    </div>
    <div class="app__container">
        <div class="grid">
            <div class="grid__row app__content">
                <div class="grid__column-2">
                    <div class="category">
                        <h3 class="category__heading">
                            <i class="category__heading-icon fa-solid fa-list"></i>Danh mục
                        </h3>
                       
                            <li class="category-item category-item--active">
                                <a class="category-item__link"  href="?page=product">Tất cả</a>
                            </li>
                            <?php if(isset($categories)) { foreach($categories as $c){ ?>
                            <li class="category-item category-item--active">
                                <a class="category-item__link" href="?page=product&id=<?=$c['IDDanhMuc']?>"><?=$c['TenDanhMuc']?></a>
                            </li>
                            <?php }} ?>                          
                        </ul>
                            </div>
                </div>
                <div  class="grid__column-10">
                    <div class="home-filter">
                        <span class="home-filter__label">Sắp xếp theo</span>
                        <button class="home-filter__btn btn">Phổ biến</button>
                        <button class="home-filter__btn btn">Mới nhất</button>
                        <button class="home-filter__btn btn">Bán chạy</button>
                        <div class="select-input">
                            <span class="select-input__label">Giá</span>
                            <i class="select-input__icon fas fa-angle-down"></i>
                            <ul class="select-input__list">
                                <li class="select-input__item">
                                    <a href="#" class="select-input__link">Thấp đến cao</a>
                                </li>
                                <li class="select-input__item">
                                    <a href="#" class="select-input__link">Cao đến thấp</a>
                                </li>
                            </ul>
                        </div>
                        <div class="home-filter__page">
                            
                            <div class="home-filter__page-control">
                                
                            </div>
                        </div>
                    </div>
            <div  class="home-product">   
            <div class="grid__row">
                </div>
                <section class="product-gallery-one">
                    <div class="container">
                        <div class="product-gallery-one-content">
                            <div class="product-gallery-one-content-tittles"></div>
                            <div class="product-gallery-one-content-product">
                            <?php 
                                    if(isset($products)) { foreach($products as $p){ ?>
                                    <div class="product-gallery-one-content-product-item">
                                        <img src="../public/img/<?=$p['HinhAnh']?>" alt="">
                                        <a href="?page=detail&id=<?=$p['IDSanPham']?>">
                                    <div class="product-gallery-one-content-product-item-text">
                                        <li class="pro-name-dt"><?=$p['TenSanPham']?></li>
                                            <span class="installment"><?=$p['ThongSo1']?></span>
                                            <span class="installment"><?=$p['ThongSo2']?>"</span>
                                        <li class="pro-price-dt"><?php echo number_format($p['GiaTien'], 0, ',','.') ?><sup>₫</sup></li>
                                    <li>Quà <?=$p['QuaTang']?><sup>đ</sup></li>
                                </div>
                            </div> </a>     
                                <?php }} ?>  
                            </div>
                        </div>
                    </section>
                <a href="?page=product&click=more">
                <button class="product-gallery-one-content-product-btn">Xem thêm điện thoại</button>
                </a>
            </div>  
        </div>  
    </div>
    <br><br>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
                nav: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    }
                },
                navText: ['<i class="fa-solid fa-chevron-left"></i>','<i class="fa-solid fa-chevron-right"></i>']
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var video = document.getElementById("rounded-video");
            video.addEventListener("ended", function () {
                video.currentTime = 0;
                video.play();
            });
        });
    </script>
    <style>
        
        .owl-carousel {
            width: 80%; 
            margin: 40px auto;
            padding: 0 20px;
                
        }
        
        .owl-carousel img {
            border-radius: 10px;
            height:200px;
        }
        
        .owl-nav {
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            transform: translateY(-50%);
            display: flex;
            justify-content: space-between;
            padding: 0 12px;
        }
        
        .owl-nav button {
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 22px;
            pointer-events: all;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            cursor: pointer; 
        }
        
        .owl-prev {
            margin-left: 10px;
        }
        
        .owl-next {
            margin-right: 10px;
        }
        </style>
</body>
</html>