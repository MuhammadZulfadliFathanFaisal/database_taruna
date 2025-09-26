<?php
require_once "../config/db.php";
require_once "../config/auth.php";

checkLogin();
$canEdit = in_array($_SESSION['role'], ['admin','dosen']);

// mode & params
$mode          = isset($_GET['mode']) ? $_GET['mode'] : 'list';
$id            = isset($_GET['id']) ? intval($_GET['id']) : 0;
$taruna_id_url = isset($_GET['taruna_id']) ? intval($_GET['taruna_id']) : 0;

include "../includes/header.php";

// Hapus data prestasi (fix)
if ($canEdit && isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']); // ambil ID dari parameter delete
    if ($del_id > 0) {
        $stmt = $conn->prepare("DELETE FROM prestasi WHERE id=?");
        if ($stmt) {
            $stmt->bind_param("i", $del_id);
            $stmt->execute();
        } else {
            echo "<div class='alert alert-danger'>Prepare gagal: " . htmlspecialchars($conn->error) . "</div>";
        }
    }
    header("Location: prestasi.php");
    exit;
}

// Tambah / Edit
if ($canEdit && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $taruna_id      = intval($_POST['taruna_id']);
    $nama_prestasi  = trim($_POST['nama_prestasi']);
    $tahun          = trim($_POST['tahun']); // YEAR sebagai string
    $file_sertifikat = "";

    // Validasi dasar
    if (!preg_match("/^\d{4}$/", $tahun)) {
        $error = "Tahun harus format 4 digit, misal 2025.";
    }

    // Jika edit, ambil file lama
    if ($mode === 'edit' && $id > 0) {
        $stmtOld = $conn->prepare("SELECT file_sertifikat FROM prestasi WHERE id=?");
        if ($stmtOld) {
            $stmtOld->bind_param("i", $id);
            $stmtOld->execute();
            $rowOld = $stmtOld->get_result()->fetch_assoc();
            $file_sertifikat = $rowOld ? $rowOld['file_sertifikat'] : "";
        }
    }

    // Upload file baru (boleh file apa saja)
    if (!isset($error) && !empty($_FILES['file_sertifikat']['name'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        // sanitize filename
        $rawname = pathinfo($_FILES["file_sertifikat"]["name"], PATHINFO_BASENAME);
        $safe = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $rawname);
        if (move_uploaded_file($_FILES["file_sertifikat"]["tmp_name"], $target_dir . $safe)) {
            $file_sertifikat = $safe;
        } else {
            $error = "Gagal mengunggah file sertifikat.";
        }
    }

    if (!isset($error)) {
        if ($mode === 'add') {
            $stmtIns = $conn->prepare("INSERT INTO prestasi (taruna_id, nama_prestasi, tahun, file_sertifikat) VALUES (?, ?, ?, ?)");
            if (!$stmtIns) {
                $error = "Prepare gagal (INSERT): " . $conn->error;
            } else {
                $stmtIns->bind_param("isss", $taruna_id, $nama_prestasi, $tahun, $file_sertifikat);
                if ($stmtIns->execute()) {
                    header("Location: prestasi.php");
                    exit;
                } else {
                    $error = "Gagal menyimpan (INSERT): " . $stmtIns->error;
                }
            }
        } else { // edit
            $stmtUpd = $conn->prepare("UPDATE prestasi SET taruna_id=?, nama_prestasi=?, tahun=?, file_sertifikat=? WHERE id=?");
            if (!$stmtUpd) {
                $error = "Prepare gagal (UPDATE): " . $conn->error;
            } else {
                $stmtUpd->bind_param("isssi", $taruna_id, $nama_prestasi, $tahun, $file_sertifikat, $id);
                if ($stmtUpd->execute()) {
                    header("Location: prestasi.php");
                    exit;
                } else {
                    $error = "Gagal menyimpan (UPDATE): " . $stmtUpd->error;
                }
            }
        }
    }
}

// Ambil data untuk list
$search = isset($_GET['q']) ? trim($_GET['q']) : "";
$sql = "
    SELECT prestasi.*, taruna.nama_lengkap AS nama_lengkap, taruna.nit AS nit
    FROM prestasi
    JOIN taruna ON prestasi.taruna_id = taruna.id
    WHERE taruna.nama_lengkap LIKE ? OR taruna.nit LIKE ? OR prestasi.nama_prestasi LIKE ?
    ORDER BY prestasi.id DESC
";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("<div class='container mt-3'><div class='alert alert-danger'>Prepare gagal (list): " . htmlspecialchars($conn->error) . "</div></div>");
}
$like = "%" . $search . "%";
$stmt->bind_param("sss", $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();

$taruna_q = $conn->query("SELECT * FROM taruna ORDER BY nama_lengkap ASC");
if ($taruna_q === false) {
    die("<div class='container mt-3'><div class='alert alert-danger'>Query taruna gagal: " . htmlspecialchars($conn->error) . "</div></div>");
}

if ($mode === 'edit' && $id > 0) {
    $stmt2 = $conn->prepare("SELECT * FROM prestasi WHERE id=?");
    if ($stmt2) {
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
        $old = $stmt2->get_result()->fetch_assoc();
    } else {
        $old = null;
    }
}
?>

<div class="container mt-3">
    <h3><i class="fa fa-trophy"></i> Prestasi</h3>

    <?php if ($mode === 'list'): ?>
        <form class="input-group mb-3" method="get">
            <input type="text" class="form-control" placeholder="Cari nama/NIT taruna atau prestasi..." name="q" value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i></button>
        </form>

        <?php if ($canEdit): ?>
            <a href="prestasi.php?mode=add" class="btn btn-warning text-white mb-3"><i class="fa fa-plus"></i> Tambah Prestasi</a>
        <?php endif; ?>

        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>NIT</th>
                    <th>Nama</th>
                    <th>Prestasi</th>
                    <th>Tahun</th>
                    <th>Sertifikat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nit']) ?></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($row['nama_prestasi']) ?></td>
                        <td><?= htmlspecialchars($row['tahun']) ?></td>
                        <td>
                            <?php if (!empty($row['file_sertifikat'])): ?>
                                <a href="../uploads/<?= htmlspecialchars($row['file_sertifikat']) ?>" target="_blank" class="btn btn-sm btn-info text-white">Lihat</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($canEdit): ?>
                                <a href="prestasi.php?mode=edit&id=<?= $row['id'] ?>" class="btn btn-sm btn-success"><i class="fa fa-edit"></i></a>
                                <a href="prestasi.php?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus data ini?')" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    <?php else: ?>
        <h5><?= ($mode === 'add') ? 'Tambah Prestasi' : 'Edit Prestasi' ?></h5>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="card p-4 shadow-sm">
            <?php if ($taruna_id_url): ?>
                <input type="hidden" name="taruna_id" value="<?= $taruna_id_url ?>">
                <p><strong>Taruna:</strong>
                    <?php
                        $tinfo_stmt = $conn->prepare("SELECT nit, nama_lengkap FROM taruna WHERE id=?");
                        if ($tinfo_stmt) {
                            $tinfo_stmt->bind_param("i", $taruna_id_url);
                            $tinfo_stmt->execute();
                            $tinfo = $tinfo_stmt->get_result()->fetch_assoc();
                            echo htmlspecialchars($tinfo['nit']) . " - " . htmlspecialchars($tinfo['nama_lengkap']);
                        } else {
                            echo "Taruna tidak ditemukan";
                        }
                    ?>
                </p>
            <?php else: ?>
                <div class="mb-3">
                    <label>Taruna</label>
                    <select name="taruna_id" class="form-control" required>
                        <option value="">-- Pilih Taruna --</option>
                        <?php while ($t = $taruna_q->fetch_assoc()): ?>
                            <option value="<?= $t['id'] ?>" <?= ($mode === 'edit' && isset($old) && $t['id'] == $old['taruna_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['nit']) ?> - <?= htmlspecialchars($t['nama_lengkap']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="mb-3">
                <label>Nama Prestasi</label>
                <input type="text" name="nama_prestasi" class="form-control" value="<?= ($mode === 'edit' && isset($old)) ? htmlspecialchars($old['nama_prestasi']) : '' ?>" required>
            </div>

            <div class="mb-3">
                <label>Tahun</label>
                <input type="number" name="tahun" class="form-control" value="<?= ($mode === 'edit' && isset($old)) ? htmlspecialchars($old['tahun']) : '' ?>" required>
            </div>

            <div class="mb-3">
                <label>File Sertifikat</label>
                <?php if ($mode === 'edit' && isset($old) && !empty($old['file_sertifikat'])): ?>
                    <p><a href="../uploads/<?= htmlspecialchars($old['file_sertifikat']) ?>" target="_blank">Lihat Sertifikat Lama</a></p>
                <?php endif; ?>
                <input type="file" name="file_sertifikat" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="prestasi.php" class="btn btn-secondary">Kembali</a>
        </form>
    <?php endif; ?>
</div>

<?php include "../includes/footer.php"; ?>
