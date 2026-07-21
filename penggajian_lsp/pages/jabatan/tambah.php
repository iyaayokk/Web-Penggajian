<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include "../../config/koneksi.php";

if (isset($_POST['simpan'])) {
    $nama      = $_POST['nama_jabatan'];
    $gaji      = $_POST['gaji_pokok'];
    $tunjangan = $_POST['tunjangan'];

    mysqli_query($conn, "INSERT INTO jabatan (nama_jabatan, gaji_pokok, tunjangan) 
                         VALUES ('$nama', '$gaji', '$tunjangan')");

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
                <h5 class="mb-0">Tambah Jabatan</h5>
            </div>
            
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Jabatan</label>
                        <input 
                            type="text" 
                            name="nama_jabatan" 
                            class="form-control" 
                            placeholder="Masukkan nama jabatan..."
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gaji Pokok</label>
                        <input 
                            type="number" 
                            name="gaji_pokok" 
                            class="form-control" 
                            placeholder="Contoh: 5000000"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tunjangan</label>
                        <input 
                            type="number" 
                            name="tunjangan" 
                            class="form-control" 
                            placeholder="Contoh: 1000000"
                            required
                        >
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