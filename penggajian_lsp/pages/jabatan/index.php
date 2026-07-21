<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include "../../config/koneksi.php";

$cari = "";

if (isset($_GET['cari'])) {
    $cari = $_GET['cari'];
    $query = mysqli_query($conn, "SELECT * FROM jabatan 
                                  WHERE nama_jabatan LIKE '%$cari%' 
                                  ORDER BY id DESC");
} else {
    $query = mysqli_query($conn, "SELECT * FROM jabatan ORDER BY id DESC");
}

include "../../template/header.php";
include "../../template/navbar.php";
include "../../template/sidebar.php";
?>

<div class="content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Data Jabatan</h2>
            <a href="tambah.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Jabatan
            </a>
        </div>

        <form method="GET" class="mb-3">
            <div class="input-group">
                <input 
                    type="text" 
                    name="cari" 
                    class="form-control" 
                    placeholder="Cari Jabatan..." 
                    value="<?= htmlspecialchars($cari); ?>"
                >
                <button class="btn btn-success" type="submit">Cari</button>
            </div>
        </form>

        <div class="card shadow">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th width="50" class="text-center">No</th>
                                <th>Nama Jabatan</th>
                                <th class="text-nowrap">Gaji Pokok</th>
                                <th class="text-nowrap">Tunjangan</th>
                                <th width="160" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($query)) : 
                            ?>
                                <tr>
                                    <td class="text-center fw-semibold"><?= $no++; ?></td>
                                    <td class="fw-medium text-nowrap"><?= htmlspecialchars($row['nama_jabatan']); ?></td>
                                    <td class="text-nowrap">Rp <?= number_format($row['gaji_pokok'], 0, ',', '.'); ?></td>
                                    <td class="text-nowrap">Rp <?= number_format($row['tunjangan'], 0, ',', '.'); ?></td>
                                    <td class="text-center text-nowrap">
                                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm px-2 py-1">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a 
                                            href="hapus.php?id=<?= $row['id']; ?>" 
                                            class="btn btn-danger btn-sm px-2 py-1"
                                            onclick="return confirm('Yakin hapus data?')"
                                        >
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include "../../template/footer.php";
?>