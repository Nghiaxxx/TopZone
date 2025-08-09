<h2>QUẢN LÝ SẢN PHẨM</h2>
<a href="?page=showaddpro"><button class="status-button active">Thêm sản phẩm</button></a>
<table>
    <tr>
        <th>STT</th>
        <th>Tên sản phẩm</th>
        <th>Giá tiền</th>
        <th>Số lượng</th>
        <th>Hình ảnh</th>
        <th>Trạng thái</th>
        <th>Thao tác</th>
        <th>Thao tác</th>
    </tr>
    <?php foreach($products as $key=>$value) { ?>
    <tr>
        <td><?=$key+1?></td>
        <td><?=$value['TenSanPham']?></td>
        <td><?=$value['GiaTien']?></td>
        <td><?=$value['SoLuong']?></td>
        <td><img src="../public/img/<?=$value['HinhAnh']?>" width="150"></td>
        <td>
            <!-- Hiển thị trạng thái của sản phẩm -->
            <?php if($value['status'] == 1) { ?>
                <a href="?page=hien&id=<?=$value['IDSanPham']?>"><button class="status-button active">Hiện</button></a>
            <?php } else { ?>
                <a href="?page=an&id=<?=$value['IDSanPham']?>"><button class="status-button inactive">Ẩn</button></a>
            <?php } ?>
        </td>
        
        <td>
            <a href="?page=deletepro&id=<?=$value['IDSanPham']?>" onclick="return confirm('Xóa sản phẩm?')">
<button class="btn">
  <svg viewBox="0 0 15 17.5" height="17.5" width="15" xmlns="http://www.w3.org/2000/svg" class="icon">
  <path transform="translate(-2.5 -1.25)" d="M15,18.75H5A1.251,1.251,0,0,1,3.75,17.5V5H2.5V3.75h15V5H16.25V17.5A1.251,1.251,0,0,1,15,18.75ZM5,5V17.5H15V5Zm7.5,10H11.25V7.5H12.5V15ZM8.75,15H7.5V7.5H8.75V15ZM12.5,2.5h-5V1.25h5V2.5Z" id="Fill"></path>
</svg>
                </button></a>
                                  
        </td>
        <td>
            <a href="?page=showeditpro&id=<?=$value['IDSanPham']?>"><i class="fa-solid fa-pen-to-square"></i></a>    
        </td>
    </tr>
    <?php } ?>
</table>

