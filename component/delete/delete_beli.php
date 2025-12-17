<?php
include "../../configuration/config_connect.php";
include "../../configuration/config_session.php";
include "../../configuration/config_chmod.php";
include "../../configuration/config_etc.php";

$forward = $_GET['forward'];
$no = $_GET['no'];
$chmod = $_GET['chmod'];
$forwardpage = $_GET['forwardpage'];
$kode = $_GET['kode'];
$jumlah = $_GET['jumlah'];

if ($chmod == '4' || $chmod == '5' || $_SESSION['jabatan'] == 'admin') {
    mysqli_begin_transaction($conn);

    try {
        // Fetch stock information for 'beli'
        $sqle3 = "SELECT * FROM beli WHERE nota='$no'";
        $hasile3 = mysqli_query($conn, $sqle3);
        if (!$hasile3) {
            throw new Exception("Error fetching beli: " . mysqli_error($conn));
        }

        if (mysqli_num_rows($hasile3) == 0) {
            throw new Exception("No records found in beli for nota: $no");
        }

        $row = mysqli_fetch_assoc($hasile3);
        $beli_kode = $row['kode'];
        $terjualawal = $row['terjual'];
        $sisa = $row['sisa'];
        $terbeli = $row['terbeli'];

        // Calculate new stock values
        $terjualakhir = $terjualawal - $jumlah; // Update terjual
        $sisaakhir = $sisa + $jumlah; // Update sisa
        $terbeliakhir = $terbeli - $jumlah; // Update terbeli

        // Ensure values are non-negative
        if ($terjualakhir < 0 || $terbeliakhir < 0) {
            throw new Exception("Invalid stock values after deletion.");
        }

        // Update the barang table
        $sql_update_barang = "UPDATE barang SET 
            terjual='$terjualakhir', 
            sisa='$sisaakhir', 
            terbeli='$terbeliakhir' 
            WHERE kode='$beli_kode'";
        if (!mysqli_query($conn, $sql_update_barang)) {
            throw new Exception("Error updating stock in barang: " . mysqli_error($conn));
        }

        // Delete from beli
        $sql_beli = "DELETE FROM beli WHERE nota='$no'";
        if (!mysqli_query($conn, $sql_beli)) {
            throw new Exception("Error deleting from beli: " . mysqli_error($conn));
        }

        // Delete from transaksimasuk
        $sql_transaksimasuk = "DELETE FROM transaksimasuk WHERE nota='$no'";
        if (!mysqli_query($conn, $sql_transaksimasuk)) {
            throw new Exception("Error deleting from transaksimasuk: " . mysqli_error($conn));
        }

        // Commit the transaction
        mysqli_commit($conn);
        header("Location: $baseurl/$forwardpage?kode=$kode&forward=$forward&chmod=$chmod&hapusberhasil=1");
        exit();

    } catch (Exception $e) {
        mysqli_rollback($conn);
        error_log("Transaction rolled back: " . $e->getMessage());
        header("Location: $baseurl/$forwardpage?kode=$kode&forward=$forward&chmod=$chmod&hapusberhasil=2&error_message=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    header("Location: $baseurl/$forwardpage?kode=$kode&forward=$forward&chmod=$chmod&hapusberhasil=2");
    exit();
}
?>
