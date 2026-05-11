<?php
require_once "../config/db.php";

$id = $_GET['id'];

$sql = "SELECT * FROM thuoc WHERE id=$id";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['sua'])){

$ten = $_POST['ten'];
$gia = $_POST['gia'];
$sl = $_POST['soluong'];

mysqli_query($conn,
"UPDATE thuoc SET
ten_thuoc='$ten',
gia_ban='$gia',
so_luong='$sl'
WHERE id=$id");

header("Location: thuoc.php");

}
?>

<form method="POST">

Tên thuốc
<input name="ten" value="<?=$row['ten_thuoc']?>">

Giá
<input name="gia" value="<?=$row['gia_ban']?>">

Số lượng
<input name="soluong" value="<?=$row['so_luong']?>">

<button name="sua">Sửa</button>

</form>