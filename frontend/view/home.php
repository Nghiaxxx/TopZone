<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../public/css/phu.css">
    <link rel="stylesheet" href="../public/css/foot.css">
</head>
<body>
<div id="slider-container" style="width: 100%; overflow: hidden;">
    <div id="slider" style="display: flex; transition: transform 1s ease;">
        <img style="max-width: 100%; height: 423px;" src="../public/img/bannav.jpg" alt="">
        <img style="max-width: 100%; height: 423px;" src="../public/img/bannav1.jpg" alt="">
        <img style="max-width: 100%; height: 423px;" src="../public/img/bannav2.jpg" alt="">
        <img style="max-width: 100%; height: 423px;" src="../public/img/bannav3.jpg" alt="">
        <img style="max-width: 100%; height: 423px;" src="../public/img/bannav4.jpg" alt="">
        <img style="max-width: 100%; height: 423px;" src="../public/img/bannav5.png" alt="">
        <img style="max-width: 100%; height: 423px;" src="../public/img/bannav.jpg" alt="">
    </div>
</div>

<section>  
    <div class="outer-container">
    <h2 class="featured-title">Sản phẩm nổi bật</h2>  
    <div class="products-frame">
      <div class="color-selection">
        <button class="color-option"><img src="../public/img/ss.png" alt=""></button>
        <button class="color-option"><img src="../public/img/iphone.png" alt=""></button>
        <button class="color-option"><img src="../public/img/oppo.png" alt=""></button>
        <button class="color-option"><img src="../public/img/xiaomi.png" alt=""></button>
        <button class="color-option"><img src="../public/img/vivo.png" alt=""></button>
        <button class="color-option"><img src="../public/img/realme.png" alt=""></button>
        <button class="color-option"><img src="../public/img/hornor.png" alt=""></button>
        <button class="color-option"><img src="../public/img/tcl.jpg" alt=""></button>
    </div>
    <br> <br>
      <div class="product-grid">
      <?php 
            //Kiểm tra biến $productsHot || Duyệt qua danh sách sản phẩm productsHot để xử lý hoặc hiển thị
            if(isset($productsHot)) { foreach($productsHot as $p){ ?>
                    <div class="product-card">
                        <a href="?page=detail&id=<?=$p['IDSanPham']?>">
                        <img src="../public/img/<?=$p['HinhAnh']?>" alt="" class="product-image">
                        <h3 class="product-title"><?=$p['TenSanPham']?></h3>
                    <div class="price-container">
                        <span class="current-price"><?php echo number_format($p['GiaTien'], 0, ',','.') ?>₫</span>
                    <div>
                        <span class="original-price"><?php echo number_format($p['GiamGia'], 0, ',','.') ?>₫</span>
                        <span class="discount">-10%</span>
                    </div>
                    </div>
                    <div class="stock-status">
                     <img style="width: 20px; height:22.5px" src="../public/img/flash-sale.png" alt="">
                    Còn 17/20 suất</div>
                        <a href="?page=detail&id=<?=$p['IDSanPham']?>"><button class="buy-button">Xem thêm</button></a>
                    </div></a>
                 <?php }} ?>
            </div>
            <div class="product-gallery-one-content-product"></div>
                <a href="?page=product"><button class="product-gallery-one-content-product-btn">Xem thêm sản phẩm</button></a>
            </div>
        </div>
    </div>
</section>

<section>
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
</section>
 
<section>  
    <div class="outer-container">
    <h2 class="featured-title">Gợi ý cho bạn</h2>
    <div class="products-frame">
      <!-- <button class="navigation-button prev-button">←</button>
      <button class="navigation-button next-button">→</button> -->
      <div class="product-grid">
                <?php 
                    if(isset($productsCate2)) { foreach($productsCate2 as $p){ ?>
                    <div class="product-card">
                        <a href="?page=detail&id=<?=$p['IDSanPham']?>">
                        <img src="../public/img/<?=$p['HinhAnh']?>" alt="" class="product-image">
                        <h3 class="product-title"><?=$p['TenSanPham']?></h3>
                    <div class="price-container">
                        <span class="current-price"><?php echo number_format($p['GiaTien'], 0, ',','.') ?>₫</span>
                    <div>
                        <span class="original-price"><?php echo number_format($p['GiaTien'], 0, ',','.') ?>₫</span>
                        <span class="discount">-33%</span>
                    </div>
                    </div>
                    <div class="stock-status">
                     <img style="width: 20px; height:22.5px" src="../public/img/flash-sale.png" alt="">
                    Còn 17/20 suất</div>
                        <a href="?page=detail&id=<?=$p['IDSanPham']?>"><button class="buy-button">Xem thêm</button></a>
                    </div></a>
                <?php }} ?>
            </div>
            <div class="product-gallery-one-content-product"></div>
                <a href="?page=product"><button class="product-gallery-one-content-product-btn">Xem thêm sản phẩm</button></a>
            </div>
        </div>
  </div>
</section>

<!-- <section>
    <div class="container">
        <h2 class="featured-title">Tuần lễ Thương hiệu Laptop Acer</h2>
        <br>
        <img src="../public/img/tllaptop.png" alt="" style="border-radius:8px">
    </div>
</section> -->
    <section>
        <div class="container">
            <div class="featured-container">
                <h2 class="featured-title">Gian hàng ưu đãi</h2>
                <div class="featured-grid">
                    <div class="featured-card">
                        <img src="../public/img/uudai1.png" alt="Thần tình yêu tung deal" class="featured-image">
                    </div>
                    <div class="featured-card">
                        <img src="../public/img/uudai2.png" alt="iPhone 16 Series" class="featured-image">
                    </div>
                    <div class="featured-card">
                        <img src="../public/img/uudai3.png" alt="Mã giảm giá" class="featured-image">
                    </div>
                    <div class="featured-card">
                        <img src="../public/img/uudai4.png" alt="BEFIT HUNTER 2" class="featured-image">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="container">
            <div class="news-container">
                <div class="news-header">
                    <h2 class="news-title">Bài tin</h2>
                    <div class="news-tabs">
                        <span class="tab">24h công nghệ</span>
                        <span class="tab">Hỏi đáp</span>
                    </div>
                </div>
        
                <div class="news-grid">
                    <div class="news-card" style="background-color: #fff !important;">
                        <img src="../public/img/bantin1.jpg" alt="VNeID" class="news-image">
                        <div class="news-content">
                            <div class="news-label">
                                <img src="../public/img/mini.jpg" alt="24h" class="label-icon">
                            </div>
                            <h3 class="news-headline">Hướng dẫn bạn cách tra cứu sổ hộ khẩu điện tử trên VNeID siêu nhanh chóng và đơn giản</h3>
                        </div>
                    </div>
        
                    <div class="news-card" style="background-color: #fff !important;">
                        <img src="../public/img/bantin2.jpg" alt="iPad" class="news-image">
                        <div class="news-content">
                            <div class="news-label">
                                <img src="../public/img/mini.jpg" alt="24h" class="label-icon">
                            </div>
                            <h3 class="news-headline">Điểm danh 7 lý do bạn nên mua iPad mini 7 ngay thời điểm hiện tại</h3>
                        </div>
                    </div>
        
                    <div class="news-card" style="background-color: #fff !important;">
                        <img src="../public/img/bantin3.jpg" alt="OPPO" class="news-image">
                        <div class="news-content">
                            <div class="news-label">
                                <img src="../public/img/mini.jpg" alt="24h" class="label-icon">
                            </div>
                            <h3 class="news-headline">OPPO Find X8 Ultra bị rò rỉ nhiều chi tiết thông số camera đỉnh nóc</h3>
                        </div>
                    </div>
        
                    <div class="news-card" style="background-color: #fff !important;">
                        <img src="../public/img/bantin4.jpg" alt="TECNO" class="news-image">
                        <div class="news-content">
                            <div class="news-label">
                                <img src="../public/img/mini.jpg" alt="24h" class="label-icon">
                            </div>
                            <h3 class="news-headline">Ra mắt TECNO Camon 30s tại Việt Nam: Camera AI chất lượng, màn hình cong thời thượng</h3>
                        </div>
                    </div>
                </div>
        
                <a href="#" class="view-more">Xem thêm bài tin ›</a>
            </div>
        </div>
    </section>
    <section>
        <div class="container">
            <div class="search-container">
                <h2 class="search-title">Mọi người cũng tìm kiếm</h2>
                <div class="tags-wrapper">
                    <a href="#" class="search-tag">iphone 16</a>
                    <a href="#" class="search-tag">iphone 16 pro</a>
                    <a href="#" class="search-tag">iphone 16 pro max</a>
                    <a href="#" class="search-tag">iphone 16 plus</a>
                    <a href="#" class="search-tag">iphone 16 128gb</a>
                    <a href="#" class="search-tag">iphone 15</a>
                    <a href="#" class="search-tag">iphone 15 plus</a>
                    <a href="#" class="search-tag">iphone 15 pro</a>
                    <a href="#" class="search-tag">tai nghe airpods</a>
                    <a href="#" class="search-tag">airpods 4</a>
                    <a href="#" class="search-tag">airpods 4 anc</a>
                    <a href="#" class="search-tag">apple watch series 10</a>
                    <a href="#" class="search-tag">apple watch series 9</a>
                    <a href="#" class="search-tag">apple watch ultra 2</a>
                    <a href="#" class="search-tag">asus</a>
                    <a href="#" class="search-tag">laptop gaming</a>
                    <a href="#" class="search-tag">macbook air</a>
                    <a href="#" class="search-tag">macbook pro</a>
                    <a href="#" class="search-tag">macbook air m2</a>
                    <a href="#" class="search-tag">macbook air m3</a>
                    <a href="#" class="search-tag">airtag</a>
                    <a href="#" class="search-tag">loa jbl</a>
                    <a href="#" class="search-tag">tai nghe sony</a>
                    <a href="#" class="search-tag">loa marshall</a>
                    <a href="#" class="search-tag">bàn phím gaming</a>
                    <a href="#" class="search-tag">chuột logitech</a>
                    <a href="#" class="search-tag">loa harman kardon</a>
                    <a href="#" class="search-tag">đồng hồ frederique constant</a>
                    <a href="#" class="search-tag">đồng hồ movado</a>
                    <a href="#" class="search-tag">itel</a>
                </div>
            </div>
        </div>
    </section>
    <br>
    <br>
    <br>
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
<script>
  const slideSpeed = 3000;
  const slideWidth = 100;  
  const slider = document.getElementById('slider');

  let position = 0; 
  function startSlide() {
    setInterval(function() {
      position -= slideWidth; 
      slider.style.transform = `translateX(${position}%)`;
      if (Math.abs(position) >= slideWidth * (slider.children.length - 1)) {
        position = 0; 
      }
    }, slideSpeed);
  }
  window.onload = startSlide;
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
