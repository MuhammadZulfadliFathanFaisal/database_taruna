<?php
require_once "../config/auth.php";
require_once "../config/db.php";

// Cek login
checkLogin();

// --- definisikan hak akses di sini supaya tidak Undefined variable ---
// Sesuaikan roles yang boleh mengedit: saat ini hanya 'admin'.
// Kalau ingin 'dosen' juga boleh mengedit, ubah array menjadi ['admin','dosen']
$canEditTaruna = isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin']);

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: data_taruna.php");
    exit();
}

$id = intval($_GET['id']);

// Ambil data taruna (prepared statement + pengecekan)
$sql = "SELECT * FROM taruna WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    // debug friendly message (bisa diubah/dihilangkan di production)
    die("<div class='container mt-5'><div class='alert alert-danger'>Prepare failed: " . htmlspecialchars($conn->error) . "</div></div>");
}
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$taruna = $result->fetch_assoc();

if (!$taruna) {
    include "../includes/header.php";
    echo "<div class='container mt-5'><div class='alert alert-danger'>Data tidak ditemukan!</div></div>";
    include "../includes/footer.php";
    exit();
}

include "../includes/header.php";
?>

<div class="container mt-4">
    <h3 class="mb-3"><i class="fa fa-user"></i> Detail Taruna</h3>

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <?php foreach ($taruna as $field => $value): ?>
                        <?php if ($field == 'id') continue; // skip auto_increment ?>
                        <tr>
                            <th style="width: 250px; text-transform: capitalize;">
                                <?= str_replace("_", " ", htmlspecialchars($field)) ?>
                            </th>
                            <td><?= htmlspecialchars($value) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <a href="data_taruna.php" class="btn btn-secondary mt-3">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>

            <?php if ($canEditTaruna): ?>
                <a href="edit_taruna.php?id=<?= $taruna['id'] ?>" class="btn btn-success mt-3">
                    <i class="fa fa-edit"></i> Edit
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
