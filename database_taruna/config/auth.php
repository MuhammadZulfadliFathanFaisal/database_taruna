<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek login
function checkLogin() {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['username']) || !isset($_SESSION['role'])) {
        header("Location: ../login.php"); // redirect ke login
        exit();
    }
}

// Cek role tertentu
function checkRole($roles = []) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $roles)) {
        echo "<div class='container mt-5'>
                <div class='alert alert-danger'>
                    <i class='fa fa-ban'></i> Anda tidak memiliki akses ke halaman ini!
                </div>
              </div>";
        include "../includes/footer.php";
        exit();
    }
}
