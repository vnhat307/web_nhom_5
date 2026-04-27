<?php
session_start();
include '../includes/connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Author') {
    header("Location: login.php");
    exit;
}

$acc_id = $_SESSION['acc_id'];
$query_author = mysqli_query($conn, "SELECT AUTHOR_ID FROM author WHERE ACC_ID = '$acc_id'");
$author_data = mysqli_fetch_assoc($query_author);
$author_id = $author_data['AUTHOR_ID'] ?? '';

if (isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM news WHERE NEWS_ID = '$id' AND AUTHOR_ID = '$author_id'");
    header("Location: author_news.php");
    exit;
}

$sql = "SELECT * FROM news WHERE AUTHOR_ID = '$author_id' ORDER BY NEWS_ID DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài viết của tôi</title>
    <link rel="stylesheet" href="../css/Admin.css">
</head>
<body>
    <div class="sidebar">
        <h2>TÁC GIẢ</h2>
        <a href="author_news.php" class="active">Bài viết của tôi</a>
        <a href="logout.php">Đăng xuất</a>
    </div>
    
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="margin: 0;">Quản lý bài viết</h2>
            <a href="news_add_edit.php" class="btn btn-add" style="margin-bottom: 0;">Viết bài mới</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Mã Tin</th>
                    <th>Tên tin (NEWS_NAME)</th>
                    <th>Ngày đăng</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><strong><?php echo $row['NEWS_ID']; ?></strong></td>
                    <td><?php echo $row['NEWS_NAME']; ?></td>
                    <td><?php echo $row['NGAYDANG']; ?></td>
                    <td>
                        <?php if($row['TRANGTHAI']): ?>
                            <span style="color: #27ae60; font-weight: bold;">Hiện</span>
                        <?php else: ?>
                            <span style="color: #e74c3c; font-weight: bold;">Ẩn</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="news_add_edit.php?id=<?php echo $row['NEWS_ID']; ?>" class="btn btn-edit">Sửa</a>
                        <a href="author_news.php?delete_id=<?php echo $row['NEWS_ID']; ?>" class="btn btn-delete" onclick="return confirm('Xác nhận xóa bài viết này?')">Xóa</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>