<?php
// Mengimpor file koneksi
include 'configuration/config_connect.php';

// Mendapatkan parameter dari URL
$month_year = isset($_GET['month_year']) ? $_GET['month_year'] : '';

// Validasi parameter month_year
if (empty($month_year)) {
    die("Parameter month_year tidak boleh kosong.");
}

// Format: YYYY-MM
$start_date = $month_year . '-01';
$end_date = date("Y-m-t", strtotime($start_date));

// Membuat nama file
$nama_file = "report_" . $month_year . ".xls";

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=$nama_file");

// Membuat koneksi ke database
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Cek koneksi
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Query untuk mengambil data sesuai month_year
$sql = "
    SELECT b.kode, b.nama, k.nama AS kategori, b.kadaluwarsa, b.harga,
           IFNULL(SUM(ti.jumlah), 0) AS diterima,
           IFNULL(SUM(to.jumlah), 0) AS dikeluarkan
    FROM barang b
    LEFT JOIN transaksimasuk ti ON b.kode = ti.kode AND ti.tglbeli BETWEEN '$start_date' AND '$end_date'
    LEFT JOIN transaksikeluar to ON b.kode = to.kode AND to.tglkeluar BETWEEN '$start_date' AND '$end_date'
    GROUP BY b.kode
";

$result = mysqli_query($conn, $sql);

// Memastikan query berhasil
if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}

// Menghasilkan file Excel
echo "<table border='1'>";
echo "<tr>
        <th>Kode</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Kadaluwarsa</th>
        <th>Harga</th>
        <th>Diterima</th>
        <th>Dikeluarkan</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['kode']}</td>
            <td>{$row['nama']}</td>
            <td>{$row['kategori']}</td>
            <td>{$row['kadaluwarsa']}</td>
            <td>{$row['harga']}</td>
            <td>{$row['diterima']}</td>
            <td>{$row['dikeluarkan']}</td>
          </tr>";
}

echo "</table>";

// Menutup koneksi
mysqli_close($conn);
?>
