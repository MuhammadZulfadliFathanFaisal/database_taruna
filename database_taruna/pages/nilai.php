<?php
include "../config/db.php";
include "../config/auth.php";

checkLogin();
$canEdit = in_array($_SESSION['role'], ['admin','dosen']);

include "../includes/header.php";

// Mode halaman
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'list';
$id   = isset($_GET['id']) ? intval($_GET['id']) : 0;
$taruna_id = isset($_GET['taruna_id']) ? intval($_GET['taruna_id']) : 0;

// Hapus data (fix)
if ($canEdit && isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    if ($del_id > 0) {
        $stmtDel = $conn->prepare("DELETE FROM nilai_kondite WHERE id=?");
        $stmtDel->bind_param("i", $del_id);
        $stmtDel->execute();
    }
    header("Location: nilai.php");
    exit();
}

// Ambil data lama untuk edit
$old = [];
if ($mode == 'edit' && $id > 0) {
    $stmtOld = $conn->prepare("SELECT * FROM nilai_kondite WHERE id=?");
    $stmtOld->bind_param("i", $id);
    $stmtOld->execute();
    $old = $stmtOld->get_result()->fetch_assoc();
}

// Tambah / Edit data
if ($canEdit && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $taruna_id = intval($_POST['taruna_id']);
    $semester  = trim($_POST['semester']);
    $nilai     = floatval($_POST['nilai']);
    $catatan   = trim($_POST['catatan']);

    if ($mode == 'add') {
        $stmt = $conn->prepare("INSERT INTO nilai_kondite (taruna_id, semester, nilai, catatan) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isds", $taruna_id, $semester, $nilai, $catatan);
    } else {
        $stmt = $conn->prepare("UPDATE nilai_kondite SET taruna_id=?, semester=?, nilai=?, catatan=? WHERE id=?");
        $stmt->bind_param("isdsi", $taruna_id, $semester, $nilai, $catatan, $id);
    }

    if ($stmt->execute()) {
        if ($taruna_id) {
            header("Location: detail_taruna.php?id=" . $taruna_id);
        } else {
            header("Location: nilai.php");
        }
        exit();
    } else {
        $error = "Gagal menyimpan data! " . $stmt->error;
    }
}

// Pencarian (prepared)
$search = isset($_GET['q']) ? trim($_GET['q']) : "";
$stmtSearch = $conn->prepare("
    SELECT n.*, t.nama_lengkap, t.nit 
    FROM nilai_kondite n
    JOIN taruna t ON n.taruna_id = t.id
    WHERE t.nama_lengkap LIKE ? OR t.nit LIKE ? OR n.semester LIKE ?
    ORDER BY n.id DESC
");
$like = "%$search%";
$stmtSearch->bind_param("sss", $like, $like, $like);
$stmtSearch->execute();
$result = $stmtSearch->get_result();

// Ambil data taruna untuk dropdown
$taruna = $conn->query("SELECT * FROM taruna ORDER BY nama_lengkap ASC");
?>

<h3><i class="fa fa-graduation-cap"></i> Nilai Kondite</h3>

<?php if ($mode == 'list'): ?>
  <form class="input-group mb-3" method="get">
    <input type="text" class="form-control" placeholder="Cari NIT/Nama taruna atau semester..." name="q" value="<?= htmlspecialchars($search) ?>">
    <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i></button>
  </form>

  <?php if ($canEdit): ?>
    <a href="nilai.php?mode=add" class="btn btn-warning text-white mb-3"><i class="fa fa-plus"></i> Tambah Nilai</a>
  <?php endif; ?>

  <table class="table table-bordered table-striped">
    <thead class="table-primary">
      <tr>
        <th>NIT</th>
        <th>Nama Lengkap</th>
        <th>Semester</th>
        <th>Nilai</th>
        <th>Catatan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['nit']) ?></td>
        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
        <td><?= htmlspecialchars($row['semester']) ?></td>
        <td><?= htmlspecialchars($row['nilai']) ?></td>
        <td><?= htmlspecialchars($row['catatan']) ?></td>
        <td>
          <?php if ($canEdit): ?>
            <a href="nilai.php?mode=edit&id=<?= $row['id'] ?>" class="btn btn-sm btn-success"><i class="fa fa-edit"></i></a>
            <a href="nilai.php?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus data ini?')" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

<?php else: ?>
  <h5><?= ($mode=='add') ? 'Tambah Nilai' : 'Edit Nilai' ?></h5>
  <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

  <form method="post" class="card p-4 shadow-sm">
    <?php if ($taruna_id): ?>
      <input type="hidden" name="taruna_id" value="<?= $taruna_id ?>">
    <?php else: ?>
      <div class="mb-3">
        <label>Taruna</label>
        <select name="taruna_id" class="form-control" required>
          <option value="">-- Pilih Taruna --</option>
          <?php while ($t = $taruna->fetch_assoc()): ?>
            <option value="<?= $t['id'] ?>" <?= ($mode=='edit' && $t['id']==$old['taruna_id'])?'selected':'' ?>>
              <?= htmlspecialchars($t['nit']) ?> - <?= htmlspecialchars($t['nama_lengkap']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
    <?php endif; ?>

    <div class="mb-3">
      <label>Semester</label>
      <input type="text" name="semester" class="form-control" value="<?= ($mode=='edit') ? htmlspecialchars($old['semester']) : '' ?>" required>
    </div>
    <div class="mb-3">
      <label>Nilai</label>
      <input type="number" step="0.01" name="nilai" class="form-control" value="<?= ($mode=='edit') ? htmlspecialchars($old['nilai']) : '' ?>" required>
    </div>
    <div class="mb-3">
      <label>Catatan</label>
      <textarea name="catatan" class="form-control"><?= ($mode=='edit') ? htmlspecialchars($old['catatan']) : '' ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?= $taruna_id ? 'detail_taruna.php?id='.$taruna_id : 'nilai.php' ?>" class="btn btn-secondary">Kembali</a>
  </form>
<?php endif; ?>

<?php include "../includes/footer.php"; ?>
