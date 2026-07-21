<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include "../../config/koneksi.php";

$id = $_GET['id'];

$pegawai = mysqli_query($conn, "SELECT * FROM pegawai WHERE id='$id'");
$data    = mysqli_fetch_assoc($pegawai);

$jabatan = mysqli_query($conn, "SELECT * FROM jabatan");

if (isset($_POST['update'])) {
    $nip        = $_POST['nip'];
    $nama       = $_POST['nama'];
    $jk         = $_POST['jenis_kelamin'];
    $alamat     = $_POST['alamat'];
    $hp         = $_POST['no_hp'];
    $jabatan_id = $_POST['jabatan_id'];

    mysqli_query($conn, "UPDATE pegawai SET
        nip           = '$nip',
        nama          = '$nama',
        jenis_kelamin = '$jk',
        alamat        = '$alamat',
        no_hp         = '$hp',
        jabatan_id    = '$jabatan_id'
        WHERE id      = '$id'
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
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0">Edit Pegawai</h5>
            </div>

            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">NIP</label>
                        <input 
                            type="text" 
                            name="nip" 
                            class="form-control" 
                            value="<?= htmlspecialchars($data['nip']); ?>" 
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input 
                            type="text" 
                            name="nama" 
                            class="form-control" 
                            value="<?= htmlspecialchars($data['nama']); ?>" 
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="L" <?= ($data['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="P" <?= ($data['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea 
                            name="alamat" 
                            class="form-control" 
                            rows="3" 
                            required
                        ><?= htmlspecialchars($data['alamat']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input 
                            type="text" 
                            name="no_hp" 
                            class="form-control" 
                            value="<?= htmlspecialchars($data['no_hp']); ?>" 
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jabatan</label>
                        <select name="jabatan_id" class="form-select" required>
                            <?php while ($j = mysqli_fetch_assoc($jabatan)) : ?>
                                <option 
                                    value="<?= $j['id']; ?>" 
                                    <?= ($data['jabatan_id'] == $j['id']) ? 'selected' : ''; ?>
                                >
                                    <?= htmlspecialchars($j['nama_jabatan']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mt-4">
                        <button type="submit" name="update" class="btn btn-warning text-white">
                            <i class="bi bi-pencil-square"></i> Update
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include "../../template/footer.php";
?>