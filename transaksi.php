
<?php

class Transaksi {

    private $koneksi;

    // Constructor
    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }

    // Method untuk menyimpan transaksi
    public function simpan($jenis, $nominal, $keterangan, $tanggal) {

        // Validasi data kosong
        if (empty($jenis) || $nominal === "" ||
            empty($keterangan) || empty($tanggal)) {
            return "Semua data wajib diisi!";
        }

        // Validasi nominal
        if (!is_numeric($nominal) || $nominal <= 0) {
            return "Nominal harus lebih dari nol!";
        }

        // Memeriksa jenis transaksi
        switch ($jenis) {
            case "Pemasukan":
                $jenis = "Pemasukan";
                break;

            case "Pengeluaran":
                $jenis = "Pengeluaran";
                break;

            default:
                return "Jenis transaksi tidak valid!";
        }

        // Menyimpan data ke database
        $sql = "INSERT INTO transaksi
                (jenis, nominal, keterangan, tanggal)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->koneksi, $sql);

        if (!$stmt) {
            return "Persiapan penyimpanan gagal!";
        }

        mysqli_stmt_bind_param(
            $stmt,
            "sdss",
            $jenis,
            $nominal,
            $keterangan,
            $tanggal
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return "Transaksi berhasil disimpan!";
        } else {
            mysqli_stmt_close($stmt);
            return "Transaksi gagal disimpan!";
        }
    }

    // Method mengambil semua transaksi
    public function ambilSemua() {

        $sql = "SELECT * FROM transaksi ORDER BY id DESC";

        $hasil = mysqli_query($this->koneksi, $sql);

        return $hasil;
    }

    // Method menghitung total transaksi
    public function hitungTotal($jenis) {

        $sql = "SELECT SUM(nominal) AS total
                FROM transaksi
                WHERE jenis = ?";

        $stmt = mysqli_prepare($this->koneksi, $sql);

        if (!$stmt) {
            return 0;
        }

        mysqli_stmt_bind_param($stmt, "s", $jenis);

        mysqli_stmt_execute($stmt);

        mysqli_stmt_bind_result($stmt, $total);

        mysqli_stmt_fetch($stmt);

        mysqli_stmt_close($stmt);

        return $total ?? 0;
    }

}

?>


