<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include "../../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM jabatan WHERE id='$id'");
$row  = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $nama      = $_POST['nama_jabatan'];
    $gaji      = $_POST['gaji_pokok'];
    $tunjangan = $_POST['tunjangan'];

    mysqli_query($conn, "UPDATE jabatan SET 
        nama_jabatan = '$nama',
        gaji_pokok   = '$gaji',
        tunjangan    = '$tunjangan'
        WHERE id     = '$id'");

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
                <h5 class="mb-0">Edit Jabatan</h5>
            </div>

            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Jabatan</label>
                        <input 
                            type="text" 
                            name="nama_jabatan" 
                            class="form-control" 
                            value="<?= htmlspecialchars($row['nama_jabatan']); ?>" 
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gaji Pokok</label>
                        <input 
                            type="number" 
                            name="gaji_pokok" 
                            class="form-control" 
                            value="<?= htmlspecialchars($row['gaji_pokok']); ?>" 
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tunjangan</label>
                        <input 
                            type="number" 
                            name="tunjangan" 
                            class="form-control" 
                            value="<?= htmlspecialchars($row['tunjangan']); ?>" 
                            required
                        >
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