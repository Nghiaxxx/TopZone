<h2>Sửa danh mục</h2>
<form action="?page=editcate&id=<?=$category['IDDanhMuc']?>" method="post" enctype="multipart/form-data">
    <div>
        <label for="">Tên danh mục</label>
        <input type="text" name="TenDanhMuc" value="<?=$category['TenDanhMuc']?>">
    </div>
    <div>
        <label for="">Hình ảnh</label>
        <br>
        <img src="../public/img/<?=$category['HinhAnh']?>" width="200">
        <br>
        <input type="file" name="HinhAnh">  
    </div>
    <button type="submit">Sửa</button>
</form>