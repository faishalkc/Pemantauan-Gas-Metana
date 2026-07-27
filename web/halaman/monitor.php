<?php include "session.php"?>
<?php include "koneksi.php"?>
<?php
   $data = mysqli_query($koneksi, "SELECT * FROM metana ORDER BY id DESC LIMIT 1;");
   $row = mysqli_fetch_array($data)
?>

<div class="panel panel-success">
    <div class="panel-heading">Monitor Data</div>
    <div class="panel-body">
        <p><b style="font-size:20px;">Informasi Terakhir</b></p>
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Kadar Gas Metana</h5>
                        <h1 class="card-text"><?php echo $row[1]?> ppm</h1>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Tanggal & Waktu</h5>
                        <h1 class="card-text"><?php echo $row[4]?> <?php echo $row[5]?></h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" style="margin-top:20px">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Throughput</h5>
                        <h1 class="card-text"><?php echo $row[2]?> bps</h1>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Delay</h5>
                        <h1 class="card-text"><?php echo $row[3]?> ms</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="container" style="margin-top:20px">
            <a href="index.php?halaman=data" class="btn btn-primary btn-block">Lihat Semua Data</a>
        </div>
    </div>
</div>
