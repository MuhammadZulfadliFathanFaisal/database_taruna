<?php
include "../config/db.php";
include "../config/auth.php";

checkLogin();

// hanya admin yang boleh tambah taruna
if ($_SESSION['role'] !== 'admin') {
    header("Location: data_taruna.php");
    exit();
}

include "../includes/header.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil semua data dari form
    $fields = [
        'nit','nama_lengkap','jenis_kelamin','agama','tempat_lahir','tanggal_lahir',
        'alamat','provinsi','kab_kota','kecamatan','kelurahan','kode_pos','telp',
        'tanggal_masuk','tahun_masuk','angkatan','program_studi','rayon','sekolah_asal',
        'program_studi_sekolah_asal','tahun_lulus_smu','kawasan_kebijakan_kkp',
        'nama_ayah','nama_ibu','tanggal_lahir_ayah','tanggal_lahir_ibu',
        'pendidikan_ayah','pendidikan_ibu','alamat_ortu','provinsi_ortu','kabupaten_ortu',
        'kecamatan_ortu','kelurahan_ortu','kode_pos_ortu','telp_1','pekerjaan',
        'penghasilan','asal_usul','status','tahun_lulus','reg','call_sign','nit_duplikat'
    ];

    $placeholders = implode(',', array_fill(0, count($fields), '?'));
    $types = str_repeat('s', count($fields)); // semua string dulu, kecuali beberapa numeric bisa di-cast manual

    $values = [];
    foreach ($fields as $f) {
        $values[] = !empty($_POST[$f]) ? $_POST[$f] : null;
    }

    $sql = "INSERT INTO taruna (" . implode(',', $fields) . ") VALUES ($placeholders)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$values);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Taruna berhasil ditambahkan!</div>";
    } else {
        echo "<div class='alert alert-danger'>Gagal menambahkan taruna: " . $conn->error . "</div>";
    }
}
?>

<h3><i class="fa fa-user-plus"></i> Tambah Taruna</h3>

<form method="post" class="card p-4 shadow-sm">

  <h5>Data Pribadi</h5>
  <div class="mb-3"><label>NIT</label><input type="text" name="nit" class="form-control" required></div>
  <div class="mb-3"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" required></div>
  <div class="mb-3"><label>Jenis Kelamin</label>
    <select name="jenis_kelamin" class="form-control" required>
      <option value="">-- Pilih --</option>
      <option value="Laki-laki">Laki-laki</option>
      <option value="Perempuan">Perempuan</option>
    </select>
  </div>
  <div class="mb-3"><label>Agama</label><input type="text" name="agama" class="form-control"></div>
  <div class="mb-3"><label>Tempat Lahir</label><input type="text" name="tempat_lahir" class="form-control"></div>
  <div class="mb-3"><label>Tanggal Lahir</label><input type="date" name="tanggal_lahir" class="form-control"></div>
  <div class="mb-3"><label>Alamat</label><textarea name="alamat" class="form-control"></textarea></div>

  <h5>Alamat Domisili</h5>
  <div class="mb-3"><label>Provinsi</label><input type="text" name="provinsi" class="form-control"></div>
  <div class="mb-3"><label>Kab/Kota</label><input type="text" name="kab_kota" class="form-control"></div>
  <div class="mb-3"><label>Kecamatan</label><input type="text" name="kecamatan" class="form-control"></div>
  <div class="mb-3"><label>Kelurahan</label><input type="text" name="kelurahan" class="form-control"></div>
  <div class="mb-3"><label>Kode Pos</label><input type="text" name="kode_pos" class="form-control"></div>
  <div class="mb-3"><label>Telp</label><input type="text" name="telp" class="form-control"></div>

  <h5>Pendidikan & Akademik</h5>
  <div class="mb-3"><label>Tanggal Masuk</label><input type="date" name="tanggal_masuk" class="form-control"></div>
  <div class="mb-3"><label>Tahun Masuk</label><input type="number" name="tahun_masuk" class="form-control"></div>
  <div class="mb-3"><label>Angkatan</label><input type="number" name="angkatan" class="form-control"></div>
  <div class="mb-3"><label>Program Studi</label><input type="text" name="program_studi" class="form-control"></div>
  <div class="mb-3"><label>Rayon</label><input type="text" name="rayon" class="form-control"></div>
  <div class="mb-3"><label>Sekolah Asal</label><input type="text" name="sekolah_asal" class="form-control"></div>
  <div class="mb-3"><label>Program Studi Sekolah Asal</label><input type="text" name="program_studi_sekolah_asal" class="form-control"></div>
  <div class="mb-3"><label>Tahun Lulus SMU</label><input type="number" name="tahun_lulus_smu" class="form-control"></div>
  <div class="mb-3"><label>Kawasan Kebijakan KKP</label><input type="text" name="kawasan_kebijakan_kkp" class="form-control"></div>

  <h5>Data Orang Tua</h5>
  <div class="mb-3"><label>Nama Ayah</label><input type="text" name="nama_ayah" class="form-control"></div>
  <div class="mb-3"><label>Tanggal Lahir Ayah</label><input type="date" name="tanggal_lahir_ayah" class="form-control"></div>
  <div class="mb-3"><label>Pendidikan Ayah</label><input type="text" name="pendidikan_ayah" class="form-control"></div>
  <div class="mb-3"><label>Nama Ibu</label><input type="text" name="nama_ibu" class="form-control"></div>
  <div class="mb-3"><label>Tanggal Lahir Ibu</label><input type="date" name="tanggal_lahir_ibu" class="form-control"></div>
  <div class="mb-3"><label>Pendidikan Ibu</label><input type="text" name="pendidikan_ibu" class="form-control"></div>
  <div class="mb-3"><label>Alamat Ortu</label><textarea name="alamat_ortu" class="form-control"></textarea></div>
  <div class="mb-3"><label>Provinsi Ortu</label><input type="text" name="provinsi_ortu" class="form-control"></div>
  <div class="mb-3"><label>Kabupaten Ortu</label><input type="text" name="kabupaten_ortu" class="form-control"></div>
  <div class="mb-3"><label>Kecamatan Ortu</label><input type="text" name="kecamatan_ortu" class="form-control"></div>
  <div class="mb-3"><label>Kelurahan Ortu</label><input type="text" name="kelurahan_ortu" class="form-control"></div>
  <div class="mb-3"><label>Kode Pos Ortu</label><input type="text" name="kode_pos_ortu" class="form-control"></div>
  <div class="mb-3"><label>Telp Ortu</label><input type="text" name="telp_1" class="form-control"></div>
  <div class="mb-3"><label>Pekerjaan</label><input type="text" name="pekerjaan" class="form-control"></div>
  <div class="mb-3"><label>Penghasilan</label><input type="text" name="penghasilan" class="form-control"></div>

  <h5>Data Tambahan</h5>
  <div class="mb-3"><label>Asal Usul</label><input type="text" name="asal_usul" class="form-control"></div>
  <div class="mb-3"><label>Status</label><input type="text" name="status" class="form-control"></div>
  <div class="mb-3"><label>Tahun Lulus</label><input type="number" name="tahun_lulus" class="form-control"></div>
  <div class="mb-3"><label>Reg</label><input type="number" name="reg" class="form-control"></div>
  <div class="mb-3"><label>Call Sign</label><input type="text" name="call_sign" class="form-control"></div>
  <div class="mb-3"><label>NIT Duplikat</label><input type="text" name="nit_duplikat" class="form-control"></div>

  <button type="submit" class="btn btn-primary">Simpan</button>
  <a href="data_taruna.php" class="btn btn-secondary">Kembali</a>
</form>

<?php include "../includes/footer.php"; ?>
