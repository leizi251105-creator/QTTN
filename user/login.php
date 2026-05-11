<?php
session_start();
include "../config/db.php";

if(isset($_POST['login'])){
    $u = trim($_POST['username']);
    $p = trim($_POST['password']);

    // Sử dụng Prepared Statement để bảo mật hơn nếu có thể, 
    // nhưng hiện tại tôi sửa dựa trên code cũ của bạn:
    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u'");
    $row = mysqli_fetch_assoc($q);

    if($row){
        // Kiểm tra mật khẩu (Nên dùng password_verify nếu mật khẩu có mã hóa)
        if($p == $row['password']){
            // SỬA TẠI ĐÂY: Dùng 'username' để khớp với dashboard.php
            $_SESSION['username'] = $u; 
            
            // Chuyển hướng (Đảm bảo thư mục admin nằm cùng cấp với thư mục user)
            header("Location: ../admin/dashboard.php");
            exit();
        } else {
            echo "<script>alert('Sai mật khẩu!'); window.location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('Không tồn tại tài khoản!'); window.location.href='login.php';</script>";
    }
}
?>