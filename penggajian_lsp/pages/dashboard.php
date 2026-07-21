<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

// Hitung jumlah pegawai
$qPegawai = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pegawai");
$totalPegawai = mysqli_fetch_assoc($qPegawai)['total'];

// Hitung jumlah jabatan
$qJabatan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM jabatan");
$totalJabatan = mysqli_fetch_assoc($qJabatan)['total'];

// Hitung jumlah penggajian
$qPenggajian = mysqli_query($conn, "SELECT COUNT(*) AS total FROM penggajian");
$totalPenggajian = mysqli_fetch_assoc($qPenggajian)['total'];

// Ambil 5 data penggajian terbaru
$qRiwayat = mysqli_query($conn, "
SELECT
    penggajian.*,
    pegawai.nama,
    jabatan.nama_jabatan
    FROM penggajian
    JOIN pegawai ON penggajian.pegawai_id = pegawai.id
    JOIN jabatan ON pegawai.jabatan_id = jabatan.id
    ORDER BY penggajian.id DESC
    LIMIT 5
");

include "../template/header.php";
include "../template/navbar.php";
include "../template/sidebar.php";
?>
<div class="content">
    <div class="container-fluid p-0">
        <!-- Dashboard Header -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h3 class="fw-bold text-dark m-0">Dashboard HRD</h3>
                <p class="text-muted fs-7 mb-0">Overview sistem manajemen penggajian pegawai</p>
            </div>
        </div>


        <!-- KPI Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card card-stat shadow-sm p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fs-7 fw-semibold text-uppercase">Total Pegawai</span>
                            <h2 class="fw-bold text-dark mt-1 mb-0"><?= number_format($totalPegawai); ?></h2>
                            <span class="text-primary fs-8 fw-medium"><i class="bi bi-arrow-up-right me-1"></i>Pegawai Aktif</span>
                        </div>
                        <div class="icon-box-lg bg-primary-subtle text-primary">
                            <i class="bi bi-people-fill fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stat shadow-sm p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fs-7 fw-semibold text-uppercase">Total Jabatan</span>
                            <h2 class="fw-bold text-dark mt-1 mb-0"><?= number_format($totalJabatan); ?></h2>
                            <span class="text-success fs-8 fw-medium"><i class="bi bi-check-circle me-1"></i>Struktur Organisasi</span>
                        </div>
                        <div class="icon-box-lg bg-success-subtle text-success">
                            <i class="bi bi-briefcase-fill fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stat shadow-sm p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fs-7 fw-semibold text-uppercase">Transaksi Gaji</span>
                            <h2 class="fw-bold text-dark mt-1 mb-0"><?= number_format($totalPenggajian); ?></h2>
                            <span class="text-info fs-8 fw-medium"><i class="bi bi-receipt me-1"></i>Slip Terterbitkan</span>
                        </div>
                        <div class="icon-box-lg bg-info-subtle text-info">
                            <i class="bi bi-wallet2 fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Payroll Table -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom">
                <h6 class="m-0 fw-bold text-dark"><i class="bi bi-clock-history text-primary me-2"></i>Penggajian Terbaru</h6>
                <a href="<?= BASE_URL; ?>pages/penggajian/index.php" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th width="60" class="text-center">No</th>
                                <th>Nama Pegawai</th>
                                <th>Jabatan</th>
                                <th>Periode Gaji</th>
                                <th>Total Gaji</th>
                                <th>Tanggal Input</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($qRiwayat) > 0) {
                                while ($row = mysqli_fetch_assoc($qRiwayat)) {
                            ?>
                                    <tr>
                                        <td class="text-center text-muted fw-semibold"><?= $no++; ?></td>
                                        <td class="fw-semibold text-dark"><?= htmlspecialchars($row['nama']); ?></td>
                                        <td><span class="badge bg-light text-secondary border px-2 py-1"><?= htmlspecialchars($row['nama_jabatan']); ?></span></td>
                                        <td><span class="badge bg-primary-subtle text-primary px-2 py-1"><?= htmlspecialchars($row['bulan']); ?> <?= htmlspecialchars($row['tahun']); ?></span></td>
                                        <td class="fw-bold text-dark">
                                            Rp <?= number_format($row['total_gaji'], 0, ',', '.'); ?>
                                        </td>
                                        <td class="text-muted fs-7"><i class="bi bi-calendar-event me-1"></i><?= htmlspecialchars($row['tanggal']); ?></td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center py-4 text-muted'>Belum ada data penggajian</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include "../template/footer.php";
?>