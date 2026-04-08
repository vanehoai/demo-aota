<?php 
require '../config/database.php';
require '../layout/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    die("Bạn không có quyền truy cập trang này!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $time = $_POST['time_limit'];
    $teacher_id = $_SESSION['user_id'];
    
    // NÂNG CẤP: Lấy giá trị của nút bật/tắt xáo trộn
    $is_shuffled = isset($_POST['is_shuffled']) ? 1 : 0;

    // Lưu vào Database kèm cột is_shuffled
    $stmt = $conn->prepare("INSERT INTO exams (title, time_limit, teacher_id, is_shuffled) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siii", $title, $time, $teacher_id, $is_shuffled);
    $stmt->execute();
    
    $new_exam_id = $stmt->insert_id; 
    header("Location: add_question.php?exam_id=$new_exam_id");
    exit();
}
?>

<div class="card p-4 shadow-sm mt-4">
    <h4 class="text-primary mb-3">Tạo đề thi mới</h4>
    <form method="POST">
        <div class="mb-3">
            <label class="fw-bold">Tên bài kiểm tra:</label>
            <input type="text" name="title" class="form-control" placeholder="Ví dụ: Kiểm tra 15 phút môn Toán" required>
        </div>
        
        <div class="mb-3">
            <label class="fw-bold">Thời gian làm bài (Phút):</label>
            <input type="number" name="time_limit" class="form-control" value="45" min="1" required>
        </div>

        <div class="mb-4 form-check form-switch p-3 bg-light border rounded">
            <input class="form-check-input ms-1" type="checkbox" name="is_shuffled" id="shuffleCheck" value="1" checked style="transform: scale(1.5);">
            <label class="form-check-label ms-3 fw-bold text-danger" for="shuffleCheck" style="font-size: 1.1rem;">
                Xáo trộn câu hỏi và đáp án khi học sinh làm bài
            </label>
            <p class="text-muted small ms-3 mt-1 mb-0">Nếu tắt, học sinh sẽ làm bài theo đúng thứ tự câu hỏi bạn đã nhập.</p>
        </div>

        <button type="submit" class="btn btn-success fw-bold px-4 py-2 w-100">Tạo đề & Chuyển sang thêm câu hỏi</button>
    </form>
</div>

<?php require '../layout/footer.php'; ?>