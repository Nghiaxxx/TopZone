<h2>Sửa sản phẩm</h2>
<form action="?page=editpro&id=<?=$product['IDSanPham']?>" method="post" enctype="multipart/form-data">
    <div>
        <label for="">Tên danh mục</label>
        <select name="IDDanhMuc" id="">
            <option value="">Chọn danh mục</option>
             <?php if (isset($categories)) {
                foreach ($categories as $c) { ?>
            <option value="<?=$c['IDDanhMuc']?>" <?=($c['IDDanhMuc'] == $product['IDDanhMuc']) ? 'selected' : ''?>>
            <?=$c['TenDanhMuc']?>
            </option>
            <?php }} ?>
    </select>
    </div>
    <div>
        <label for="">Tên sản phẩm</label>
        <input type="text" name="TenSanPham" value="<?=$product['TenSanPham']?>">
    </div>
    <div>
        <label for="">Giá tiền</label>
        <input type="text" name="GiaTien"  value="<?=$product['GiaTien']?>">
    </div>
   
    <div>
        <label for="">Hot</label>
        <input type="text" name="Hot"  value="<?=$product['Hot']?>">
    </div>
    <div>
        <label for="">Số lượng</label>
        <input type="text" name="SoLuong"  value="<?=$product['SoLuong']?>">
    </div>
    <div>
        <label for="">Mô tả</label>
        <input type="text" name="MoTa"  value="<?=$product['MoTa']?>">
    </div>
    <div>
        <label for="">Qùa tặng</label>
        <input type="text" name="QuaTang"  value="<?=$product['QuaTang']?>">
    </div>
    <div>
        <label for="">Thông số 1</label>
        <input type="text" name="ThongSo1"  value="<?=$product['ThongSo1']?>">
    </div>
    <div>
        <label for="">Thông số 2</label>
        <input type="text" name="ThongSo2"  value="<?=$product['ThongSo2']?>">
    </div>
    <div>
        <label for="">Hình ảnh</label><br>
        <img src="../public/img/<?=$product['HinhAnh']?>" width="200"><br> 
        <input type="file" name="HinhAnh">
    </div>
   
    <button type="submit">Sửa</button>
</form>