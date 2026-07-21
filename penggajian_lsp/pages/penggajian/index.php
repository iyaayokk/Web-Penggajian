<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include "../../config/koneksi.php";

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
    ORDER BY penggajian.id DESC
");

include "../../template/header.php";
include "../../template/navbar.php";
include "../../template/sidebar.php";
?>

<div class="content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between mb-4">
            <h2>Data Penggajian</h2>
            <a href="tambah.php" class="btn btn-primary">
                Tambah Penggajian
            </a>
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
                                <th class="text-nowrap">Gaji Pokok</th>
                                <th class="text-nowrap">Tunjangan</th>
                                <th class="text-nowrap">Potongan</th>
                                <th class="text-nowrap">Total</th>
                                <th width="140" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                                <tr>
                                    <td class="text-center fw-semibold"><?= $no++ ?></td>
                                    <td class="fw-medium"><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_jabatan']) ?></td>
                                    <td class="text-nowrap"><?= htmlspecialchars($row['bulan']) . " " . htmlspecialchars($row['tahun']) ?></td>
                                    <td class="text-nowrap">Rp <?= number_format($row['gaji_pokok'], 0, ",", ".") ?></td>
                                    <td class="text-nowrap">Rp <?= number_format($row['tunjangan'], 0, ",", ".") ?></td>
                                    <td class="text-nowrap">Rp <?= number_format($row['potongan'], 0, ",", ".") ?></td>
                                    <td class="text-nowrap fw-bold">Rp <?= number_format($row['total_gaji'], 0, ",", ".") ?></td>
                                    <td class="text-center text-nowrap">
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm px-2 py-1">
                                            Edit
                                        </a>
                                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm px-2 py-1" onclick="return confirm('Yakin hapus?')">
                                            Hapus
                                        </a>
                                    </td>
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