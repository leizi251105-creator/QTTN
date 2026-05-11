<?php
include "../config.php";
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM thuoc WHERE id=$id");
header("Location: thuoc.php");
