<?php
session_start();
require_once "../config/db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users 
        WHERE username='$username' 
        AND password='$password'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){

    $row = mysqli_fetch_assoc($result);

    $_SESSION['username'] = $row['username'];
    $_SESSION['role'] = $row['role'];

    if($row['role'] == "admin"){
        header("Location: ../admin/dashboard.php");
        exit();
    }else{
        header("Location: ../admin/dashboard.php");
    }

}else{
    echo "Sai tài khoản hoặc mật khẩu";
}
?>