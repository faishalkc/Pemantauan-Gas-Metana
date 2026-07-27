<?php include "session.php"; ?>
<?php include "koneksi.php"; ?>

<?php
// Ambil tanggal terbaru dari database jika tidak ada parameter date di URL
$query_tanggal = "SELECT MAX(date) as tanggal_terbaru FROM metana";
$result_tanggal = mysqli_query($koneksi, $query_tanggal);
$row_tanggal = mysqli_fetch_assoc($result_tanggal);
$tanggal_terbaru = $row_tanggal['tanggal_terbaru'];

// Gunakan parameter date dari URL jika ada, jika tidak gunakan tanggal terbaru
$tanggal_pilih = isset($_GET['date']) ? $_GET['date'] : $tanggal_terbaru;

// Query dengan filter tanggal
$query = "SELECT time, gas, bandwidth, delay_transmission FROM metana WHERE date = '$tanggal_pilih'";
$result = mysqli_query($koneksi, $query);

$time = [];
$gas = [];
$bandwidth = [];
$delay = [];

while ($row = mysqli_fetch_assoc($result)) {
    $time[] = '"' . $row['time'] . '"';
    $gas[] = $row['gas'];
    $bandwidth[] = $row['bandwidth'];
    $delay[] = $row['delay_transmission'];
}
?>

<div class="container" style="padding:0!important">
    <div class="panel panel-success">
        <div class="panel-heading text-center">Grafik Data</div>
        <div class="panel-body">
            <div class="row" style="margin-bottom:20px">
                <div class="col-md-12"> <!-- Menggunakan col-md-12 agar seluruh lebar kolom digunakan -->
                    <form method="GET" action="index.php" class="form-inline">
                        <input type="hidden" name="halaman" value="grafik">
                        <div class="form-group">
                            <label for="tanggal">Pilih Tanggal:</label>
                            <input type="date" name="date" class="form-control" value="<?php echo $tanggal_pilih; ?>">
                        </div>            
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Tampilkan</button>
                        </div>
                        <div class="form-group">
                            <a href="index.php?halaman=grafik_range" class="btn btn-warning">Filter Rentang Tanggal</a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row" style="margin-bottom:20px">
                <div class="col-md-12">
                    <canvas id="linechart" width="100" height="40"></canvas>
                </div>
            </div>
            <div class="row" style="margin-bottom:20px">
                <div class="col-md-12">
                    <canvas id="linechart2" width="100" height="40"></canvas>
                </div>
            </div>
            <div class="row" style="margin-bottom:20px">
                <div class="col-md-12">
                    <canvas id="linechart3" width="100" height="40"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/chart.js"></script>
<script>
    var timeLabels = [<?php echo implode(',', $time); ?>];
    
    var ctx1 = document.getElementById("linechart").getContext("2d");
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: timeLabels,
            datasets: [{
                label: "Gas (ppm)",
                backgroundColor: "#29B0D0",
                borderColor: "#29B0D0",
                data: [<?php echo implode(',', $gas); ?>],
                fill: false,
                tension: 0.3,
                pointRadius: 1,
                pointHoverRadius: 3
            }]
        },
        options: {
            scales: {
                xAxes: [{
                    ticks: {
                        autoSkip: true,
                        maxTicksLimit: 24
                    }
                }],
                yAxes: [{
                    ticks: {
                        min: 0,
                        max: 8000
                    }
                }]
            }
        }
    });
    
    var ctx2 = document.getElementById("linechart2").getContext("2d");
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: timeLabels,
            datasets: [{
                label: "Delay (ms)",
                backgroundColor: "#2A516E",
                borderColor: "#2A516E",
                data: [<?php echo implode(',', $delay); ?>],
                fill: false,
                tension: 0.3,
                pointRadius: 1,
                pointHoverRadius: 3
            }]
        },
        options: {
            scales: {
                xAxes: [{
                    ticks: {
                        autoSkip: true,
                        maxTicksLimit: 24
                    }
                }],
                yAxes: [{
                    ticks: {
                        min: 0,
                        max: 4
                    }
                }]
            }
        }
    });
    
    var ctx3 = document.getElementById("linechart3").getContext("2d");
    new Chart(ctx3, {
        type: 'line',
        data: {
            labels: timeLabels,
            datasets: [{
                label: "Throughput (bps)",
                backgroundColor: "#28A745",
                borderColor: "#28A745",
                data: [<?php echo implode(',', $bandwidth); ?>],
                fill: false,
                tension: 0.3,
                pointRadius: 1,
                pointHoverRadius: 3
            }]
        },
        options: {
            scales: {
                xAxes: [{
                    ticks: {
                        autoSkip: true,
                        maxTicksLimit: 24
                    }
                }],
                yAxes: [{
                    ticks: {
                        min: 0,
                        max: 120000
                    }
                }]
            }
        }
    });
</script>