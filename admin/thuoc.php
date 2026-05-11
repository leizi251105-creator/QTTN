<?php
include "../config/db.php";
$result = mysqli_query($conn, "SELECT * FROM thuoc ORDER BY id DESC");
?>

<body>
    <h2>📋 Danh sách thuốc</h2>

<a href="themthuoc.php">➕ Thêm thuốc</a>
<?php include "menu.php"; ?>

<div style="margin-left:240px; padding:20px;">

<?php if(isset($_GET['msg'])){ ?>
    <div style="color:green;font-weight:bold;">
        ✔ Thêm thuốc thành công!
    </div>
<?php } ?>



<table border="1" width="100%" style="margin-top:10px;">
<tr>
    <th>ID</th>
    <th>Tên</th>
    <th>Đơn vị</th>
    <th>Giá nhập</th>
    <th>Giá bán</th>
    <th>Số lượng</th>
    <th>HSD</th>
    <th>Hình</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['ten_thuoc'] ?></td>
    <td><?= $row['don_vi'] ?></td>
    <td><?= number_format($row['gia_nhap']) ?></td>
    <td><?= number_format($row['gia_ban']) ?></td>
    <td><?= $row['so_luong'] ?></td>
    <td><?= $row['han_su_dung'] ?></td>
    <td><img src="../images/<?= $row['hinh'] ?>" width="60"></td>
</tr>
<?php } ?>

</table>

</div>
</body>