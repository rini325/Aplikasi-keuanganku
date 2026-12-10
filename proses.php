
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "koneksi.php";
require_once "transaksi.php";

// Memeriksa apakah form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Membuat object
    $transaksi = new Transaksi($koneksi);

    // Mengambil data dari form
    $jenis = $_POST["jenis"] ?? "";
    $nominal = $_POST["nominal"] ?? "";
    $keterangan = trim($_POST["keterangan"] ?? "");
    $tanggal = $_POST["tanggal"] ?? "";
    // Memanggil method simpan
    $hasil = $transaksi->simpan(
        $jenis,
        $nominal,
        $keterangan,
        $tanggal
    );

    if ($hasil == "Transaksi berhasil disimpan!") {
    header("Location: index.php");
    exit;
} else {
    echo $hasil;
}

} else {
    echo "Tidak ada data yang dikirim.";
}

?>
