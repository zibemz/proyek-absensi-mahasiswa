<?php
include 'koneksi.php';

$id     = $_POST['id'];
$npm    = $_POST['npm'];
$nama   = $_POST['nama_mahasiswa'];
$kelas  = $_POST['kelas'];
$status = $_POST['status_kehadiran'];
$foto   = $_FILES['bukti_foto']['name'];

// JIKA USER GANTI FOTO
if($foto != "") {
    $ekstensi_diperbolehkan = array('png','jpg','jpeg');
    $x = explode('.', $foto);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['bukti_foto']['tmp_name'];
    $angka_acak = rand(1,999);
    $nama_foto_baru = $angka_acak.'-'.$foto;

    if(in_array($ekstensi, $ekstensi_diperbolehkan) === true)  {

        move_uploaded_file($file_tmp, 'gambar/'.$nama_foto_baru);

        // UPDATE DENGAN FOTO BARU
        $query = "UPDATE absensi_ukri SET npm=?, nama_mahasiswa=?, kelas=?, status_kehadiran=?, bukti_foto=? WHERE id=?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("sssssi", $npm, $nama, $kelas, $status, $nama_foto_baru, $id);

        if($stmt->execute()){
            echo "<script>alert('Data berhasil diubah');window.location='index.php';</script>";
        } else {
            die("Gagal update: " . $stmt->error);
        }

    } else {
        echo "<script>alert('Ekstensi foto salah');window.location='index.php';</script>";
    }
}

// JIKA USER TIDAK GANTI FOTO
else {
    $query = "UPDATE absensi_ukri SET npm=?, nama_mahasiswa=?, kelas=?, status_kehadiran=? WHERE id=?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("ssssi", $npm, $nama, $kelas, $status, $id);

    if($stmt->execute()){
        echo "<script>alert('Data berhasil diubah');window.location='index.php';</script>";
    } else {
        die ("Gagal update: " . $stmt->error);
    }
}

$stmt->close();
?>
