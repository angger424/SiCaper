<!DOCTYPE html>
<html>
<?php
include "configuration/config_etc.php";
include "configuration/config_include.php";
include "configuration/config_alltotal.php";
etc();
encryption();
session();
connect();
head();
body();
timing();
pagination();
?>

<?php
if (!login_check()) {
?>
  <meta http-equiv="refresh" content="0; url=logout" />
<?php
  exit(0);
}
?>
<div class="wrapper">
  <?php
  theader();
  menu();
  ?>
  <div class="content-wrapper">
    <section class="content-header">
    </section>
    <section class="content">
      <div class="row">
        <div class="col-lg-12">
          <!-- SETTING START-->

          <?php
          error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
          include "configuration/config_chmod.php";
          $halaman = "report_trxbeli"; // halaman
          $dataapa = "Laporan Transaksi Masuk"; // data
          $tabeldatabase = "beli"; // tabel database
          $chmod = $chmenu9; // Hak akses Menu
          $forward = mysqli_real_escape_string($conn, $tabeldatabase); // tabel database
          $forwardpage = mysqli_real_escape_string($conn, $halaman); // halaman
          $search = $_POST['search'];
          ?>

          <!-- SETTING STOP -->

          <!-- Mulai Kode SQL -->
          <?php
          // Connect to database
          $conn = new mysqli('host', 'username', 'password', 'database');
          
          // Prepare SQL statement
          $sql = "SELECT 
              b.kode AS Kode,
              b.nama AS Nama,
              k.nama AS Kategori,
              IFNULL(l.sisa_akhir_lalu, 0) AS `SISA AKHIR BULAN LALU`,
              IFNULL(tmasuk.jumlah_diterima, 0) AS `DITERIMA BULAN INI`,
              IFNULL(tkeluar.jumlah_dikeluarkan, 0) AS `DIKELUARKAN BULAN INI`,
              IFNULL(p.penyesuaian, 0) AS `PENYESUAIAN`,
              (IFNULL(l.sisa_akhir_lalu, 0) + IFNULL(tmasuk.jumlah_diterima, 0) - IFNULL(tkeluar.jumlah_dikeluarkan, 0) + IFNULL(p.penyesuaian, 0)) AS `SISA AKHIR BULAN (N)`,
              b.kadaluarsa AS `BATAS KADALUARSA`,
              b.harga AS `HARGA SATUAN`,
              (b.harga * (IFNULL(l.sisa_akhir_lalu, 0) + IFNULL(tmasuk.jumlah_diterima, 0) - IFNULL(tkeluar.jumlah_dikeluarkan, 0) + IFNULL(p.penyesuaian, 0))) AS `TOTAL NILAI BARANG`
          FROM barang b
          LEFT JOIN kategori k ON b.kategori_id = k.id
          LEFT JOIN (SELECT kode, SUM(jumlah) AS jumlah_diterima FROM transaksimasuk WHERE MONTH(tanggal) = ? GROUP BY kode) tmasuk ON b.kode = tmasuk.kode
          LEFT JOIN (SELECT kode, SUM(jumlah) AS jumlah_dikeluarkan FROM transaksikeluar WHERE MONTH(tanggal) = ? GROUP BY kode) tkeluar ON b.kode = tkeluar.kode
          LEFT JOIN (SELECT kode, SUM(jumlah) AS penyesuaian FROM penyesuaian WHERE MONTH(tanggal) = ? GROUP BY kode) p ON b.kode = p.kode
          LEFT JOIN (SELECT kode, sisa_akhir AS sisa_akhir_lalu FROM laporan_bulanan WHERE bulan = ?) l ON b.kode = l.kode
          ORDER BY b.kode";
          
          $stmt = $conn->prepare($sql);
          $bulan = 9; // Contoh: September
          $bulan_lalu = 8; // Agustus
          $stmt->bind_param("iiii", $bulan, $bulan, $bulan, $bulan_lalu);
          $stmt->execute();
          $result = $stmt->get_result();

          // Generate the HTML table
          echo "<table class='table table-hover'>";
          echo "<thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>SISA AKHIR BULAN LALU</th><th>DITERIMA BULAN INI</th><th>DIKELUARKAN BULAN INI</th><th>PENYESUAIAN</th><th>SISA AKHIR BULAN (N)</th><th>BATAS KADALUARSA</th><th>HARGA SATUAN</th><th>TOTAL NILAI BARANG</th></tr></thead>";
          echo "<tbody>";

          while ($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . $row['Kode'] . "</td>";
              echo "<td>" . $row['Nama'] . "</td>";
              echo "<td>" . $row['Kategori'] . "</td>";
              echo "<td>" . $row['SISA AKHIR BULAN LALU'] . "</td>";
              echo "<td>" . $row['DITERIMA BULAN INI'] . "</td>";
              echo "<td>" . $row['DIKELUARKAN BULAN INI'] . "</td>";
              echo "<td>" . $row['PENYESUAIAN'] . "</td>";
              echo "<td>" . $row['SISA AKHIR BULAN (N)'] . "</td>";
              echo "<td>" . $row['BATAS KADALUARSA'] . "</td>";
              echo "<td>" . $row['HARGA SATUAN'] . "</td>";
              echo "<td>" . $row['TOTAL NILAI BARANG'] . "</td>";
              echo "</tr>";
          }

          echo "</tbody></table>";

          // Close the connection
          $conn->close();
          ?>

          <!-- Akhir Kode SQL -->

        </div>
      </div>
    </section>
  </div>
</div>
</html>
