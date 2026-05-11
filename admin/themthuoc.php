<?php
include "../config/db.php";

if(isset($_POST['them'])){

    $ten = $_POST['ten'];
    $donvi = $_POST['donvi'];
    $gianhap = $_POST['gianhap'];
    $giaban = $_POST['giaban'];
    $soluong = $_POST['soluong'];
    $hsd = $_POST['hsd'];

    $hinh = $_FILES['hinh']['name'];
    move_uploaded_file($_FILES['hinh']['tmp_name'], "../images/".$hinh);

    $sql = "INSERT INTO thuoc 
    (ten_thuoc, don_vi, gia_nhap, gia_ban, so_luong, han_su_dung, hinh)
    VALUES (
        '$ten',
        '$donvi',
        $gianhap,
        $giaban,
        $soluong,
        '$hsd',
        '$hinh'
    )";

    if(mysqli_query($conn, $sql)){
        echo "<script>
    alert('Thêm thuốc thành công!');
    window.location='dashboard.php?page=thuoc';
</script>";
exit;
        exit;
    } else {
        echo "Lỗi SQL: " . mysqli_error($conn);
    }
}
?>
<style>
body {
    background: #f4f6f9;
}

/* khung form */
.form-box {
    width: 400px;
    margin: 80px auto; /* căn giữa */
    padding: 25px;
    border: 2px solid #28a745;
    border-radius: 10px;
    background: white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

/* tiêu đề */
.form-box h2 {
    text-align: center;
    color: #28a745;
    margin-bottom: 20px;
}

/* input */
.form-box input {
    width: 100%;
    padding: 8px;
    margin: 8px 0;
    border-radius: 5px;
    border: 1px solid #ccc;
}

/* button */
.form-box button {
    width: 100%;
    padding: 10px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
}

.form-box button:hover {
    background: #218838;
}
</style>

<div class="form-box">
<form method="post" enctype="multipart/form-data">
    <h2>Thêm thuốc</h2>

    <input type="text" name="ten" placeholder="Tên thuốc" required><br><br>

    <input type="text" name="donvi" placeholder="Đơn vị" required><br><br>

    <input type="number" name="gianhap" placeholder="Giá nhập" required><br><br>

    <input type="number" name="giaban" placeholder="Giá bán" required><br><br>

    <input type="number" name="soluong" placeholder="Số lượng" required><br><br>

    <input type="date" name="hsd" required><br><br>

    <input type="file" name="hinh"><br><br>

    <button type="submit" name="them">➕ Thêm thuốc</button>
</form>