<?php include 'config_connect.php';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$nota = isset($_GET['nota']) ? $_GET['nota'] : '';
$forward = $_GET['forward'];
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';
$trx = isset($_GET['trx']) ? $_GET['trx'] : '';

// Membuat nama file berdasarkan nilai nota dan transaksi
if ($trx == '1') {
  $tabeldatabase = "transaksikeluar";
  $nama_file = "sbkk_nota_" . $nota . ".xls";
} else if ($trx == '2') {
  $tabeldatabase = "transaksimasuk";
  $nama_file = "transaksimasuk_nota_" . $nota . ".xls";
} else {
  die("Invalid trx parameter");
}

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=$nama_file");


// Mendapatkan parameter 'nota' dari URL

$conn = mysqli_connect($servername, $username, $password,$dbname);


// Cek koneksi
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

?>
<?php if($forward == 'bayar'){ ?>
      <table class="table">
                                        <thead>
                                            <tr>
                                              <th>No</th>
                                              <th>No Nota</th>
                                              <th>Tanggal</th>
                                              <th>Jumlah Item</th>
                                              <th>Total Pembayaran</th>
                                              <th>Uang Bayar</th>
                                              <th>Uang Kembali</th>
                                              <th>Cc</th>
                                            </tr>
                                        </thead>
										  <?php
	error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
					$query1="SELECT * FROM  $forward where nota like '%$search%' or tglbayar like '%$search%' or kasir like '%$search%' order by no ";
				$hasil = mysqli_query($conn,$query1);
				$no = 1;
				while ($fill = mysqli_fetch_assoc($hasil)){
					?>
                     <tbody>
<tr>
  <td><?php echo ++$no_urut;?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['nota']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['tglbayar']); ?></td>
  <?php
$nota = $fill['nota'];
$sqle="SELECT COUNT( nota ) AS data FROM transaksikeluar WHERE nota ='$nota'";
$hasile=mysqli_query($conn,$sqle);
$rowa=mysqli_fetch_assoc($hasile);
$jumlahbayar=$rowa['data'];
   ?>
  <td><?php  echo mysqli_real_escape_string($conn, $jumlahbayar); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['total']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['bayar']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['kembali']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['kasir']); ?></td>
					  </tr><?php
					;
				}

				?>
                  </tbody></table>
<?php } ?>


<?php if ($forward == 'barang') {
    // Initialize row number
    $no_urut = 0;

    // Set headers for Excel
    header("Content-type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=barang.xls");

    echo '<table border="1">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok Terjual</th>
                    <th>Stok Terbeli</th>
                    <th>Stok Tersedia</th>
                </tr>
            </thead>
            <tbody>';

    // Prepare and execute SQL query
    $query1 = "SELECT barang.kode AS kode, barang.nama AS nama, terjual, terbeli, sisa, kategori.nama AS kategori 
               FROM $forward 
               INNER JOIN kategori ON kategori.kode = barang.kategori 
               WHERE barang.kode LIKE ? OR barang.nama LIKE ? OR kategori.nama LIKE ? 
               ORDER BY barang.no";
    $stmt = $conn->prepare($query1);
    $search_like = "%$search%";
    $stmt->bind_param("sss", $search_like, $search_like, $search_like);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($fill = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . ++$no_urut . "</td>
                <td>" . htmlspecialchars($fill['kode']) . "</td>
                <td>" . htmlspecialchars($fill['nama']) . "</td>
                <td>" . htmlspecialchars($fill['kategori']) . "</td>
                <td>" . htmlspecialchars($fill['terjual']) . "</td>
                <td>" . htmlspecialchars($fill['terbeli']) . "</td>
                <td>" . htmlspecialchars($fill['sisa']) . "</td>
              </tr>";
    }

    echo '</tbody></table>';
}
?>


<?php if($forward == 'beli') { ?>
      <table class="table">
                                        <thead>
                                            <tr>
                                              <th>No</th>
                                              <th>No Nota</th>
                                              <th>Tanggal</th>
                                              <th>Jumlah Item</th>
                                              <th>Total Pembayaran</th>
                                              <th>Supplier</th>
                                              <th>Cc</th>
                                            </tr>
                                        </thead>
										  <?php
	error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
  $query1="SELECT *, supplier.nama as supplier FROM  beli inner join supplier on supplier.kode = beli.supplier where nota like '%$search%' or tglbeli like '%$search%' or supplier.nama like '%$search%' order by beli.no desc";
				$hasil = mysqli_query($conn,$query1);
				$no = 1;
				while ($fill = mysqli_fetch_assoc($hasil)){
					?>
                     <tbody>

                     
<tr>
  <td><?php echo ++$no_urut;?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['nota']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['tglbeli']); ?></td>
  <?php
$nota = $fill['nota'];
$sqle="SELECT COUNT( nota ) AS data FROM transaksimasuk WHERE nota ='$nota'";
$hasile=mysqli_query($conn,$sqle);
$rowa=mysqli_fetch_assoc($hasile);
$jumlahbeli=$rowa['data'];
   ?>
  <td><?php  echo mysqli_real_escape_string($conn, $jumlahbeli); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['total']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['supplier']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['kasir']); ?></td>
					  </tr><?php
					;
				}

				?>
                  </tbody></table>
<?php } ?>

<?php 
if ($forward == 'stokdetail') {
  $query = "SELECT 
      $tabeldatabase.no, 
      $tabeldatabase.nota, 
      $tabeldatabase.kode, 
      barang.nama AS nama_barang, 
      barang.kadaluwarsa, 
      kategori.nama AS nama_kategori, 
      dana.nama AS nama_dana, 
      $tabeldatabase.harga, 
      $tabeldatabase.jumlah, 
      $tabeldatabase.harga * $tabeldatabase.jumlah AS hargaakhir 
  FROM 
      $tabeldatabase 
  LEFT JOIN 
      barang ON $tabeldatabase.kode = barang.kode 
  LEFT JOIN 
      kategori ON barang.kategori = kategori.kode 
  LEFT JOIN 
      dana ON barang.dana = dana.kode 
  WHERE 
      $tabeldatabase.nota = '$nota' 
  ORDER BY 
      $tabeldatabase.no DESC";

  $result = $conn->query($query);

  if ($result && $result->num_rows > 0) {
      echo '<table border="1">';
      echo '<thead>';
      echo '<tr>';
      echo '<th>No</th>';
      echo '<th>Nota</th>';
      echo '<th>Kode Barang</th>';
      echo '<th>Nama Barang</th>';
      echo '<th>Kadaluwarsa</th>';
      echo '<th>Kategori</th>';
      echo '<th>Sumber Dana</th>';
      echo '<th>Harga Satuan</th>';
      echo '<th>Jumlah</th>';
      echo '<th>Harga Akhir</th>';
      echo '</tr>';
      echo '</thead>';
      echo '<tbody>';

      $no = 1;
      while ($row = $result->fetch_assoc()) {
          echo '<tr>';
          echo '<td>' . $no++ . '</td>';
          echo '<td>' . htmlspecialchars($row['nota']) . '</td>';
          echo '<td>' . htmlspecialchars($row['kode']) . '</td>';
          echo '<td>' . htmlspecialchars($row['nama_barang']) . '</td>';
          echo '<td>' . htmlspecialchars($row['kadaluwarsa']) . '</td>';
          echo '<td>' . htmlspecialchars($row['nama_kategori']) . '</td>';
          echo '<td>' . htmlspecialchars($row['nama_dana']) . '</td>';
          echo '<td>' . number_format($row['harga'], 2, ',', '.') . '</td>';
          echo '<td>' . htmlspecialchars($row['jumlah']) . '</td>';
          echo '<td>' . number_format($row['hargaakhir'], 2, ',', '.') . '</td>';
          echo '</tr>';
      }
      echo '</tbody>';
      echo '</table>';
  } else {
      echo 'No data found';
  }
}

$conn->close();
?>


<?php if($forward == 'revenue'){

  $forward = 'bayar';
  $bulan = $_GET['bulan'];
  $tahun = $_GET['tahun'];

  ?>

      <table class="table">
                                        <thead>
                                            <tr>
                                              <th>No</th>
                                              <th>No Nota</th>
                                              <th>Tanggal</th>
                                              <th>Jumlah Item</th>
                                              <th>Total Pembayaran</th>
                                              <th>Uang Bayar</th>
                                              <th>Uang Kembali</th>
                                              <th>Cc</th>
                                            </tr>
                                        </thead>
										  <?php
	error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
if($tahun == null || $tahun == ""){
  $query1="SELECT * FROM  $forward where nota IN (SELECT nota FROM transaksikeluar) order by no ";
}else{
  $query1="SELECT * FROM  $forward where nota IN (SELECT nota FROM transaksikeluar) and tglbayar like '$tahun-$bulan-%' order by no ";
}
				$hasil = mysqli_query($conn,$query1);
				$no = 1;
				while ($fill = mysqli_fetch_assoc($hasil)){
					?>
                     <tbody>
<tr>
  <td><?php echo ++$no_urut;?></td>
  <td><?php  echo mysqli_real_escape_string($conn , $fill['nota']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn , $fill['tglbayar']); ?></td>
  <?php
$nota = $fill['nota'];
$sqle="SELECT COUNT( nota ) AS data FROM transaksikeluar WHERE nota ='$nota'";
$hasile=mysqli_query($conn,$sqle);
$rowa=mysqli_fetch_assoc($hasile);
$jumlahbayar=$rowa['data'];
   ?>
  <td><?php  echo mysqli_real_escape_string($conn, $jumlahbayar); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['total']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['bayar']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['kembali']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['kasir']); ?></td>
  <td>
					  </tr><?php
					;
				}

				?>
                  </tbody></table>
<?php } ?>


<?php if($forward == 'income'){

  $forward = 'bayar';
  $bulan = $_GET['bulan'];
  $tahun = $_GET['tahun'];

  ?>

      <table class="table">
                                        <thead>
                                            <tr>
                                              <th>No</th>
                                              <th>No Nota</th>
                                              <th>Tanggal</th>
                                              <th>Jumlah Item</th>
                                              <th>Total Masuk</th>
                                              <th>Total Keluar</th>
                                              <th>Income</th>
                                              <th>Cc</th>
                                            </tr>
                                        </thead>
										  <?php
	error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
if($tahun == null || $tahun == ""){
  $query1="SELECT * FROM  $forward where nota IN (SELECT nota FROM transaksikeluar) order by no ";
}else{
  $query1="SELECT * FROM  $forward where nota IN (SELECT nota FROM transaksikeluar) and tglbayar like '$tahun-$bulan-%' order by no ";
}
				$hasil = mysqli_query($conn,$query1);
				$no = 1;
				while ($fill = mysqli_fetch_assoc($hasil)){
					?>
                     <tbody>
<tr>
  <td><?php echo ++$no_urut;?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['nota']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['tglbayar']); ?></td>
  <?php
$nota = $fill['nota'];
$sqle="SELECT COUNT( nota ) AS data FROM transaksikeluar WHERE nota ='$nota'";
$hasile=mysqli_query($conn,$sqle);
$rowa=mysqli_fetch_assoc($hasile);
$jumlahbayar=$rowa['data'];
   ?>
  <td><?php  echo mysqli_real_escape_string($conn, $jumlahbayar); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['total']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['keluar']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['total']-$fill['keluar']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['kasir']); ?></td>
  <td>
					  </tr><?php
					;
				}

				?>
                  </tbody></table>
<?php } ?>


<?php if($forward == 'operasional'){ ?>

      <table class="table">
                                        <thead>
                                            <tr>
                                              <th>No</th>
                                              <th>Kode</th>
                                              <th>Nama</th>
                                              <th>Tanggal</th>
                                              <th>Biaya</th>
                                              <th>Keterangan</th>
                                              <th>Cc</th>
                                            </tr>
                                        </thead>
										  <?php
	error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
if($tahun == null || $tahun == ""){
  $query1="SELECT * FROM  $forward order by no ";
}else{
  $query1="SELECT * FROM  $forward where tanggal like '$tahun-$bulan-%' order by no ";
}
				$hasil = mysqli_query($conn,$query1);
				$no = 1;
				while ($fill = mysqli_fetch_assoc($hasil)){
					?>
                     <tbody>
<tr>
  <td><?php echo ++$no_urut;?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['kode']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['nama']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['tanggal']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, number_format($fill['biaya'])); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['keterangan']); ?></td>
  <td><?php  echo mysqli_real_escape_string($conn, $fill['kasir']); ?></td>
					  </tr><?php
					;
				}

				?>
                  </tbody></table>
<?php } ?>
