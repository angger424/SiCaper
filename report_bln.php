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
          <script type="text/javascript">
            function printDiv(divId) {
              var printWindow = window.open('', '', 'height=600,width=800');
              var monthYear = "<?php echo isset($_POST['month_year']) ? date('F Y', strtotime($_POST['month_year'])) : ''; ?>"; // Mengambil bulan dan tahun
              var printContent = "<html><head><title>Cetak Laporan</title>";
              printContent += "<style>table { width: 100%; border-collapse: collapse; } table, th, td { border: 1px solid black; padding: 8px; text-align: left; } th { background-color: #f2f2f2; }</style></head>";
              printContent += "<body>";
              printContent += "<h4>Laporan bulan: " + monthYear + "</h4>"; // Menambahkan bulan dan tahun di atas konten
              printContent += document.getElementById(divId).innerHTML;
              printContent += "</body></html>";
              printWindow.document.write(printContent);
              printWindow.document.close();
              printWindow.focus();
              printWindow.print();
            }
          </script>


           <!-- Tambahkan CSS untuk menghilangkan tombol saat print -->
           <style>
            @media print {
              .no-print {
                display: none;
              }
            }
          </style>

          <!-- SETTING START-->
          <?php
          error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
          include "configuration/config_chmod.php";
          $halaman = "report_transaksi"; // halaman
          $dataapa = "Laporan Transaksi"; // data
          $chmod = $chmenu9; // Hak akses Menu
          $forwardpage = "report_transaksi"; // halaman
          ?>
          <!-- SETTING STOP -->

          <!-- FILTER TANGGAL -->
          <form method="post">
            <div class="input-group">
              <input type="month" name="month_year" class="form-control" required value="<?php echo isset($_POST['month_year']) ? $_POST['month_year'] : ''; ?>">
              <div class="input-group-btn">
                <button type="submit" class="btn btn-primary no-print">Filter</button>
              </div>
            </div>
          </form>

          <div class="box" id="tabel1">
            <div class="box-header">
              <h3 class="box-title">Data <?php echo $dataapa ?></h3>
            </div>

            <!-- /.box-header -->
            <div class="box-body table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Sisa Akhir Bulan Lalu</th>
                    <th>Diterima Bulan Ini</th>
                    <th>Dikeluarkan Bulan Ini</th>
                    <th>Sisa Akhir Bulan Ini</th>
                    <th>Kadaluwarsa</th>
                    <th>Harga Satuan</th>
                    <th>Total Nilai Barang</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $month_year = $_POST['month_year']; // Format: YYYY-MM
                    $start_date = $month_year . '-01';
                    $end_date = date("Y-m-t", strtotime($start_date)); // Ambil tanggal terakhir bulan tersebut

                    // Calculate previous month's start and end dates
                    $previous_month_start = date("Y-m-01", strtotime("-1 month", strtotime($start_date)));
                    $previous_month_end = date("Y-m-t", strtotime($previous_month_start));

                    // Query untuk mendapatkan semua barang dari transaksimasuk dan transaksikeluar
                    $sql_barang = "SELECT kode, nama, kategori, kadaluwarsa, harga 
                 FROM (
                   SELECT b.kode, b.nama, k.nama AS kategori, b.kadaluwarsa, b.harga
                   FROM transaksimasuk t
                   JOIN barang b ON t.kode = b.kode
                   JOIN kategori k ON b.kategori = k.kode
                   WHERE t.tglbeli BETWEEN '$previous_month_start' AND '$end_date'
                   UNION
                   SELECT b.kode, b.nama, k.nama AS kategori, b.kadaluwarsa, b.harga
                   FROM transaksikeluar t
                   JOIN barang b ON t.kode = b.kode
                   JOIN kategori k ON b.kategori = k.kode
                   WHERE t.tglkeluar BETWEEN '$previous_month_start' AND '$end_date'
                 ) AS all_transaksi
                 GROUP BY kode";
                    $result_barang = mysqli_query($conn, $sql_barang);

                    if (!$result_barang) {
                      die('Query Error: ' . mysqli_error($conn));
                    }

                    $no = 1;
                    while ($row_barang = mysqli_fetch_assoc($result_barang)) {
                      $kode_barang = $row_barang['kode'];

                      // Dapatkan sisa akhir bulan lalu dari bulan sebelumnya
                      $sql_sisa_lalu = "SELECT IFNULL(SUM(jumlah), 0) AS sisa_lalu
                      FROM transaksimasuk
                      WHERE kode = '$kode_barang' AND tglbeli <= '$previous_month_end'";
                      $result_sisa_lalu = mysqli_query($conn, $sql_sisa_lalu);

                      if (!$result_sisa_lalu) {
                        echo "Error fetching sisa_lalu for $kode_barang: " . mysqli_error($conn);
                        continue;
                      }

                      $sisa_lalu = mysqli_fetch_assoc($result_sisa_lalu)['sisa_lalu'];

                      // Dapatkan diterima bulan ini dari transaksimasuk
                      $sql_diterima = "SELECT IFNULL(SUM(jumlah), 0) AS diterima
                     FROM transaksimasuk
                     WHERE kode = '$kode_barang' AND tglbeli BETWEEN '$start_date' AND '$end_date'";
                      $result_diterima = mysqli_query($conn, $sql_diterima);

                      if (!$result_diterima) {
                        echo "Error fetching diterima for $kode_barang: " . mysqli_error($conn);
                        continue;
                      }

                      $diterima = mysqli_fetch_assoc($result_diterima)['diterima'];

                      // Dapatkan dikeluarkan bulan ini dari transaksikeluar
                      $sql_dikeluarkan = "SELECT IFNULL(SUM(jumlah), 0) AS dikeluarkan
                        FROM transaksikeluar
                        WHERE kode = '$kode_barang' AND tglkeluar BETWEEN '$start_date' AND '$end_date'";
                      $result_dikeluarkan = mysqli_query($conn, $sql_dikeluarkan);

                      if (!$result_dikeluarkan) {
                        echo "Error fetching dikeluarkan for $kode_barang: " . mysqli_error($conn);
                        continue;
                      }

                      $dikeluarkan = mysqli_fetch_assoc($result_dikeluarkan)['dikeluarkan'];

                      // Hitung sisa akhir bulan ini
                      $sisa_akhir = $sisa_lalu + $diterima - $dikeluarkan;

                      // Hitung total nilai barang
                      $total_nilai_barang = $sisa_akhir * $row_barang['harga'];

                      echo "<tr>";
                      echo "<td>" . $no++ . "</td>";
                      echo "<td>" . $row_barang['kode'] . "</td>";
                      echo "<td>" . $row_barang['nama'] . "</td>";
                      echo "<td>" . $row_barang['kategori'] . "</td>";
                      echo "<td>" . $sisa_lalu . "</td>";
                      echo "<td>" . $diterima . "</td>";
                      echo "<td>" . $dikeluarkan . "</td>";
                      echo "<td>" . $sisa_akhir . "</td>";
                      echo "<td>" . $row_barang['kadaluwarsa'] . "</td>";
                      echo "<td>" . $row_barang['harga'] . "</td>";
                      echo "<td>" . $total_nilai_barang . "</td>";
                      echo "</tr>";
                    }
                  }
                  ?>
                </tbody>
              </table>
              <!-- Tombol cetak dengan class "no-print" -->
            </div>
            <!-- /.box-body -->
          </div>
          <button class="btn btn-primary no-print" onclick="printDiv('tabel1')">Cetak Laporan</button>
        </div>
        <!-- ./col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php footer(); ?>
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->
<script src="dist/plugins/jQuery/jquery-2.2.3.min.js"></script>
<script src="https://code.jquery.com/ui/1.11.4/jquery-ui.min.js"></script>
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<script src="dist/bootstrap/js/bootstrap.min.js"></script>
<script src="dist/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="dist/plugins/datatables/dataTables.bootstrap.min.js"></script>
<script src="dist/plugins/slimScroll/jquery.slimscroll.min.js"></script>
<script src="dist/plugins/fastclick/fastclick.js"></script>
<script src="dist/js/app.min.js"></script>
<script src="dist/js/demo.js"></script>
</body>

</html>