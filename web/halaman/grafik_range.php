<?php include "session.php"; ?>
<?php include "koneksi.php"; ?>

<?php
// Ambil rentang tanggal dari database
$query_tanggal = "SELECT MIN(date) as tanggal_terlama, MAX(date) as tanggal_terbaru FROM metana";
$result_tanggal = mysqli_query($koneksi, $query_tanggal);
$row_tanggal = mysqli_fetch_assoc($result_tanggal);
$tanggal_terlama = $row_tanggal['tanggal_terlama'];
$tanggal_terbaru = $row_tanggal['tanggal_terbaru'];

// Gunakan parameter date dari URL jika ada, jika tidak gunakan default
$tanggal_awal = isset($_GET['start_date']) ? $_GET['start_date'] : $tanggal_terlama;
$tanggal_akhir = isset($_GET['end_date']) ? $_GET['end_date'] : $tanggal_terbaru;

// Query dengan filter rentang tanggal
$query = "SELECT date, time, gas, bandwidth, delay_transmission FROM metana WHERE date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
$result = mysqli_query($koneksi, $query);

$time = [];
$gas = [];
$bandwidth = [];
$delay = [];

while ($row = mysqli_fetch_assoc($result)) {
    $time[] = '"' . $row['date'] . ' ' . $row['time'] . '"';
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
                <div class="col-md-12"> <!-- Saya gunakan col-md-12 agar lebih fleksibel dalam lebar -->
                    <form method="GET" action="index.php" class="form-inline">
                        <input type="hidden" name="halaman" value="grafik_range">
                        <div class="form-group" style="margin-right:5px">
                            <label for="start_date">Dari Tanggal:</label>
                            <input type="date" name="start_date" class="form-control" value="<?php echo $tanggal_awal; ?>">
                        </div>            
                        <div class="form-group">
                            <label for="end_date">Sampai Tanggal:</label>
                            <input type="date" name="end_date" class="form-control" value="<?php echo $tanggal_akhir; ?>">
                        </div>            
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Tampilkan</button>
                        </div>            
                        <div class="form-group">
                            <a href="index.php?halaman=grafik" class="btn btn-warning">Filter Satu Tanggal</a>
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