<?php
    include_once "connect.php";

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if(isset($_POST['ma_nhan_dien']) &&
        isset($_POST['Ten']) &&
        isset($_POST['nguoi_nhan']) &&
        isset($_POST['trang_thai']) &&
        isset($_POST['thoi_diem_tao'])){
            $id = (int)$_POST['id'];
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
                $sql = "UPDATE `danh_sach_gui`
                        SET `ma_nhan_dien`='$ma_nhan_dien',
                            `Ten`='$Ten',
                            `nguoi_nhan`='$nguoi_nhan',
                            `trang_thai`='$trang_thai',
                            `thoi_diem_tao`='$thoi_diem_tao'
                        WHERE `id`=$id";
                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=buu_gui");
                    exit();
                } else {
                    echo "Sửa không thành công: " . mysqli_error($conn);
                }
            } else {
                echo "Vui lòng nhập đầy đủ thông tin!";
            }
    }

    $sql = "SELECT * FROM danh_sach_gui WHERE id = $id";
    $ketQua = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($ketQua);
    if(!$row){
        echo "Không tìm thấy bưu gửi!";
        exit();
    }
?>

<h1>Sửa bưu gửi</h1>
<form action="index.php?trang=suabuugui&id=<?php echo $row['id']; ?>" method="POST">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <div>
        <p>mã nhận diện</p>
        <input name="ma_nhan_dien" type="text" value="<?php echo htmlspecialchars($row['ma_nhan_dien']); ?>">
    </div>
    <div>
        <p>Tên</p>
        <input name="Ten" type="text" value="<?php echo htmlspecialchars($row['Ten']); ?>">
    </div>
    <div>
        <p>người nhận</p>
        <input name="nguoi_nhan" type="text" value="<?php echo htmlspecialchars($row['nguoi_nhan']); ?>">
    </div>
    <div>
        <p>trạng thái</p>
        <input name="trang_thai" type="text" value="<?php echo htmlspecialchars($row['trang_thai']); ?>">
    </div>
    <div>
        <p>thời điểm tạo</p>
        <input name="thoi_diem_tao" type="text" value="<?php echo htmlspecialchars($row['thoi_diem_tao']); ?>">
    </div>
    <div>
        <button type="submit">Cập nhật</button>
    </div>
</form>