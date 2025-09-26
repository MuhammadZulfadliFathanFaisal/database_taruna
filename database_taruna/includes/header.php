<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
$username     = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
$role         = isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : '';

// Sesuaikan dengan nama folder project
$base_url = "/database_taruna";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Database Taruna</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand fw-bold" href="<?= $base_url ?>/index.php">
        <i class="fa-solid fa-database"></i> Database Taruna
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <!-- Dashboard -->
          <li class="nav-item">
            <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>" 
               href="<?= $base_url ?>/index.php">
              <i class="fa fa-home"></i> Dashboard
            </a>
          </li>

          <!-- Data Taruna -->
          <li class="nav-item">
            <a class="nav-link <?= in_array($current_page, ['data_taruna.php','tambah_taruna.php','edit_taruna.php','detail_taruna.php']) ? 'active' : '' ?>" 
               href="<?= $base_url ?>/pages/data_taruna.php">
              <i class="fa fa-users"></i> Data Taruna
            </a>
          </li>

          <!-- Prestasi -->
          <li class="nav-item">
            <a class="nav-link <?= ($current_page == 'prestasi.php') ? 'active' : '' ?>" 
               href="<?= $base_url ?>/pages/prestasi.php">
              <i class="fa fa-trophy"></i> Prestasi
            </a>
          </li>

          <!-- Nilai Kondite -->
          <li class="nav-item">
            <a class="nav-link <?= ($current_page == 'nilai.php') ? 'active' : '' ?>" 
               href="<?= $base_url ?>/pages/nilai.php">
              <i class="fa fa-graduation-cap"></i> Nilai Kondite
            </a>
          </li>
        </ul>

          <?php if ($_SESSION['role'] === 'admin'): ?>
          <li class="nav-item">
            <a class="nav-link <?= ($current_page == 'manage_users.php') ? 'active' : '' ?>" href="<?= $base_url ?>/pages/manage_users.php">
              <i class="fa fa-users-cog"></i> Kelola User
            </a>
           </li>
        <?php endif; ?>

        <!-- User Dropdown -->
        <ul class="navbar-nav">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
              <i class="fa fa-user-circle"></i> <?= htmlspecialchars($username) ?> (<?= htmlspecialchars($role) ?>)
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><h6 class="dropdown-header"><i class="fa fa-user"></i> <?= htmlspecialchars($username) ?></h6></li>
              <li><span class="dropdown-item-text text-muted">Role: <?= htmlspecialchars($role) ?></span></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?= $base_url ?>/logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
