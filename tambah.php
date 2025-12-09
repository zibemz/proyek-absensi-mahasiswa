<!DOCTYPE html>
<html>
<head>
    <title>Tambah Absensi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Tambah Data Absensi</h1>

    <form method="POST" action="proses_tambah.php" enctype="multipart/form-data">

        <div class="form-group">
            <label>NPM</label>
            <input type="text" name="npm" required>
        </div>

        <div class="form-group">
            <label>Nama Mahasiswa</label>
            <input type="text" name="nama_mahasiswa" required>
        </div>

        <div class="form-group">
            <label>Kelas</label>
            <input type="text" name="kelas" placeholder="Misal: 4A, 4B" required>
        </div>

        <div class="form-group">
            <label>Status Kehadiran</label>
            <select name="status_kehadiran" required>
                <option value="Hadir">Hadir</option>
                <option value="Sakit">Sakit</option>
                <option value="Izin">Izin</option>
            </select>
        </div>

        <div class="form-group">
            <label>Bukti Foto (Selfie/Surat)</label>
            <input type="file" name="bukti_foto" required>
        </div>

        <button type="submit">Simpan</button>
    </form>
</div>
</body>
</html>