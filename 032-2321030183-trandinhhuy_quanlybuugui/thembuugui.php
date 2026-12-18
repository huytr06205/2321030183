<?php
    include_once "connect.php";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    var_dump($_POST);
}

    if(isset($_POST['ma_nhan_dien']) &&
        isset($_POST['Ten']) &&
        isset($_POST['nguoi_nhan']) &&
        isset($_POST['trang_thai']) &&
        isset($_POST['thoi_diem_tao'])){
            $ma_nhan_dien = mysqli_real_escape_string($conn, $_POST['ma_nhan_dien']);
            $Ten = mysqli_real_escape_string($conn, $_POST['Ten']);
            $nguoi_nhan = mysqli_real_escape_string($conn, $_POST['nguoi_nhan']);
            $trang_thai = mysqli_real_escape_string($conn, $_POST['trang_thai']);
            $thoi_diem_tao = mysqli_real_escape_string($conn, $_POST['thoi_diem_tao']);

            if($ma_nhan_dien !== '' &&
                $Ten !== '' &&
                $nguoi_nhan !== '' &&
                $trang_thai !== '' &&
                $thoi_diem_tao !== ''){
                $sql = "INSERT INTO `danh_sach_gui`(`ma_nhan_dien`, `Ten`, `nguoi_nhan`, `trang_thai`, `thoi_diem_tao`)
                        VALUES ('$ma_nhan_dien','$Ten','$nguoi_nhan','$trang_thai','$thoi_diem_tao')";
                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=buu_gui");
                    exit();
                } else {
                    echo "Thêm không thành công: " . mysqli_error($conn);
                }
            } else {
                echo "Vui lòng nhập đầy đủ thông tin!";
            }
    }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm mới bưu gửi</title>
</head>
<body>
    <h1>Thêm mới bưu kiện</h1>
    <form action="index.php?trang=thembuugui" method="POST">
        <div>
            <p>mã nhận diện</p>
            <input name="ma_nhan_dien" type="text">
        </div>
        <div>
            <p>Tên</p>
            <input name="Ten" type="text">
        </div>
        <div>
            <p>người nhận</p>
            <input name="nguoi_nhan" type="text">
        </div>
        <div>
            <p>trạng thái</p>
            <input name="trang_thai" type="text">
        </div>
        <div>
            <p>thời điểm tạo</p>
            <input name="thoi_diem_tao" type="text">
        </div>
        <div>
            <button type="submit">Thêm</button>
        </div>
    </form>
</body>
</html>