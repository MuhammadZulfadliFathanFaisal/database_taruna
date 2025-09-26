<?php
require_once "../config/auth.php";
require_once "../config/db.php";

// Cek login
checkLogin();

// Pastikan ada id
if (!isset($_GET['id'])) {
    header("Location: data_taruna.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data taruna
$sql = "SELECT * FROM taruna WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$taruna = $result->fetch_assoc();

if (!$taruna) {
    include "../includes/header.php";
    echo "<div class='container mt-5'><div class='alert alert-danger'>Data taruna tidak ditemukan!</div></div>";
    include "../includes/footer.php";
    exit;
}

// Update data taruna
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ambil semua field dari $taruna (kecuali id)
    $fields = array_keys($taruna);
    $fields = array_filter($fields, function($f) { return $f !== "id"; }); // kompatibel dengan PHP < 7.4

    $set = [];
    $types = "";
    $values = [];

    foreach ($fields as $field) {
        $set[] = "$field = ?";
        // kita pakai 's' untuk semua kolom selain id, supaya aman
        $types .= "s";
        // ambil value POST, jika tidak ada set null (atau empty string)
        $values[] = isset($_POST[$field]) ? trim($_POST[$field]) : null;
    }

    // tambahkan id di akhir untuk WHERE id = ?
    $values[] = $id;
    $types .= "i";

    $sqlUpdate = "UPDATE taruna SET " . implode(", ", $set) . " WHERE id = ?";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    if (!$stmtUpdate) {
        echo "<div class='container mt-3'><div class='alert alert-danger'>Prepare gagal: " . htmlspecialchars($conn->error) . "</div></div>";
    } else {
        // bind_param membutuhkan parameter-by-reference -> siapkan array referensi
        $bind_params = [];
        $bind_params[] = $types;
        // buat referensi ke setiap elemen values
        for ($i = 0; $i < count($values); $i++) {
            // Untuk nilai null, bind_param tidak menerima null langsung pada beberapa versi;
            // kita konversi null jadi empty string agar tidak error. (Jika kamu butuh null DB, perlu mysqli_stmt::send_long_data atau query manual)
            if (is_null($values[$i])) $values[$i] = "";
            $bind_params[] = &$values[$i];
        }

        // bind dengan call_user_func_array
        call_user_func_array([$stmtUpdate, 'bind_param'], $bind_params);

        if ($stmtUpdate->execute()) {
            header("Location: detail_taruna.php?id=" . $id . "&status=updated");
            exit;
        } else {
            echo "<div class='container mt-3'><div class='alert alert-danger'>Gagal mengupdate data: " . htmlspecialchars($stmtUpdate->error) . "</div></div>";
        }
    }
}

include "../includes/header.php";
?>

<div class="container mt-4">
    <h3><i class="fa fa-edit"></i> Edit Data Taruna</h3>

    <form method="POST" class="mt-3">
        <div class="row">
            <?php foreach ($taruna as $field => $value): ?>
                <?php if ($field == "id") continue; ?>
                <div class="col-md-6 mb-3">
                    <label class="form-label"><?= ucwords(str_replace("_", " ", $field)) ?></label>

                    <?php if (strpos($field, "tanggal") !== false): ?>
                        <input type="date" name="<?= $field ?>" value="<?= htmlspecialchars($value) ?>" class="form-control">

                    <?php elseif ($field == "alamat" || $field == "alamat_ortu"): ?>
                        <textarea name="<?= $field ?>" class="form-control"><?= htmlspecialchars($value) ?></textarea>

                    <?php elseif ($field == "jenis_kelamin"): ?>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" <?= $value == "Laki-laki" ? "selected" : "" ?>>Laki-laki</option>
                            <option value="Perempuan" <?= $value == "Perempuan" ? "selected" : "" ?>>Perempuan</option>
                        </select>

                    <?php elseif ($field == "agama"): ?>
                        <select name="agama" class="form-control">
                            <?php 
                            $agamaList = ["Islam","Kristen","Katolik","Hindu","Buddha","Konghucu"];
                            foreach ($agamaList as $a) {
                                $sel = ($value == $a) ? "selected" : "";
                                echo "<option value='".htmlspecialchars($a)."' $sel>".htmlspecialchars($a)."</option>";
                            }
                            ?>
                        </select>

                    <?php elseif ($field == "status"): ?>
                        <select name="status" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="Aktif" <?= $value == "Aktif" ? "selected" : "" ?>>Aktif</option>
                            <option value="Nonaktif" <?= $value == "Nonaktif" ? "selected" : "" ?>>Nonaktif</option>
                            <option value="Lulus" <?= $value == "Lulus" ? "selected" : "" ?>>Lulus</option>
                        </select>

                    <?php elseif (in_array($field, ["angkatan","tahun_masuk","tahun_lulus_smu","tahun_lulus","reg"])): ?>
                        <input type="number" name="<?= $field ?>" value="<?= htmlspecialchars($value) ?>" class="form-control">

                    <?php else: ?>
                        <input type="text" name="<?= $field ?>" value="<?= htmlspecialchars($value) ?>" class="form-control">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="fa fa-save"></i> Simpan Perubahan
        </button>
        <a href="data_taruna.php" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </form>
</div>

<?php include "../includes/footer.php"; ?>
