<?php
session_start();
include "koneksi.php";
?>



<?php
include "navbar.php";

?>

<div class="container-fluid mt-3">
    <h3>pendaftaran</h3>
    <form action="proses.php" method="POST">
        <div class="form-group">
            <label for="id_pendaftaran"> ID pendaftaran :</label>
            <input type="text" class="form-control" id="id_pendaftaran" name="id_pendaftaran"
                placeholder="Masukkan ID mu" required>
        </div>

        <div class="form-group">
            <label for="nis">NIS :</label>
            <input type="text" class="form-control" id="nis" name="nis" placeholder="Masukkan NIS" required>
        </div>

        <div class="form-group">
            <label for="id_panitia"> ID panitia :</label>
            <input type="text" class="form-control" id="id_panitia" name="id_panitia" placeholder="Masukkan ID mu"
                required>
        </div>

        <div class="form-group">
            <label for="tgl_lahir">Tanggal pendaftaran :</label>
            <input type="date" class="form-control" id="tgl_pendaftaran" name="tgl_pendaftaran" required>
        </div>

        <div class="form-group">
            <label for="kode_progdi">kode progdi :</label>
            <input type="text" class="form-control" id="kode_progdi" name="kode_progdi" placeholder="Masukkan alamat"
                required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
    </form>


</div>
</div>