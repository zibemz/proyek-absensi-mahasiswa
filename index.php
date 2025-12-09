<?php include('koneksi.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Absensi Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Data Absensi Mahasiswa</h1>

    <div class="action-header">
        <a href="tambah.php" class="btn btn-primary">+ Tambah Absensi</a>
        <form method="GET" action="" class="search-form">
            <input type="text" name="cari" placeholder="Cari Nama/NPM..." value="<?php echo isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
            <th>NPM</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Status</th>
            <th>Bukti Foto</th>
            <th>Aksi</th>
        </tr>
            </thead>

            <tbody>
            <?php
        $no = 1;

        // --- LOGIKA PENCARIAN AMAN DARI SQL INJECTION ---
        if(isset($_GET['cari']) && !empty(trim($_GET['cari']))){
            $keyword = "%" . $_GET['cari'] . "%";
            $query = "SELECT * FROM absensi_ukri WHERE nama_mahasiswa LIKE ? OR npm LIKE ?";
            $stmt = $koneksi->prepare($query);
            $stmt->bind_param("ss", $keyword, $keyword);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $query = "SELECT * FROM absensi_ukri ORDER BY id ASC";
            $result = mysqli_query($koneksi, $query);
        }

        while($row = mysqli_fetch_assoc($result)) {
    ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['npm']); ?></td>
                    <td><?= htmlspecialchars($row['nama_mahasiswa']); ?></td>
                    <td><?= htmlspecialchars($row['kelas']); ?></td>
                    <td><?= htmlspecialchars($row['status_kehadiran']); ?></td>
                    <td style="text-align:center;">
                        <img src="gambar/<?= $row['bukti_foto']; ?>" width="80">
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Anda yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>


</body>
</html>
