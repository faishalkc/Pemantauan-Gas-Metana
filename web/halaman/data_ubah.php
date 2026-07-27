<?php include "session.php"?>
<?php
    include "koneksi.php";
    $ambil = $koneksi->query("SELECT * FROM metana WHERE id='$_GET[np]'");
    $edit = $ambil->fetch_assoc();
?>
<div class="panel panel-success">
    <div class="panel-heading">Ubah Data</div>
    <div class="panel-body">
        <form method="POST">
            <div class="form-grup">
                <label>Gas (ppm)</label>
                <input type="number" step="0.01" name="gas" class="form-control" value="<?php echo $edit["gas"]?>">
            </div>
            <div class="form-grup">
                <label>Delay (ms)</label>
                <input type="number" step="0.01" name="delay_transmission" class="form-control" value="<?php echo $edit["delay_transmission"]?>">
            </div>
            <div class="form-grup">
                <label>Throughput (bps)</label>
                <input type="number" step="0.0001" name="bandwidth" class="form-control" value="<?php echo $edit["bandwidth"]?>">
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
        $koneksi->query("UPDATE metana SET gas='$_POST[gas]' WHERE id='$_GET[np]'");
        $koneksi->query("UPDATE metana SET delay_transmission='$_POST[delay_transmission]' WHERE id='$_GET[np]'");
        $koneksi->query("UPDATE metana SET bandwidth='$_POST[bandwidth]' WHERE id='$_GET[np]'");
        echo "<div class='alert alert-success'>Data berhasil disimpan</div>";
        echo "<script>location='index.php?halaman=data'</script>";
    }
?>