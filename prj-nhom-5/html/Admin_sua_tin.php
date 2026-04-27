<?php
include '../includes/connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql_get = "SELECT * FROM news WHERE NEWS_ID = '$id'";
    $res_get = mysqli_query($conn, $sql_get);
    $news_edit = mysqli_fetch_assoc($res_get);
}

if (isset($_POST['submit'])) {
    $news_id = $_POST['news_id'];
    $news_name = $_POST['news_name'];
    $cate_id = $_POST['cate_id'];
    $noidung = $_POST['noidung'];
    $news_url = $_POST['news_url'];
    $ngaydang = $_POST['ngaydang'];

    $sql_update = "UPDATE news SET 
        NEWS_NAME = '$news_name', 
        CATE_ID = '$cate_id', 
        NOIDUNG = '$noidung', 
        NEWS_URL = '$news_url', 
        NGAYDANG = '$ngaydang' 
        WHERE NEWS_ID = '$news_id'";
    
    if (mysqli_query($conn, $sql_update)) {
        header("Location: admin.php");
        exit;
    } else {
        $error = "Lỗi: " . mysqli_error($conn);
    }
}

$sql_cate = "SELECT * FROM category";
$res_cate = mysqli_query($conn, $sql_cate);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Tin Tức - Admin</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="sidebar">
        <h2>ADMIN PANEL</h2>
        <a href="admin.php">📰 Quản lý Tin tức</a>
        <a href="#">📁 Quản lý Danh mục</a>
        <a href="#">👥 Quản lý Tài khoản</a>
        <a href="Trang_chu.php">🌐 Trở về Trang chủ</a>
    </div>
    <div class="content">
        <h2>Sửa Tin Tức</h2>
        <div class="form-container">
            <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
            <form action="admin_sua_tin.php?id=<?php echo $news_edit['NEWS_ID']; ?>" method="POST">
                <div class="form-group">
                    <label>Mã Tin (Không được sửa):</label>
                    <input type="text" name="news_id" value="<?php echo $news_edit['NEWS_ID']; ?>" readonly style="background-color: #e9ecef; cursor: not-allowed;">
                </div>
                <div class="form-group">
                    <label>Tiêu đề tin:</label>
                    <input type="text" name="news_name" required value="<?php echo $news_edit['NEWS_NAME']; ?>">
                </div>
                <div class="form-group">
                    <label>Chuyên mục:</label>
                    <select name="cate_id" required>
                        <?php while($cate = mysqli_fetch_assoc($res_cate)) { ?>
                            <option value="<?php echo $cate['CATE_ID']; ?>" <?php if($cate['CATE_ID'] == $news_edit['CATE_ID']) echo 'selected'; ?>>
                                <?php echo $cate['CATE_NAME']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nội dung:</label>
                    <textarea name="noidung" required><?php echo $news_edit['NOIDUNG']; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Đường dẫn ảnh (URL):</label>
                    <input type="text" name="news_url" required value="<?php echo $news_edit['NEWS_URL']; ?>">
                </div>
                <div class="form-group">
                    <label>Ngày đăng:</label>
                    <input type="date" name="ngaydang" required value="<?php echo date('Y-m-d', strtotime($news_edit['NGAYDANG'])); ?>">
                </div>
                <button type="submit" name="submit" class="btn-submit">Cập nhật Tin Tức</button>
            </form>
        </div>
    </div>
</body>
</html>