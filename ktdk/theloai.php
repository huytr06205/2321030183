<?php
require_once 'connect.php';

$result = $conn->query("SELECT `id`, `ten_the_loai` FROM `the_loai` ORDER BY `id` ASC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thể loại</title>
</head>
<body>
    <h1>Thể loại</h1>
    <a href="themmoitheloai.php">+ Thêm thể loại mới</a>
    <br><br>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>id</th>
            <th>Tên thể loại</th>
            <th>Chức năng</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= (int)$row['id'] ?></td>
            <td><?= htmlspecialchars($row['ten_the_loai'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <a href="theloai.php?sua=<?= (int)$row['id'] ?>">Sửa</a>
                <a href="themmoitheloai.php?xoa=<?= (int)$row['id'] ?>" onclick="return confirm('Xóa?')">Xóa</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>