

<?php

require_once "koneksi.php";
require_once "transaksi.php";

$transaksi = new Transaksi($koneksi);

$daftarTransaksi = $transaksi->ambilSemua();

$totalPemasukan = $transaksi->hitungTotal("Pemasukan");
$totalPengeluaran = $transaksi->hitungTotal("Pengeluaran");

$saldo = $totalPemasukan - $totalPengeluaran;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Aplikasi Keuanganku</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS buatan sendiri -->
    <link rel="stylesheet" href="style.css">
  </head>
<body class="bg-light">

<div class="container py-5">

    <h2 class="fw-bold mb-1">Aplikasi Keuanganku</h2>
    <p class="text-muted mb-4">Catat dan pantau keuangan pribadimu.</p>

    <h5 class="mb-3">Ringkasan Keuangan</h5>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pemasukan</p>
                    <h4 class="text-success fw-bold">
                        Rp <?= number_format($totalPemasukan, 0, ',', '.') ?>
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pengeluaran</p>
                    <h4 class="text-danger fw-bold">
                        Rp <?= number_format($totalPengeluaran, 0, ',', '.') ?>
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Saldo Akhir</p>
                    <h4 class="fw-bold text-primary">
                        Rp <?= number_format($saldo, 0, ',', '.') ?>
                    </h4>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="mb-3">Tambah Transaksi</h5>

            <form action="proses.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Jenis Transaksi</label>
                    <select name="jenis" class="form-select" required>
                        <option value="">Pilih Jenis</option>
                        <option value="Pemasukan">Pemasukan</option>
                        <option value="Pengeluaran">Pengeluaran</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nominal</label>
                    <input type="number" name="nominal"
                           class="form-control" min="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal"
                           class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Transaksi
                </button>

            </form>

        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h5 class="mb-3">Daftar Transaksi</h5>

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Jenis</th>
                            <th>Nominal</th>
                            <th>Keterangan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    
<tbody>

    <?php
    $no = 1;

    if (mysqli_num_rows($daftarTransaksi) > 0) {

        while ($data = mysqli_fetch_assoc($daftarTransaksi)) {
    ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($data['jenis']) ?></td>
            <td>Rp <?= number_format($data['nominal'], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($data['keterangan']) ?></td>
            <td><?= htmlspecialchars($data['tanggal']) ?></td>
        </tr>

    <?php
        }

    } else {
    ?>

        <tr>
            <td colspan="5" class="text-center">
                Belum ada transaksi.
            </td>
        </tr>

    <?php } ?>

</tbody>


                </table>

            </div>

        </div>
    </div>

</div>

</body>
</html>
