<?php
require '../config/database.php';
require '../layout/header.php';

// Cấu hình Gemini API
$gemini_api_key = "AIzaSyDWgq9wb7YAKk_AsDaEAs3_A0Te5XAaV3Q";

// Hàm hỗ trợ đọc file Word (.docx)
function readWordDocx($filename) {
    $zip = new ZipArchive;
    $text = '';
    if ($zip->open($filename) === true) {
        if (($index = $zip->locateName('word/document.xml')) !== false) {
            $data = $zip->getFromIndex($index);
            $zip->close();
            $text = strip_tags(str_replace(['<w:p>', '</w:p>'], ["\n", "\n"], $data));
        }
    }
    return $text;
}

$exam_id = $_GET['exam_id'] ?? 0;
$msg = "";

if (isset($_POST['upload'])) {
    $file = $_FILES['file_upload'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    
    if ($ext == 'txt' || $ext == 'docx') {
        $content = ($ext == 'docx') ? readWordDocx($file['tmp_name']) : file_get_contents($file['tmp_name']);
        
        if (trim($content) == '') {
            $msg = "<div class='alert alert-danger'>File trống hoặc không đọc được!</div>";
        } else {
            // === PHẦN GỌI AI NHẬN DẠNG ===
            // Yêu cầu AI bóc tách và trả về JSON chuẩn xác
            $prompt = "Bạn là một hệ thống tự động bóc tách đề thi. Hãy đọc văn bản sau và trích xuất tất cả câu hỏi trắc nghiệm. Trả về kết quả là một mảng JSON (không có markdown, không có text dư thừa). Cấu trúc bắt buộc của mỗi object: {\"question\": \"nội dung câu hỏi\", \"a\": \"đáp án a\", \"b\": \"đáp án b\", \"c\": \"đáp án c\", \"d\": \"đáp án d\", \"correct\": \"a hoặc b hoặc c hoặc d\"}. \n\nVăn bản cần bóc tách:\n" . $content;

            $api_url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $gemini_api_key;
            
            $data = [
                "contents" => [["parts" => [["text" => $prompt]]]],
                "generationConfig" => ["response_mime_type" => "application/json"] // Ép AI trả về JSON
            ];

            $ch = curl_init($api_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            // Tắt xác thực SSL tạm thời cho XAMPP localhost (tránh lỗi cURL 60)
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
            
            $response = curl_exec($ch);
            curl_close($ch);

            // Xử lý kết quả AI trả về
            $result_data = json_decode($response, true);
            
            if (isset($result_data['candidates'][0]['content']['parts'][0]['text'])) {
                $ai_json_text = $result_data['candidates'][0]['content']['parts'][0]['text'];
                $questions = json_decode($ai_json_text, true);

                if (is_array($questions) && count($questions) > 0) {
                    $count = 0;
                    foreach ($questions as $q) {
                        if (!empty($q['question']) && !empty($q['a'])) {
                            $stmt = $conn->prepare("INSERT INTO questions (exam_id, question, a, b, c, d, correct_answer) VALUES (?, ?, ?, ?, ?, ?, ?)");
                            $stmt->bind_param("issssss", $exam_id, $q['question'], $q['a'], $q['b'], $q['c'], $q['d'], $q['correct']);
                            if ($stmt->execute()) $count++;
                        }
                    }
                    $msg = "<div class='alert alert-success'>✅ AI đã nhận dạng và lưu thành công <b>$count</b> câu hỏi! Quá đỉnh!</div>";
                    // Thay vì chỉ in ra dòng chữ thông báo, mình gài thêm cái nút chuyển hướng:
$msg = "<div class='alert alert-success'>
            <h5 class='mb-2'>✅ AI đã nhận dạng và lưu thành công <b>$count</b> câu hỏi!</h5>
            <p>Tuyệt vời! Các câu hỏi này đã được tự động thêm vào đề thi của bạn.</p>
            <a href='dashboard.php' class='btn btn-success mt-2'>Về trang Quản lý đề thi</a>
        </div>";
                } else {
                    $msg = "<div class='alert alert-warning'>⚠️ AI không tìm thấy câu hỏi trắc nghiệm nào hợp lệ trong văn bản.</div>";
                }
            } else {
                $msg = "<div class='alert alert-danger'>❌ Lỗi kết nối AI hoặc hết phiên làm việc. Hãy thử lại.</div>";
            }
        }
    } else {
        $msg = "<div class='alert alert-danger'>❌ Chỉ hỗ trợ .docx hoặc .txt!</div>";
    }
}
?>

<div class="card p-4 shadow-sm mt-4">
    <h4 class="text-primary mb-3">Tải lên file (Nhận dạng bằng AI 🧠)</h4>
    
    <?php echo $msg; ?>

    <div class="alert alert-info">
        Hệ thống nay đã được nâng cấp! Gõ lộn xộn, thiếu dấu câu, AI vẫn sẽ cố gắng hiểu và bóc tách chính xác. Cứ up file lên để AI lo!
    </div>

    <form method="POST" enctype="multipart/form-data" class="border p-4 rounded bg-light">
        <div class="mb-3">
            <label class="form-label fw-bold">Chọn file (.docx hoặc .txt):</label>
            <input type="file" name="file_upload" class="form-control" accept=".txt,.docx" required>
        </div>
        <button type="submit" name="upload" class="btn btn-primary fw-bold w-100">
            Bắt đầu để AI đọc file
        </button>
    </form>
</div>

<?php require '../layout/footer.php'; ?>