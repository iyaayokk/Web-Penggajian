<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include "../../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT *
    FROM penggajian
    WHERE id = '$id'
"));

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

if (isset($_POST['update'])) {
    $pegawai_id = $_POST['pegawai_id'];

    $ambil = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT
            jabatan.gaji_pokok,
            jabatan.tunjangan
        FROM pegawai
        JOIN jabatan
            ON pegawai.jabatan_id = jabatan.id
        WHERE pegawai.id = '$pegawai_id'
    "));

    $gaji = $ambil['gaji_pokok'];
    $tunjangan = $ambil['tunjangan'];
    $potongan = $_POST['potongan'];

    $total = $gaji + $tunjangan - $potongan;

    mysqli_query($conn, "
        UPDATE penggajian SET
            pegawai_id = '$pegawai_id',
            bulan = '$_POST[bulan]',
            tahun = '$_POST[tahun]',
            gaji_pokok = '$gaji',
            tunjangan = '$tunjangan',
            potongan = '$potongan',
            total_gaji = '$total'
        WHERE id = '$id'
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
            <div class="card-header bg-warning">
                <h5>Edit Penggajian</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Pegawai</label>
                        <select name="pegawai_id" class="form-control">
                            <?php while ($p = mysqli_fetch_assoc($pegawai)) { ?>
                                <option 
                                    value="<?= $p['id'] ?>" 
                                    <?= ($data['pegawai_id'] == $p['id']) ? "selected" : "" ?>
                                >
                                    <?= $p['nama'] ?> - <?= $p['nama_jabatan'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Bulan</label>
                        <input type="text" name="bulan" class="form-control" value="<?= $data['bulan'] ?>">
                    </div>

                    <div class="mb-3">
                        <label>Tahun</label>
                        <input type="number" name="tahun" class="form-control" value="<?= $data['tahun'] ?>">
                    </div>

                    <div class="mb-3">
                        <label>Potongan</label>
                        <input type="number" name="potongan" class="form-control" value="<?= $data['potongan'] ?>">
                    </div>

                    <button type="submit" name="update" class="btn btn-warning">Update</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "../../template/footer.php"; ?>