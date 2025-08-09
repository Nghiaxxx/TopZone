<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <link rel="stylesheet" href="../public/css/detaill.css">
    <link rel="stylesheet" href="../public/css/related.css">
    <link rel="stylesheet" href="../public/css/comment.css">
    <link rel="stylesheet" href="../public/css/footerdetail.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
    <link rel="icon" type="img/png" href="../public/img/iconmini.png">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/owl.carousel/dist/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/owl.carousel/dist/assets/owl.theme.default.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/owl.carousel/dist/owl.carousel.min.js"></script>
    <style>
        .product-title {
            font: 17px Arial, Helvetica, sans-serif;
            color: #1d2939;
            height: 80px;
            overflow: hidden;
            line-height: 1.4;
            padding: 10px;
            margin-right: 10px;
        }

        .products-frame {
            background-color: #ffffff; 
            border-radius: 12px;
            padding: 10px;
            padding-bottom: 10px;
            padding-top: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            position: relative;
        }

        .current-price {
            color: #dd2f2c;
            font: 18px Arial, Helvetica, sans-serif;
            font-weight: bold;
            margin-top: -10px;
        }

        .outer-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
            height: 425px;
        }

        .owl-carousel .item {
            text-align: center;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #ffffff;
        }

        .owl-carousel {
            display: flex;
            gap: 15px;
        }

        .owl-item {
            width: 18%;
        }

        .owl-carousel img {
            max-width: 100%;
            height: auto;
            margin-top: 35px;
        }
        .owl-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
        }

        .owl-nav button {
            background-color: #ffffff; /* Màu nền của nút */
            color: #fff; /* Màu chữ */
            border: none;
            padding: 10px; /* Tăng kích thước nút để dễ bấm */
            font-size: 40px; /* Tăng kích thước ký tự */
            border-radius: 50%; /* Đảm bảo nút tròn */
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3); /* Bóng đổ để làm nổi bật nút */
            width: 40px; /* Đặt chiều rộng của nút */
            height: 40px; /* Đặt chiều cao của nút */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* CSS cho nút vô hiệu hóa */
        .owl-nav button:disabled {
            background-color: #ddd; /* Màu nền xám khi vô hiệu hóa */
            cursor: not-allowed;
            box-shadow: none; /* Không có bóng đổ khi vô hiệu hóa */
        }

        /* Hiệu ứng hover khi di chuột vào nút */
        .owl-nav button:hover:not(:disabled) {
            background-color: #ffffff; /* Màu nền khi hover */
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3); /* Bóng đổ mạnh khi hover */
            transform: translateY(-4px); /* Nâng nút lên khi hover */
        }

        .owl-prev {
            left: -30px; 
        }

        .owl-next {
            right: -30px; 
        }

        .featured-titles {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }

    </style>
</head>
<body>
    <br><br><br><br><br><br><br><br>
<div class="product-page">
    <div class="product-image-gallery">
        <div class="main-image">
            <img src="../public/img/<?=$product['HinhAnh']?>" alt="Hình ảnh sản phẩm chính">
        </div>
    <div class="thumbnail-gallery">
        <img src="../public/img/a1.jpg" alt="Hình ảnh 1" onclick="showImg(this.src)">
        <img src="../public/img/a2.jpg" alt="Hình ảnh 2" onclick="showImg(this.src)">
        <img src="../public/img/a3.jpg" alt="Hình ảnh 3" onclick="showImg(this.src)">
        <img src="../public/img/a4.jpg" alt="Hình ảnh 4" onclick="showImg(this.src)">
        <img src="../public/img/a5.jpg" alt="Hình ảnh 5" onclick="showImg(this.src)">
        <img src="../public/img/a6.jpg" alt="Hình ảnh 6" onclick="showImg(this.src)">
        <img src="../public/img/a7.jpg" alt="Hình ảnh 7" onclick="showImg(this.src)">
    </div>
</div>
  <form action="?page=addcart" method="post">
  <div class="product-info">
    <h1 class="product-name"><?=$product['TenSanPham']?></h1>
    <input name="id" value="<?=$product['IDSanPham']?>" type="hidden">
    <div class="color-selection">
        <button class="color-option active">Titan Sa Mạc</button>
        <button class="color-option">Titan Đen</button>
        <button class="color-option">Titan Tự Nhiên</button>
        <button class="color-option">Titan Trắng</button>
    </div>
    <div class="product-price">
        <span class="location">Giá tại Hồ Chí Minh</span>
        <h2><?php echo number_format($product['GiaTien'], 0, ',','.') ?>₫ <sup><span class="installment">Trả góp 0%</span></sup> </h2>
    </div>
    <div class="promotion">
        <h3>Khuyến mãi</h3>
        <ul>
            <li>Thu cũ Đổi mới: Giảm thêm đến 2.000.000₫ (Không kèm ưu đãi thanh toán qua cổng, mua kèm) <a href="#">Xem chi tiết</a></li>
            <li>Nhập mã VNPAYTGDD5 giảm từ 50.000₫ đến 200.000₫ khi thanh toán qua VNPAY-QR <a href="#">Xem chi tiết tại đây</a></li>
        </ul>
    </div>
    <div class="online-payment">
        <h3>Ưu đãi thanh toán Online (Click chọn để áp dụng)</h3>
        <label>
            <input type="radio" name="payment" checked>
            <span>Giảm 500.000₫ (OCB, sản phẩm từ 10 triệu)</span>
        </label>
    </div>
    <div class="purchase-buttons">
        <input style="display:none" name="quantity" value="1" type="number" min="1">
        <button type="submit" class="btn add-to-cart">Thêm vào giỏ</button>
        <button type="submit" class="btn buy-now">Mua ngay</button>
        </form>
        <div class="cart-notification">
    <div class="cart-notification-content">
        <p>Đã thêm vào giỏ hàng!</p>
        <div class="notification-buttons">
            <button id="viewCartBtn">Xem giỏ hàng</button>
            <button id="closeNotificationBtn">Đóng</button>
        </div>
    </div>
</div>
    </div>
    <div class="installment-options">
        <button class="btn installment-card">Trả góp 0% qua thẻ (Visa, Mastercard, JCB, Amex)</button>
    </div>
    <div class="reward-points">
        <span>+28.990 điểm tích lũy Quà Tặng VIP</span>
        </div>
    </div>
</div>

        <!-- <section>  
            <div class="outer-container-d">
            <h2 class="featured-title">SẢN PHẨM TƯƠNG TỰ</h2>
            <div class="products-frame-d">
            <button class="navigation-button prev-button">←</button>
            <button class="navigation-button next-button">→</button>
            <div class="product-grid-d">
            <?php foreach($relateProduct as $p){ ?>
                            <div class="product-card-d">
                                <img src="../public/img/<?=$p['HinhAnh']?>" alt="" class="product-image-d">
                                <h3 class="product-title-d"><?=$p['TenSanPham']?></h3>
                            <div class="price-container-d">
                                <span class="current-price-d"><?=$p['GiaTien']?>₫</span>
                            <div>
                                <span class="original-price-d"><?=$p['GiaTien']?>₫</span>
                                <span class="discount-d">-33%</span>
                            </div>
                            </div>
                            <div class="stock-status-d">
                            <img style="width: 20px; height:22.5px" src="../public/img/flash-sale.png" alt="">
                            Còn 17/20 suất</div>
                                <a href="?page=detail&id=<?=$p['IDSanPham']?>"><button class="buy-button-d">Mua ngay</button></a>
                            </div></a>
                            <?php } ?> 
                            <div id="cartNotification" style="display: none;" class="cart-notification">      
                        </div>
                    </div>
                <div class="product-gallery-one-content-product"></div>
            <button class="product-gallery-one-content-product-btn">Xem thêm sản phẩm</button>
        </div>
            </div>
        </div>
        </section> -->
<section>
    <div class="outer-container">
       
        <div class="products-frame">
        <h2 class="featured-titles">SẢN PHẨM TƯƠNG TỰ</h2>
            <div class="owl-carousel">  
            <?php foreach($relateProduct as $p){ ?>
                <div class="item">
                    <img src="../public/img/<?=$p['HinhAnh']?>" alt="Sản phẩm 1" class="product-image-d">
                    <h3 class="product-title"><?=$p['TenSanPham']?></h3>
                    <div class="price-container-d">
                    <span class="current-price"><?php echo number_format($p['GiaTien'], 0, ',','.') ?>₫</span>
                    </div>
                    <a href="?page=detail&id=<?=$p['IDSanPham']?>"><button>Xem chi tiết</button></a>
                </div>
            <?php } ?> 
            </div>
        </div>
    </div>
</section>       


        <section>
<div class="review-container">
        <h2><?=$product['TenSanPham']?></h2>
        <div class="reviews">
            <?php foreach ($comments as $comment): ?>
            <div class="review">
                <h3><?=$comment['name']?></h3>
                <!-- <p class="purchased">Đã mua tại TGDĐ</p> -->
                <p><?=$comment['comment']?></p>
                <span class="customer-support">Chăm sóc khách hàng đã liên hệ hỗ trợ ngày 20/11/2024</span>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="write-review">
            <h3>Viết bình luận của bạn</h3>
            <form action="?page=detail&id=<?=$product['IDSanPham']?>" method="POST">
                <label for="name">Họ và tên:</label>
                <input type="text" name="name" placeholder="Nhập họ và tên" required>
                <label for="comment">Bình luận:</label>
                <textarea name="comment" rows="10" cols="30" placeholder="Viết bình luận của bạn..." required></textarea>
                <input type="hidden" name="post_id" value="<?=$product['IDSanPham']?>">
                <button type="submit" value="Gửi bình luận">Gửi bình luận</button>
            </form>
        </div>
</div>
</section>
    </div>
</body>
</html>
<script>
        $(document).ready(function(){
            var owl = $(".owl-carousel");

            owl.owlCarousel({
                items: 5, 
                loop: false, 
                margin: 10,
                nav: true, 
                dots: false,
                navText: ['<i class="fa-solid fa-chevron-left"></i>', '<i class="fa-solid fa-chevron-right"></i>'],
                autoplay: false, 
                onInitialized: updateNav,
                onChanged: updateNav,
            });

            function updateNav() {
                var totalItems = owl.find('.owl-item').length;
                var currentItem = owl.find('.active');
                var currentIndex = currentItem.index();

                // Nếu đang ở item đầu tiên, vô hiệu hóa nút "quay lại"
                if (currentIndex === 0) {
                    $(".owl-prev").prop("disabled", true);  
                } else {
                    $(".owl-prev").prop("disabled", false); 
                }

                // Nếu đang ở item cuối cùng (item thứ 10), vô hiệu hóa nút "tiến tới"
                if (currentIndex === totalItems - 5) { 
                    $(".owl-next").prop("disabled", true); 
                } else {
                    $(".owl-next").prop("disabled", false); 
                }
            }
        });
</script>
