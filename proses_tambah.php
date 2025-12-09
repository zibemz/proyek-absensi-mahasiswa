<?php
include 'koneksi.php';

$npm    = $_POST['npm'];
$nama   = $_POST['nama_mahasiswa'];
$kelas  = $_POST['kelas'];
$status = $_POST['status_kehadiran'];
$foto   = $_FILES['bukti_foto']['name'];

if($foto != "") {
    $ekstensi_diperbolehkan = array('png','jpg','jpeg');
    $x = explode('.', $foto);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['bukti_foto']['tmp_name'];
    $angka_acak = rand(1,999);
    $nama_foto_baru = $angka_acak.'-'.$foto;

    if(in_array($ekstensi, $ekstensi_diperbolehkan) === true) {

        move_uploaded_file($file_tmp, 'gambar/'.$nama_foto_baru);

        // INSERT ABSENSI
        $query = "INSERT INTO absensi_ukri (npm, nama_mahasiswa, kelas, status_kehadiran, bukti_foto) VALUES (?, ?, ?, ?, ?)";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("sssss", $npm, $nama, $kelas, $status, $nama_foto_baru);

        if($stmt->execute()){
            echo "<script>alert('Data berhasil ditambah');window.location='index.php';</script>";
        } else {
            die("Gagal tambah: " . $stmt->error);
        }

        $stmt->close();

    } else {    
        echo "<script>alert('Ekstensi foto harus PNG/JPG/JPEG');window.location='tambah.php';</script>";
    }
}
?>
