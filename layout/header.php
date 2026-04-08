<?php
// Đảm bảo session đã được khởi tạo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống Thi Trắc Nghiệm - Azota Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Arial, sans-serif; }
        .navbar { background-color: #00bfa5 !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: 800; letter-spacing: 1px; }
        .nav-link { font-weight: 500; }
        .user-info { background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 50px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/vanehoai-exam/index.php">
            <i class="bi bi-lightning-charge-fill me-2"></i> AZOTA CLONE
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a href="/vanehoai-exam/admin/dashboard.php" class="btn btn-warning btn-sm fw-bold me-3 shadow-sm">
                                <i class="bi bi-shield-lock-fill"></i> QUẢN TRỊ HỆ THỐNG
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item me-3">
                        <span class="text-white user-info">
                            <i class="bi bi-person-circle me-1"></i> 
                            Xin chào, <b><?php echo $_SESSION['username']; ?></b> 
                            <small>(<?php echo ucfirst($_SESSION['role']); ?>)</small>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a href="/vanehoai-exam/logout.php" class="btn btn-danger btn-sm fw-bold px-3 shadow-sm" onclick="return confirm('Bạn muốn đăng xuất?')">
                            <i class="bi bi-box-arrow-right"></i> Thoát
                        </a>
                    </li>

                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/vanehoai-exam/login.php">Đăng nhập</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm fw-bold ms-2" href="/vanehoai-exam/register.php">Đăng ký</a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>

<div class="container">