<?php
session_start();
include "koneksi.php";


if (isset($_SESSION['kode_progdi'])) {
    $kode_progdi = $_SESSION['kode_progdi'];
}

if (isset($_POST['submit'])) {
    $nama_progdi = $_POST['nama_progdi'];

    $sql = "INSERT INTO jurusan (kode_progdi, nama_progdi)
            VALUES ('$kode_progdi', '$nama_progdi')";

    if ($conn->query($sql) === TRUE) {
        echo "Data jurusan berhasil disimpan";
    } else {
        echo "Error: " . $sql . " | " . $conn->error;
    }
}
?>


<?php
include "navbar.php";

?>

<div class="container-fluid mt-3">
    <h3>Jurusan</h3>
    <form action="proses2.php" method="POST">
        <div class="form-group">
            <label for="kode_progdi">Kode Progdi:</label>
            <input type="text" class="form-control" id="kode_progdi" name="kode_progdi"
                value="<?php echo $kode_progdi; ?>" readonly>
        </div>

        <div class="form-group">
            <label for="nama_progdi">Nama Progdi:</label>
            <input type="text" class="form-control" id="nama_progdi" name="nama_progdi" required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>

</div>
</div>