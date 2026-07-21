<?php
include "../../config/koneksi.php";

$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];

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
    WHERE penggajian.bulan = '$bulan'
      AND penggajian.tahun = '$tahun'
    ORDER BY penggajian.id DESC
");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Cetak Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body onload="window.print()">

    <div class="container mt-4">
        <h3 align="center">Laporan Penggajian</h3>
        <p align="center"><?= $bulan ?> <?= $tahun ?></p>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Total Gaji</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($r = mysqli_fetch_assoc($query)) {
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $r['nama'] ?></td>
                        <td><?= $r['nama_jabatan'] ?></td>
                        <td>Rp <?= number_format($r['total_gaji'], 0, ",", ".") ?></td>
                        <td><?= $r['tanggal'] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <br><br>

        <div align="right">
            <p>Jakarta, <?= date("d-m-Y") ?></p>
            <br><br><br>
            <b>Administrator</b>
        </div>
    </div>

</body>

</html>