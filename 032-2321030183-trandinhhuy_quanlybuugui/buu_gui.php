<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách bưu gửi</title>
    <style>
        table{
            width: 100%;
        }
        tr,th,td{
            border: 1px solid black;
        }
        a{
            text-decoration: none;
        }
        .xoa{
            color: red;
        }
    </style>
</head>
<body>
    <a href="index.php?trang=thembuugui">Thêm mới</a>
    <h1>Danh sách bưu gửi</h1>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>id</th>
            <th>mã nhận diện</th>
            <th>tên</th>
            <th>người nhận</th>
            <th>trạng thái</th>
            <th>thời điểm tạo</th>
            <th>thao tác</th>
        </tr>

        <?php
            include_once "connect.php";
            $sql = "SELECT * FROM danh_sach_gui";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['ma_nhan_dien']; ?></td>
            <td><?php echo $row['Ten']; ?></td>
            <td><?php echo $row['nguoi_nhan']; ?></td>
            <td><?php echo $row['trang_thai']; ?></td>
            <td><?php echo $row['thoi_diem_tao']; ?></td>
            <td>
                <a href="index.php?trang=suabuugui&id=<?php echo $row['id']; ?>">Sửa</a>
                <a class="xoa" href="index.php?trang=xoabuugui&id=<?php echo $row['id']; ?>" onclick="return confirm('Xóa bưu gửi này?')">Xóa</a>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>
</body>
</html>