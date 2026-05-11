<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$search = $_GET['search'] ?? "";

$sql = "SELECT * FROM thuoc WHERE ten_thuoc LIKE '%$search%'";
$result = mysqli_query($conn,$sql);
?>

<link rel="stylesheet" href="style.css">

<div class="header">
    <div class="logo">💊 Quầy thuốc TN </div>

    <form method="get" class="search">
        <input name="search" placeholder="Tìm thuốc...">
        <button>Tìm</button>
    </form>

    <div>
        <?= $_SESSION['user'] ?> |
        <a href="cart.php" style="color:white">🛒</a> |
        <a href="logout.php" style="color:white">Đăng xuất</a>
    </div>
</div>

<div class="grid">

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<div class="card">
    <img src="../admin/img/thuoc.png">
    <h4><?= $row['ten_thuoc'] ?></h4>
    <p><?= number_format($row['gia_ban']) ?> đ</p>

    <form method="post" action="cart.php">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="number" name="sl" value="1" min="1">
        <button class="btn">Thêm vào giỏ</button>
    </form>
</div>
<?php } ?>

</div>