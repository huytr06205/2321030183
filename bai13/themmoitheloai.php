<?php
require_once 'connect.php';

// Xử lý thêm thể loại
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['them'])) {
    $ten_the_loai = trim($_POST['ten_the_loai'] ?? '');
    if ($ten_the_loai !== '') {
        $stmt = $conn->prepare("INSERT INTO `the_loai` (`ten_the_loai`) VALUES (?)");
        $stmt->bind_param("s", $ten_the_loai);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: themmoitheloai.php");
    exit;
}

// Xử lý xóa trực tiếp từ bảng ở trang thêm
if (isset($_GET['xoa'])) {
    $id_xoa = (int)$_GET['xoa'];
    if ($id_xoa > 0) {
        $stmt = $conn->prepare("DELETE FROM `the_loai` WHERE `id` = ?");
        $stmt->bind_param("i", $id_xoa);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: themmoitheloai.php");
    exit;
}

$result = $conn->query("SELECT `id`, `ten_the_loai` FROM `the_loai` ORDER BY `id` ASC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm mới thể loại</title>
</head>
<body>
    <h2>Thêm thể loại</h2>
    <form method="POST" action="themmoitheloai.php">
        <input type="text" name="ten_the_loai" placeholder="Tên thể loại" required>
        <button type="submit" name="them">Thêm</button>
        <a href="theloai.php">Về trang thể loại</a>
    </form>
    <br>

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