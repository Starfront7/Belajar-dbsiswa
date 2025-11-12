<?php 
session_start();
include "koneksi.php";

if (isset($_POST['submit'])) {
    $id_pendaftaran = $_POST['id_pendaftaran'];
    $nis = $_POST['nis'];
    $id_panitia = $_POST['id_panitia'];
    $tgl_pendaftaran = $_POST['tgl_pendaftaran'];
    $kode_progdi = $_POST['kode_progdi'];


    $cek_panitia = $conn->query("SELECT * FROM panitia_pendaftaran WHERE id_panitia='$id_panitia'");
    if ($cek_panitia->num_rows == 0) {
        $conn->query("INSERT INTO panitia_pendaftaran (id_panitia, nama_panitia, jenis_kelamin, alamat)
                      VALUES ('$id_panitia', 'Belum diisi', 'Belum diisi', 'Belum diisi')");
    }


    $cek_jurusan = $conn->query("SELECT * FROM jurusan WHERE kode_progdi='$kode_progdi'");
    if ($cek_jurusan->num_rows == 0) {
        $conn->query("INSERT INTO jurusan (kode_progdi, nama_progdi)
                      VALUES ('$kode_progdi', 'Belum diisi')");
    }


    $sql = "INSERT INTO pendaftaran (id_pendaftaran, nis, id_panitia, tgl_pendaftaran, kode_progdi)
            VALUES ('$id_pendaftaran', '$nis', '$id_panitia', '$tgl_pendaftaran', '$kode_progdi')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['id_panitia'] = $id_panitia;
        $_SESSION['kode_progdi'] = $kode_progdi;
        $_SESSION['nis'] = $nis;

        echo "Data pendaftaran berhasil disimpan.<br>";
        echo "<a href='jurusan.php'>Lanjut ke Jurusan</a> | ";
        echo "<a href='panitia.php'>Lanjut ke Panitia</a> | ";
        echo "<a href='siswa.php'>Lanjut ke Siswa</a>";
    } else {
        echo "Error: " . $sql . " | " . $conn->error;
    }
}
?>