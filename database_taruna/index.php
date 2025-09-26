<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "config/db.php";

// Hitung data
$total_taruna   = $conn->query("SELECT COUNT(*) AS jml FROM taruna")->fetch_assoc()['jml'];
$total_prestasi = $conn->query("SELECT COUNT(*) AS jml FROM prestasi")->fetch_assoc()['jml'];
$total_nilai    = $conn->query("SELECT COUNT(*) AS jml FROM nilai_kondite")->fetch_assoc()['jml'];

include "includes/header.php";
?>

<h3 class="mb-4">Dashboard</h3>
<div class="row g-4">
  <div class="col-md-4">
    <div class="card shadow border-0 text-center">
      <div class="card-body">
        <i class="fa fa-users fa-2x text-primary"></i>
        <h5 class="mt-3">Jumlah Taruna</h5>
        <p class="fs-4 fw-bold text-dark"><?= $total_taruna ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow border-0 text-center">
      <div class="card-body">
        <i class="fa fa-trophy fa-2x text-warning"></i>
        <h5 class="mt-3">Prestasi</h5>
        <p class="fs-4 fw-bold text-dark"><?= $total_prestasi ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow border-0 text-center">
      <div class="card-body">
        <i class="fa fa-graduation-cap fa-2x text-success"></i>
        <h5 class="mt-3">Nilai Kondite</h5>
        <p class="fs-4 fw-bold text-dark"><?= $total_nilai ?></p>
      </div>
    </div>
  </div>
</div>

<?php include "includes/footer.php"; ?>
