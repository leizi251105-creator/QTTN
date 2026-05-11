<?php
include "../config/db.php";

if(isset($_POST['dk'])){
    $u = $_POST['username'];
    $p = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,"INSERT INTO users(username,password) VALUES('$u','$p')");
    header("Location: login.php");
}
?>

<form method="post">
<h2>Đăng ký</h2>
<input name="username" placeholder="Username"><br>
<input type="password" name="password"><br>
<button name="dk">Đăng ký</button>
</form>