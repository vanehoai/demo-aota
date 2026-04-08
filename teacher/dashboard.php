<?php 
require '../config/database.php';
require '../layout/header.php';

// Bảo vệ: Nếu không phải giáo viên hoặc chưa đăng nhập thì đuổi ra trang login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit();
}

// LẤY ID CỦA GIÁO VIÊN ĐANG ĐĂNG NHẬP
$my_id = $_SESSION['user_id'];

// CHỈ CHỌN các đề thi có teacher_id trùng với ID của tôi
$sql = "SELECT * FROM exams WHERE teacher_id = $my_id ORDER BY id DESC";
$exams = $conn->query($sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">Kho đề thi của tôi</h2>
        <a href="create_exam.php" class="btn btn-success">+ Tạo đề mới</a>
    </div>

    <div class="card shadow-sm border-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Tên đề thi</th>
                    <th>Thời gian</th>
                    <th>Trạng thái trộn</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($exams->num_rows > 0): ?>
                    <?php while($row = $exams->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td><b class="text-dark"><?php echo htmlspecialchars($row['title']); ?></b></td>
                        <td><?php echo $row['time_limit']; ?> phút</td>
                        <td><?php echo $row['is_shuffled'] ? 'Có trộn' : 'Không'; ?></td>
                        <td>
                            <button onclick="copyLink(<?php echo $row['id']; ?>)" class="btn btn-sm btn-outline-primary">Link</button>
                            <a href="results.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info text-white">Điểm</a>
                            <a href="delete_exam.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn chắc chắn muốn xóa đề này?')">Xóa</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center p-4 text-muted">Bạn chưa tạo đề thi nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function copyLink(id) {
    let url = window.location.origin + "/vanehoai-exam/student/join_exam.php?id=" + id;
    navigator.clipboard.writeText(url).then(() => alert("Đã copy link gửi học sinh!"));
}
</script>