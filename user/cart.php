<?php
session_start();
include "../config/db.php";

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $sl = $_POST['sl'];

    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $sl;
}
?>

<h2>🛒 Giỏ hàng</h2>

<?php
$tong=0;

if(isset($_SESSION['cart'])){
foreach($_SESSION['cart'] as $id=>$sl){
    $sp=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM thuoc WHERE id=$id"));
    $tt = $sp['gia_ban']*$sl;
    $tong += $tt;

    echo $sp['ten_thuoc']." | SL: $sl | ".$tt."<br>";
}}
?>

<h3>Tổng: <?= $tong ?></h3>
<a href="checkout.php">Thanh toán</a>