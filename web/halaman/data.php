<?php include "session.php"; ?>
<?php include "koneksi.php"; ?>

<?php
    $limit = 500; // Maksimal data per halaman
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $start = ($page - 1) * $limit;
    
    // Hitung total data
    $result = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM metana;");
    $row = mysqli_fetch_assoc($result);
    $total_data = $row['total'];
    $total_pages = ceil($total_data / $limit);

    // Ambil data sesuai halaman
    $data = mysqli_query($koneksi, "SELECT * FROM metana LIMIT $start, $limit;");
?>

<div class="panel panel-success">
    <div class="panel-heading">Daftar Data</div>
    <div class="panel-body">
        <a href="index.php?halaman=data_tambah" class="btn btn-primary" style="margin-bottom:15px;">Tambah Data</a>
        <div class="table-responsive">
        <table class="table table-bordered" style="margin-bottom:0px !important">
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Delay</th>
                <th>Throughput</th>
                <th>Gas</th>
                <th>Aksi</th>
            </tr>
            <?php
                $no = $start + 1;
                while ($row = mysqli_fetch_array($data)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . $row[4] . "</td>";
                    echo "<td>" . $row[5] . "</td>";
                    echo "<td>" . $row[3] . " ms</td>";
                    echo "<td>" . $row[2] . " bps</td>";
                    echo "<td>" . $row[1] . " ppm</td>";
                    echo "<td>";
                    echo "<a href='index.php?halaman=data_ubah&np=" . $row[0] . "' style='margin-right:5px;' class='btn btn-success'>Ubah</a>";
                    echo "<a href='index.php?halaman=data_hapus&np=" . $row[0] . "' style='margin-right:5px;' class='btn btn-danger' onclick='return ConfirmDelete()'>Hapus</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            ?>
        </table>
        </div>

        <!-- Pagination -->
        <!-- Pagination -->
        <nav>
            <ul class="pagination">
                <?php if ($page > 1): ?>
                    <li><a href="?halaman=data&page=1">&laquo; First</a></li>
                    <li><a href="?halaman=data&page=<?= $page - 1 ?>">&lt; Prev</a></li>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="<?= ($page == $i) ? 'active' : '' ?>">
                        <a href="?halaman=data&page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <?php if ($page < $total_pages): ?>
                    <li><a href="?halaman=data&page=<?= $page + 1 ?>">Next &gt;</a></li>
                    <li><a href="?halaman=data&page=<?= $total_pages ?>">Last &raquo;</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</div>

<script>
    function ConfirmDelete() {
        return confirm("Ingin menghapus ini?");
    }
</script>