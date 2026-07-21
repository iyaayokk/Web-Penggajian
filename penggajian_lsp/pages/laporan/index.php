<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include "../../config/koneksi.php";

$where = "";

if (isset($_GET['filter'])) {
    $bulan = $_GET['bulan'];
    $tahun = $_GET['tahun'];

    $where = "WHERE penggajian.bulan='$bulan'
              AND penggajian.tahun='$tahun'";
}

$query = mysqli_query($conn, "
    SELECT
        penggajian.*,
        pegawai.nama,
        jabatan.nama_jabatan
    FROM penggajian
    JOIN pegawai
        ON penggajian.pegawai_id = pegawai.id
    JOIN jabatan
        ON pegawai.jabatan_id = jabatan.id
    $where
    ORDER BY penggajian.id DESC
");

include "../../template/header.php";
include "../../template/navbar.php";
include "../../template/sidebar.php";
?>

<div class="content">
    <div class="container-fluid">
        <h2 class="mb-4">Laporan Penggajian</h2>

        <div class="card shadow mb-3">
            <div class="card-body">
                <form method="GET">
                    <div class="row">
                        <div class="col-md-4">
                            <select name="bulan" class="form-control">
                                <?php
                                $list = [
                                    "Januari", "Februari", "Maret", "April", "Mei", "Juni",
                                    "Juli", "Agustus", "September", "Oktober", "November", "Desember"
                                ];

                                foreach ($list as $b) {
                                    $selected = "";
                                    if (isset($_GET['bulan'])) {
                                        if ($_GET['bulan'] == $b) {
                                            $selected = "selected";
                                        }
                                    }
                                    echo "<option $selected>$b</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <input type="number" name="tahun" class="form-control" value="<?= date('Y') ?>">
                        </div>

                        <div class="col-md-5">
                            <button name="filter" class="btn btn-primary">Filter</button>
                            <a target="_blank" href="cetak.php?bulan=<?= $_GET['bulan'] ?? '' ?>&tahun=<?= $_GET['tahun'] ?? date('Y') ?>" class="btn btn-success">
                                Cetak
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-primary text-center">
                            <tr>
                                <th width="50">No</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Bulan</th>
                                <th class="text-nowrap">Total Gaji</th>
                                <th class="text-nowrap">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($r = mysqli_fetch_assoc($query)) {
                            ?>
                                <tr>
                                    <td class="text-center fw-semibold"><?= $no++ ?></td>
                                    <td class="fw-medium text-nowrap"><?= htmlspecialchars($r['nama']) ?></td>
                                    <td class="text-nowrap"><?= htmlspecialchars($r['nama_jabatan']) ?></td>
                                    <td class="text-nowrap"><?= htmlspecialchars($r['bulan']) . " " . htmlspecialchars($r['tahun']) ?></td>
                                    <td class="text-nowrap fw-bold">Rp <?= number_format($r['total_gaji'], 0, ",", ".") ?></td>
                                    <td class="text-nowrap"><?= htmlspecialchars($r['tanggal']) ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../../template/footer.php"; ?>