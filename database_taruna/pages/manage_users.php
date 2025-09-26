<?php
include "../config/db.php";
include "../config/auth.php";

checkLogin();
checkRole(['admin']); // hanya admin

include "../includes/header.php";

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'list';
$id   = isset($_GET['id']) ? intval($_GET['id']) : 0;

// tambah/edit user
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $role     = $_POST['role'];

    // jika password diisi, update password
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    if ($mode == 'edit' && $id > 0) {
        if ($password) {
            $stmt = $conn->prepare("UPDATE users SET username=?, role=?, password=? WHERE id=?");
            $stmt->bind_param("sssi", $username, $role, $password, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username=?, role=? WHERE id=?");
            $stmt->bind_param("ssi", $username, $role, $id);
        }
    } else {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $password, $role);
    }

    if ($stmt->execute()) {
        header("Location: manage_users.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Gagal menyimpan user!</div>";
    }
}

// hapus user
if ($mode == 'delete' && $id > 0) {
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: manage_users.php");
    exit();
}

// data untuk edit
$old = [];
if ($mode == 'edit' && $id > 0) {
    $old = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
}

// pencarian
$search = isset($_GET['q']) ? $_GET['q'] : "";
$sql = "SELECT * FROM users 
        WHERE username LIKE '%$search%' OR role LIKE '%$search%'
        ORDER BY role, username ASC";
$users = $conn->query($sql);
?>

<h3><i class="fa fa-users-cog"></i> Kelola User</h3>

<!-- Form Tambah/Edit -->
<form method="post" class="card p-4 shadow-sm mb-4">
  <h5><?= ($mode == 'edit') ? "Edit User" : "Tambah User Baru" ?></h5>
  <div class="mb-3">
    <label>Username</label>
    <input type="text" name="username" class="form-control" required 
           value="<?= ($mode == 'edit') ? htmlspecialchars($old['username']) : '' ?>">
  </div>
  <div class="mb-3">
    <label>Password <?= ($mode == 'edit') ? "(Kosongkan jika tidak ingin ganti)" : "" ?></label>
    <input type="password" name="password" class="form-control" <?= ($mode=='edit') ? '' : 'required' ?>>
  </div>
  <div class="mb-3">
    <label>Role</label>
    <select name="role" class="form-control" required>
      <option value="admin" <?= ($mode=='edit' && $old['role']=='admin') ? 'selected' : '' ?>>Admin</option>
      <option value="dosen" <?= ($mode=='edit' && $old['role']=='dosen') ? 'selected' : '' ?>>Dosen</option>
      <option value="taruna" <?= ($mode=='edit' && $old['role']=='taruna') ? 'selected' : '' ?>>Taruna</option>
    </select>
  </div>
  <button type="submit" class="btn btn-primary"><?= ($mode=='edit') ? 'Update' : 'Tambah' ?></button>
  <?php if ($mode=='edit'): ?>
    <a href="manage_users.php" class="btn btn-secondary">Batal</a>
  <?php endif; ?>
</form>

<!-- Pencarian -->
<form class="input-group mb-3" method="get">
  <input type="text" class="form-control" placeholder="Cari username atau role..." name="q" value="<?= $search ?>">
  <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i></button>
</form>

<!-- Tabel User -->
<table class="table table-bordered table-striped">
  <thead class="table-primary">
    <tr>
      <th>Username</th>
      <th>Role</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($u = $users->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><?= htmlspecialchars($u['role']) ?></td>
        <td>
          <a href="manage_users.php?mode=edit&id=<?= $u['id'] ?>" class="btn btn-sm btn-success">
            <i class="fa fa-edit"></i>
          </a>
          <?php if ($u['role'] !== 'admin'): ?>
            <a href="manage_users.php?mode=delete&id=<?= $u['id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Hapus user ini?')">
              <i class="fa fa-trash"></i>
            </a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<a href="../index.php" class="btn btn-secondary mt-3">
  <i class="fa fa-arrow-left"></i> Kembali
</a>

<?php include "../includes/footer.php"; ?>
