<?php
require '../config/database.php';
session_start();

$exam_id = $_GET['id'] ?? 0;

if ($exam_id == 0) die("Đề thi không tồn tại!");

// Nếu chưa đăng nhập, chuyển sang login và nhớ ID đề thi
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php?redirect_exam=$exam_id");
} else {
    // Nếu đã đăng nhập, đẩy thẳng vào làm bài
    header("Location: do_exam.php?id=$exam_id");
}
exit();