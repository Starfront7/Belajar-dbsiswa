<?php
session_start();
include "koneksi.php";


if (isset($_SESSION['id_panitia'])) {
    $id_panitia = $_SESSION['id_panitia'];
}


if (isset($_POST['submit'])) {
    $nama_panitia = $_POST['nama_panitia'];
    $jabatan = $_POST['jabatan'];

    $sql = "INSERT INTO panitia_pendaftaran (id_panitia, nama_panitia, jabatan)
            VALUES ('$id_panitia', '$nama_panitia', '$jabatan')";

    if ($conn->query($sql) === TRUE) {
        echo "Data panitia berhasil disimpan";
    } else {
        echo "Error: " . $sql . " | " . $conn->error;
    }
}
?>


<?php
include "navbar.php";

?>

<div class="container-fluid mt-3">
    <h3>Panitia</h3>
    <form action="proses3.php" method="POST">
        <div class="form-group">
            <label for="id_panitia">ID Panitia:</label>
            <input type="text" class="form-control" id="id_panitia" name="id_panitia" value="<?php echo $id_panitia; ?>"
                readonly>
        </div>

        <div class="form-group">
            <label for="nama_panitia">Nama Panitia:</label>
            <input type="text" class="form-control" id="nama_panitia" name="nama_panitia" required>
        </div>

        <div class="form-group">
            <label for="jenis_kelamin">Jenis Kelamin:</label>
            <input type="text" class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat:</label>
            <input type="text" class="form-control" id="alamat" name="alamat" required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>