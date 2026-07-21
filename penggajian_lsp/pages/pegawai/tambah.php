<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include "../../config/koneksi.php";

$jabatan = mysqli_query($conn, "SELECT * FROM jabatan");

if (isset($_POST['simpan'])) {
    $nip        = $_POST['nip'];
    $nama       = $_POST['nama'];
    $jk         = $_POST['jenis_kelamin'];
    $alamat     = $_POST['alamat'];
    $hp         = $_POST['no_hp'];
    $jabatan_id = $_POST['jabatan_id'];

    mysqli_query($conn, "INSERT INTO pegawai (nip, nama, jenis_kelamin, alamat, no_hp, jabatan_id) 
                         VALUES ('$nip', '$nama', '$jk', '$alamat', '$hp', '$jabatan_id')");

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
                <h5 class="mb-0">Tambah Pegawai</h5>
            </div>

            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">NIP</label>
                        <input 
                            type="text" 
                            name="nip" 
                            class="form-control" 
                            placeholder="Masukkan NIP..."
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input 
                            type="text" 
                            name="nama" 
                            class="form-control" 
                            placeholder="Masukkan nama lengkap..."
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea 
                            name="alamat" 
                            class="form-control" 
                            rows="3" 
                            placeholder="Masukkan alamat lengkap..."
                            required
                        ></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input 
                            type="text" 
                            name="no_hp" 
                            class="form-control" 
                            placeholder="Contoh: 081234567890"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jabatan</label>
                        <select name="jabatan_id" class="form-select" required>
                            <option value="">-- Pilih Jabatan --</option>
                            <?php while ($j = mysqli_fetch_assoc($jabatan)) : ?>
                                <option value="<?= $j['id']; ?>">
                                    <?= htmlspecialchars($j['nama_jabatan']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mt-4">
                        <button type="submit" name="simpan" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan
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