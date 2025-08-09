<h2>QUẢN LÝ NGƯỜI DÙNG</h2>   
<table>
    <tr>
        <th>STT</th>
        <th>Email</th>
        <th>Họ tên</th>
        <th>Địa chỉ</th>
        <th>Vai trò</th>
        <th>Trạng Thái</th>
        <th>Thao Tác</th>
    </tr>
    <?php foreach($users as $key=>$value) { ?>
    <tr>
        <td><?=$key+1?></td>
        <td><?=$value['Email']?></td>
        <td><?=$value['HoTen']?></td>
        <td><?=$value['DiaChi']?></td>
        <td><?=$value['VaiTro']?></td>
        <td><?= $value['is_blocked'] ? 'bị chặn' : 'Đang hoạt động' ?></td>
        <td>
    <?php if ($value['is_blocked']) { ?>
        <a href="index.php?page=toggleBlockUser&id=<?= $value['IDUser'] ?>&block=0"><button>Mở chặn</button></a>
    <?php } else { ?>
        <a href="index.php?page=toggleBlockUser&id=<?= $value['IDUser'] ?>&block=1"><button>chặn</button></a>
    <?php } ?>
      </td>


        
    </tr>
    <?php } ?>
</table>