<?php
    include_once "connect.php";

    if(isset($_GET['id'])){
        $id = (int)$_GET['id'];
        $sql = "DELETE FROM `danh_sach_gui` WHERE `id` = $id";
        if(mysqli_query($conn, $sql)){
            header("location: index.php?trang=buu_gui");
            exit();
        } else {
            echo "Xóa không thành công: " . mysqli_error($conn);
        }
    }
?>