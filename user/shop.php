<?php
session_start();
include "../config/db.php";

$keyword = "";
if(isset($_GET['search'])){
    $keyword = $_GET['search'];
    $sql = "SELECT * FROM thuoc WHERE ten_thuoc LIKE '%$keyword%'";
}else{
    $sql = "SELECT * FROM thuoc";
}

$result = mysqli_query($conn, $sql);
?>

<style>
body { font-family: Arial; }
.container { width: 90%; margin: auto; }
.product {
    width: 200px;
    border: 1px solid #ddd;
    padding: 10px;
    margin: 10px;
    float: left;
    text-align: center;
    border-radius: 10px;
}
.product img { width: 100%; height: 150px; object-fit: cover; }
.price { color: red; font-weight: bold; }
</style>

<div class="container">

<h2>QUẦY THUỐC TN </h2>

<form method="get">
    <input type="text" name="search" placeholder="Tìm thuốc..." value="<?= $keyword ?>">
    <button>Tìm</button>
</form>

<br>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<div class="product">
    <img src="../images/<?= $row['hinh'] ?>">
    <h4><?= $row['ten_thuoc'] ?></h4>
    <p class="price"><?= $row['gia_ban'] ?> đ</p>
    <p>Còn: <?= $row['so_luong'] ?></p>

    <form method="post" action="cart.php">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="number" name="soluong" value="1" min="1">
        <button name="add">🛒 Thêm</button>
    </form>
</div>
<?php } ?>

<div style="clear:both;"></div>


<a href="cart.php"> Xem giỏ hàng</a>

</div>