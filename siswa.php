<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['nis'])) {
    $nis = $_SESSION['nis'];
}
if (isset($_SESSION['kode_progdi'])) {
    $kode_progdi = $_SESSION['kode_progdi'];
}

if (isset($_POST['submit'])) {
    $nama_siswa = $_POST['nama_siswa'];
    $alamat = $_POST['alamat'];
    
    $sql = "INSERT INTO siswa (nis, nama_siswa, alamat, kode_progdi)
            VALUES ('$nis', '$nama_siswa', '$alamat', '$kode_progdi')";

    if ($conn->query($sql) === TRUE) {
        echo "Data siswa berhasil disimpan";
    } else {
        echo "Error: " . $sql . " | " . $conn->error;
    }
}
?>






<?php
include "navbar.php";

?>

<div class="container-fluid mt-3">
    <h3>Siswa</h3>
    <form action="proses4.php" method="POST">
        <div class="form-group">
            <label for="nis">NIS:</label>
            <input type="text" class="form-control" id="nis" name="nis" value="<?php echo $nis; ?>" readonly>
        </div>

        <div class="form-group">
            <label for="nama_siswa">Nama Siswa:</label>
            <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" required>
        </div>

        <div class="form-group">
            <label for="jenis_kelamin">Jenis Kelamin:</label>
            <input type="text" class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat:</label>
            <input type="text" class="form-control" id="alamat" name="alamat" required>
        </div>

        <div class="form-group">
            <label for="asal_sekolah">Asal Sekolah:</label>
            <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" required>
        </div>

        <div class="form-group">
            <label for="kode_progdi">Kode Progdi:</label>
            <input type="text" class="form-control" id="kode_progdi" name="kode_progdi"
                value="<?php echo $kode_progdi; ?>" readonly>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>


</div>
</div>