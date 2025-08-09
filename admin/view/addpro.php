<h2>Thêm sản phẩm</h2>
<form action="?page=addpro" method="post" enctype="multipart/form-data">

    <div>
        <label for="">Tên danh mục</label>
        <select name="IDDanhMuc" id="">
            <option value="">Chọn danh mục</option>
            <?php if(isset($categories)) { foreach($categories as $c){ ?>
                <option value="<?=$c['IDDanhMuc']?>">
                <?=$c['TenDanhMuc']?>
                </option>
                <?php }} ?>  
        </select>
    </div>
    <div>
        <label for="">Tên sản phẩm</label>
        <input type="text" name="TenSanPham">
    </div>
    <div>
        <label for="">Giá tiền</label>
        <input type="text" name="GiaTien">
    </div>
    <div>
        <label for="">Hot</label>
        <input type="text" name="Hot">
    </div>
    <div>
        <label for="">Số lượng</label>
        <input type="text" name="SoLuong">
    </div>
    <div>
        <label for="">Mô tả</label>
        <input type="text" name="MoTa">
    </div>
    <div>
        <label for="">Qùa tặng</label>
        <input type="text" name="QuaTang">
    </div>
    <div>
        <label for="">Thông số 1</label>
        <input type="text" name="ThongSo1">
    </div>
    <div>
        <label for="">Thông số 2</label>
        <input type="text" name="ThongSo2">
    </div>
    <div>
        <label for="">Hình ảnh</label>
        <input type="file" name="HinhAnh">
    </div>
   
    <button type="submit">Thêm</button>
</form>