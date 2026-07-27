<?php include "session.php"?>
<?php include "koneksi.php"?>
<div class="panel panel-success">
    <div class="panel-heading">Tambah Data</div>
    <div class="panel-body">
        <form method="POST">
            <div class="form-grup">
                <label>Gas (ppm)</label>
                <input type="number" step="0.01" name="gas" class="form-control">
            </div>
            <div class="form-grup">
                <label>Delay (ms)</label>
                <input type="number" step="0.01" name="delay" class="form-control">
            </div>
            <div class="form-grup">
                <label>Throughput (bps)</label>
                <input type="number" step="0.0001" name="bandwidth" class="form-control">
            </div>
            <div style="margin-top:15px;">
                <button class="btn btn-primary" type="submit" name="save">Simpan</button>
                <button class="btn btn-warning" type="submit" name="reset">Reset</button>
                <a href="index.php?halaman=data" class="btn btn-success">Lihat Data Buah</a>
            </div>
        </form>
    </div>
</div>
<?php
    if (isset($_POST["save"])) {
        $koneksi->query("INSERT INTO metana (gas, delay_transmission, bandwidth) VALUES ('$_POST[gas]', '$_POST[delay]', '$_POST[bandwidth]')");
        echo "<div class='alert alert-success'>Data berhasil disimpan</div>";
        echo "<script>location='index.php?halaman=data'</script>";
    }
?>