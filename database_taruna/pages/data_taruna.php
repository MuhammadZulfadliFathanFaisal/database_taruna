<?php
require_once "../config/auth.php";
require_once "../config/db.php";

// Cek login
checkLogin();

// Hak akses berdasarkan role
$canAddTaruna    = ($_SESSION['role'] === 'admin');
$canEditTaruna   = ($_SESSION['role'] === 'admin');
$canDeleteTaruna = ($_SESSION['role'] === 'admin');

// Hapus data (hanya admin)
if ($canDeleteTaruna && isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM taruna WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header("Location: data_taruna.php");
    exit();
}

// Pencarian
$search = isset($_GET['q']) ? trim($_GET['q']) : "";

if ($search !== "") {
    $sql = "SELECT * FROM taruna 
            WHERE nit LIKE ? 
               OR nama_lengkap LIKE ? 
               OR program_studi LIKE ? 
               OR CAST(angkatan AS CHAR) LIKE ? 
               OR rayon LIKE ?
            ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Query error: " . $conn->error); // debug error
    }
    $like = "%$search%";
    $stmt->bind_param("sssss", $like, $like, $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM taruna ORDER BY id DESC";
    $result = $conn->query($sql);
}

include "../includes/header.php";
?>

<div class="container mt-4">
    <h3 class="mb-3"><i class="fa fa-users"></i> Data Taruna</h3>

    <!-- Search -->
    <form class="input-group mb-3" method="get">
        <input type="text" class="form-control" 
               placeholder="Cari NIT, Nama, Program Studi, Angkatan, atau Rayon..." 
               name="q" value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">
            <i class="fa fa-search"></i>
        </button>
    </form>

    <?php if ($canAddTaruna): ?>
        <a href="tambah_taruna.php" class="btn btn-primary mb-3">
            <i class="fa fa-plus"></i> Tambah Taruna
        </a>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <?php
                        // Ambil nama kolom dari result
                        if ($result && $result->num_rows > 0) {
                            $fields = $result->fetch_fields();
                            foreach ($fields as $field) {
                                if ($field->name == "id") continue; // skip id
                                echo "<th>" . ucwords(str_replace("_", " ", $field->name)) . "</th>";
                            }
                        }
                        ?>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if ($result && $result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <?php foreach ($row as $field => $value): ?>
                                <?php if ($field == 'id') continue; ?>
                                <td><?= htmlspecialchars($value) ?></td>
                            <?php endforeach; ?>
                            <td>
                                <!-- Semua role bisa lihat detail -->
                                <a href="detail_taruna.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-info btn-sm text-white">
                                    <i class="fa fa-eye"></i> Detail
                                </a>

                                <?php if ($canEditTaruna): ?>
                                    <a href="edit_taruna.php?id=<?= $row['id'] ?>" 
                                       class="btn btn-success btn-sm">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>
                                <?php endif; ?>

                                <?php if ($canDeleteTaruna): ?>
                                    <a href="data_taruna.php?delete=<?= $row['id'] ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="fa fa-trash"></i> Hapus
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php 
                        endwhile;
                    else: 
                    ?>
                        <tr>
                            <td colspan="100%" class="text-center">Tidak ada data ditemukan</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
