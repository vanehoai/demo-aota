<?php 
require '../config/database.php'; 
require '../layout/header.php'; 

// Kiểm tra quyền (chỉ giáo viên mới được vào)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    die("Bạn không có quyền truy cập trang này!");
}

// Lấy exam_id từ URL
if (!isset($_GET['exam_id'])) {
    die("<div class='alert alert-danger'>Lỗi: Không tìm thấy mã đề thi!</div>");
}
$exam_id = $_GET['exam_id'];

// Kéo tên đề thi từ CSDL (Biến này sẽ sửa lỗi dòng 3 của bạn)
$exam_query = $conn->query("SELECT title FROM exams WHERE id = $exam_id");
$exam_title = $exam_query->num_rows > 0 ? $exam_query->fetch_assoc()['title'] : "Đề thi không xác định";

// Khởi tạo biến thông báo (Biến này sẽ sửa lỗi dòng 18 của bạn)
$msg = '';

// Xử lý khi bấm nút lưu câu hỏi thủ công
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question = $_POST['question'];
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];
    $d = $_POST['d'];
    $correct = strtolower($_POST['correct']);

    $stmt = $conn->prepare("INSERT INTO questions (exam_id, question, a, b, c, d, correct_answer) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $exam_id, $question, $a, $b, $c, $d, $correct);

    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>✅ Đã lưu câu hỏi! Hãy tiếp tục nhập câu tiếp theo.</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Lỗi: " . $conn->error . "</div>";
    }
}
?>

<div class="card p-4 shadow-sm mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-primary">Thêm câu hỏi cho đề: <span class="text-dark"><?php echo $exam_title; ?></span></h4>
        <a href="dashboard.php" class="btn btn-secondary btn-sm">Hoàn tất & Quay lại</a>
    </div>

    <div class="alert alert-warning text-center">
        <h5>Bạn có sẵn file đề thi (Txt)?</h5>
        <p>Không cần gõ tay từng câu, hãy tải file lên để hệ thống tự nhận diện câu hỏi và đáp án.</p>
        <a href="upload_questions.php?exam_id=<?php echo $exam_id; ?>" class="btn btn-warning fw-bold fs-5 shadow-sm">
            📥 Tải lên File Đề Thi
        </a>
    </div>

    <hr class="my-4">

    <h5 class="mb-3">Hoặc thêm thủ công từng câu:</h5>
    
    <?php echo $msg; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="fw-bold">Nội dung câu hỏi:</label>
            <textarea name="question" class="form-control" rows="3" required></textarea>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Đáp án A:</label>
                <input type="text" name="a" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Đáp án B:</label>
                <input type="text" name="b" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Đáp án C:</label>
                <input type="text" name="c" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Đáp án D:</label>
                <input type="text" name="d" class="form-control" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="fw-bold text-danger">Chọn đáp án đúng:</label>
            <select name="correct" class="form-select border-danger" required>
                <option value="a">Đáp án A</option>
                <option value="b">Đáp án B</option>
                <option value="c">Đáp án C</option>
                <option value="d">Đáp án D</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-success w-100 fs-5">Lưu câu hỏi này</button>
    </form>
</div>

<?php require '../layout/footer.php'; ?>