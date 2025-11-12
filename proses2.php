<?php
session_start();
include "koneksi.php";

if (isset($_POST['submit'])) {
    $kode_progdi = $_POST['kode_progdi'];
    $nama_progdi = $_POST['nama_progdi'];
    
    $sql = "INSERT INTO jurusan (kode_progdi, nama_progdi)
            VALUES ('$kode_progdi', '$nama_progdi')";

    if ($conn->query($sql) === TRUE) {
        echo "Data jurusan berhasil disimpan";
    } else {
        echo "Error: " . $sql . $conn->error;
    }
}
?>