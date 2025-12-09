<?php
include 'koneksi.php';

// Validasi ID untuk keamanan
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Error: ID tidak valid.");
}
$id = $_GET['id'];

// LANGKAH 1: Ambil nama file gambar dari database
$query_pilih = "SELECT bukti_foto FROM absensi_ukri WHERE id = ?";
$stmt_pilih = $koneksi->prepare($query_pilih);
$stmt_pilih->bind_param("i", $id);
$stmt_pilih->execute();
$result_pilih = $stmt_pilih->get_result();

// Jika data absensi ada di database
if ($data = $result_pilih->fetch_assoc()) {
    // Hapus file gambar dari folder 'gambar/' jika filenya ada
    if (!empty($data['bukti_foto']) && file_exists("gambar/" . $data['bukti_foto'])) {
        unlink("gambar/" . $data['bukti_foto']);
    }
}
$stmt_pilih->close();

// LANGKAH 2: Hapus data dari database (Delete Secure)
$query_hapus = "DELETE FROM absensi_ukri WHERE id = ?";
$stmt_hapus = $koneksi->prepare($query_hapus);
$stmt_hapus->bind_param("i", $id);

if($stmt_hapus->execute()) {
    echo "<script>alert('Data berhasil dihapus.');window.location='index.php';</script>";
} else {
    die("Gagal menghapus data: " . $stmt_hapus->error);
}

$stmt_hapus->close();
?>