<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM absensi_ukri WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if (!$data) {
        echo "<script>alert('Data tidak ditemukan');window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Absensi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Edit Data Absensi</h1>

    <form method="POST" action="proses_edit.php" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        <div class="form-group">
            <label>NPM</label>
            <input type="text" name="npm" value="<?php echo htmlspecialchars($data['npm']); ?>" required>
        </div>

        <div class="form-group">
            <label>Nama Mahasiswa</label>
            <input type="text" name="nama_mahasiswa" value="<?php echo htmlspecialchars($data['nama_mahasiswa']); ?>" required>
        </div>

        <div class="form-group">
            <label>Kelas</label>
            <input type="text" name="kelas" value="<?php echo htmlspecialchars($data['kelas']); ?>" required>
        </div>

        <div class="form-group">
            <label>Status Kehadiran</label>
            <select name="status_kehadiran" required>
                <option value="Hadir" <?php if ($data['status_kehadiran'] == "Hadir") echo "selected"; ?>>Hadir</option>
                <option value="Sakit" <?php if ($data['status_kehadiran'] == "Sakit") echo "selected"; ?>>Sakit</option>
                <option value="Izin" <?php if ($data['status_kehadiran'] == "Izin") echo "selected"; ?>>Izin</option>
            </select>
        </div>

        <div class="form-group">
            <label>Bukti Foto Saat Ini:</label>
            <div class="current-photo"><img src="gambar/<?php echo $data['bukti_foto']; ?>" width="120"></div>
        </div>

        <div class="form-group">
            <label>Ganti Bukti Foto (Kosongkan jika tidak ingin diubah)</label>
            <input type="file" name="bukti_foto">
        </div>

        <button type="submit">Update Data</button>
    </form>
</div>

</body>
</html>
