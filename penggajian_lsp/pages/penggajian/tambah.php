<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include "../../config/koneksi.php";

$pegawai = mysqli_query($conn, "
    SELECT
        pegawai.*,
        jabatan.nama_jabatan,
        jabatan.gaji_pokok,
        jabatan.tunjangan
    FROM pegawai
    JOIN jabatan
        ON pegawai.jabatan_id = jabatan.id
");

if (isset($_POST['simpan'])) {
    $id = $_POST['pegawai_id'];

    $data = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT
            pegawai.*,
            jabatan.gaji_pokok,
            jabatan.tunjangan
        FROM pegawai
        JOIN jabatan
            ON pegawai.jabatan_id = jabatan.id
        WHERE pegawai.id = '$id'
    "));

    $gaji = $data['gaji_pokok'];
    $tunjangan = $data['tunjangan'];
    $potongan = $_POST['potongan'];
    $total = $gaji + $tunjangan - $potongan;

    mysqli_query($conn, "
        INSERT INTO penggajian (
            pegawai_id,
            bulan,
            tahun,
            gaji_pokok,
            tunjangan,
            potongan,
            total_gaji,
            tanggal
        ) VALUES (
            '$id',
            '$_POST[bulan]',
            '$_POST[tahun]',
            '$gaji',
            '$tunjangan',
            '$potongan',
            '$total',
            CURDATE()
        )
    ");

    header("Location: index.php");
    exit;
}

include "../../template/header.php";
include "../../template/navbar.php";
include "../../template/sidebar.php";
?>

<div class="content">
    <div class="container-fluid">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                Tambah Penggajian
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Pegawai</label>
                        <select name="pegawai_id" class="form-control" required>
                            <option value="">Pilih Pegawai</option>
                            <?php while ($p = mysqli_fetch_assoc($pegawai)) { ?>
                                <option value="<?= $p['id'] ?>">
                                    <?= $p['nama'] ?> - <?= $p['nama_jabatan'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Bulan</label>
                        <select name="bulan" class="form-control">
                            <?php
                            $bulan = [
                                "Januari", "Februari", "Maret", "April", "Mei", "Juni",
                                "Juli", "Agustus", "September", "Oktober", "November", "Desember"
                            ];

                            foreach ($bulan as $b) {
                                echo "<option>$b</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Tahun</label>
                        <input type="number" name="tahun" class="form-control" value="<?= date('Y') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Potongan</label>
                        <input type="number" name="potongan" class="form-control" value="0">
                    </div>

                    <button class="btn btn-primary" name="simpan">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "../../template/footer.php"; ?>