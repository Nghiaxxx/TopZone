<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/cart.css">
    <link rel="stylesheet" href="../public/css/footercart.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
    <link rel="icon" type="img/png" href="./public/img/iconmini.png">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <title>Giỏ Hàng</title>
</head>
<body>
   
<div class="back">
    <div class="cart-container">
        <div class="header">
            <div class="cart-in">
            <br>
            <p class="note">Xin lưu ý rằng chúng tôi không chấp nhận đổi trả đối với các đơn hàng trực tuyến.</p><br>
            <h1 class="c-total">Tổng giá trị giỏ hàng của bạn là <?php 
                                                                $total=0;
                                                                    foreach($_SESSION['cart'] as $p){
                                                                $total+=$p['quantity']*$p['GiaTien'];
                                                                }
                                                                echo number_format($total, 0, ',','.');
                                                                ?>₫</h1>
            <p class="shipping-info">Vận chuyển miễn phí đối với mọi đơn hàng.</p>
            <a href="index.php?page=createOrder"><button class="order-button"><p class="cart-order-detail"> Đặt hàng</p></button></a>
            </div>
        </div>
        <hr>
        <div class="cart-content">
        <?php if(isset($_SESSION['cart'])) {
                foreach($_SESSION['cart'] as $p) { ?>
                <div class="cart-item">
                    <img src="../public/img/<?=$p['HinhAnh']?>" alt="" class="item-image">
                    <div class="item-details">
                        <div class="cart-old">
                        <div class="item-name"><?=$p['TenSanPham']?></div>
                            <div class="item-price"><?php echo number_format($p['GiaTien'], 0, ',','.') ?>đ</div>     
                        </div>
                        <a href="index.php?page=cart&action=remove&id=<?= $p['IDSanPham'] ?>"><span class="delete-btn">Xóa</span></a>
                            <br>
                                <div class="item-color">Màu: Xám</div>
                                    <div class="promotion-tag">
                                        <span>6 Khuyến mãi ›</span>
                                    </div>
                                    <div class="item-controls">
                                    <div class="quantity-controls">
                                        <a href="?page=decrease&id=<?=$p['IDSanPham']?>"><button class="decrease-btn" style="width:20px; border: none;">-</button></a>
                                        <span class="quantity-value"><?=$p['quantity']?></span>
                                        <a href="?page=increase&id=<?=$p['IDSanPham']?>"><button class="increase-btn" style="width:20px; border: none;">+</button></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php }} else { ?>
                        <?php } ?>
                        <hr>
                        <div class="item-details">
                            <div class="cart-end">
                                <p>Tổng phụ</p> 
                                <div class="item-prices"><?php 
                                $total=0;
                                    foreach($_SESSION['cart'] as $p){
                                $total+=$p['quantity']*$p['GiaTien'];
                                    }
                                    echo number_format($total, 0, ',','.');
                                ?>đ</div>
                            </div>
                            <div class="cart-ends">
                                <p>Vận chuyển</p>
                                <p class="cart-freeship">MIỄN PHÍ</p>     
                            </div>
                        </div>
                     
                    <div class="total-section">
                        <div class="total-amount">
                            <span><p class="carttotal-end">Tổng Số Tiền Bạn Cần Thanh Toán</p></span>
                            <span><p class="end-totals">
                                <?php 
                                $total=0;
                                    foreach($_SESSION['cart'] as $p){
                                $total+=$p['quantity']*$p['GiaTien'];
                                    }
                                    echo number_format($total, 0, ',','.');
                                ?>đ</p></span>
                              
                                </div>
                                <a href="index.php?page=createOrder"><button class="order-buttons"><p class="cart-order-details"> Đặt hàng</p></button></a>
                            </div>   
                           

                            
                        </div>
                    </div>
                </div>
<section>
            <br>
        <br>
    <br>
<br>
<br>
    <br>
        <br>
            <br>
            <br>
        <br>
    <br>
<br>
<br>
    <br>
        <br>
            <br>
            <br>
        <br>
    <br>
<br>
<br>
    <br>
        <br>
            <br>
            <br>
        <br>
    <br>
<br>
</section>
</div>
</body>
</html>