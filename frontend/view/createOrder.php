<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán</title>
    <link rel="stylesheet" href="../public/css/footerdetail.css">
    <link rel="stylesheet" href="../public/css/thanhtoan.css">
    <link rel="icon" type="img/png" href="../public/img/iconmini.png">
</head>
<body>
    <br><br>
    <h1 class="tt-h1">Thanh toán</h1>

    <form class="tt-form" action="index.php?page=createOrder" method="post">

        <h2>Sản phẩm trong giỏ hàng</h2>
        <table class="tt-table" border="1">
            <tr>
                <th>Tên sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Thành tiền</th>
            </tr>
            <?php 
                // Giả sử giỏ hàng lưu trong session
                $cart = $_SESSION['cart']; // Giỏ hàng lưu trong session
                $totalPrice = 0;
                foreach ($cart as $item): 
                    $totalPrice += $item['quantity'] * $item['GiaTien'];
            ?>
            <tr>
                <td><?= $item['TenSanPham'] ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['GiaTien'],0, ',','.') ?></td>
                <td><?= number_format($item['quantity'] * $item['GiaTien'],0, ',','.') ?></td>
            </tr>
            <?php endforeach; ?>
        </table>


        <h3 class="tt-h3">Thông tin người nhận</h3>
        <p>
            <input class="tt-input-text" type="text" name="TenKhachHang" id="TenKhachHang" placeholder="Tên người nhận" required>
        </p>
        <p>
            <label for="DiaChi"></label>
            <textarea class="tt-textarea" name="DiaChi" id="DiaChi" placeholder="Địa chỉ giao hàng" required></textarea>
        </p>
        <p>
            <input class="tt-input-text" type="text" name="SoDienThoai" id="SoDienThoai" placeholder="Số điện thoại" required>
        </p>
        <p>
            <input class="tt-input-email" type="email" name="gmail" id="gmail" placeholder="Email" required>
        </p>
        <h3 class="tt-h3">Áp mã giảm giá</h3>
        <p>
            <input class="tt-input-text" type="text" name="voucher" id="tt-voucher" placeholder="Mã voucher">
        </p>

      
        <h3 class="tt-h3">Tổng tiền: <?= number_format($totalPrice,0, ',','.') ?> VNĐ</h3>

      <br><br>
        <button class="tt-button" type="submit">Thanh Toán</button>
    </form>
    <br>
    <br>
    <br>
   
</body>
</html>