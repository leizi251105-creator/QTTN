<?php
session_start();
include "../config/db.php";

$user = $_SESSION['username'];

$tong=0;

foreach($_SESSION['cart'] as $id=>$sl){
    $sp=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM thuoc WHERE id=$id"));
    $tong += $sp['gia_ban']*$sl;
}

mysqli_query($conn,"INSERT INTO hoadon(username,tong_tien) VALUES('$user',$tong)");
$hd_id = mysqli_insert_id($conn);

foreach($_SESSION['cart'] as $id=>$sl){
    $sp=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM thuoc WHERE id=$id"));

    mysqli_query($conn,"INSERT INTO hoadon_chitiet 
    (hoadon_id,thuoc_id,so_luong,gia)
    VALUES ($hd_id,$id,$sl,{$sp['gia_ban']})");

    // trừ kho
    mysqli_query($conn,"UPDATE thuoc SET so_luong = so_luong - $sl WHERE id=$id");
}

unset($_SESSION['cart']);
?>

<h2>🎉 Thanh toán thành công</h2>
<a href="index.php">Mua tiếp</a>