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
$jumlah = $_GET['jumlah']; // Jumlah yang ingin dihapus
$keluar = $_GET['keluar']; // Kode barang yang terkait

// Check if the user has the necessary permissions
if ($chmod == '4' || $chmod == '5' || $_SESSION['jabatan'] == 'admin') {
    mysqli_begin_transaction($conn);

    try {
        // Fetch current stock information from the 'keluar' table
        $sqle3 = "SELECT * FROM keluar WHERE nota='$no'"; // Use nota to fetch
        $hasile3 = mysqli_query($conn, $sqle3);
        if (!$hasile3) {
            throw new Exception("Error fetching keluar: " . mysqli_error($conn));
        }

        if (mysqli_num_rows($hasile3) == 0) {
            throw new Exception("No records found in keluar for nota: $no");
        }

        $row = mysqli_fetch_assoc($hasile3);
        $terjualawal = $row['terjual']; // Jumlah terjual awal
        $sisa = $row['sisa']; // Sisa awal

        // Ensure we don't adjust beyond available quantities
        if ($jumlah > $terjualawal) {
            throw new Exception("Cannot delete more than sold amount.");
        }

        // Calculate new stock values based on jumlah
        $terjualakhir = $terjualawal - $jumlah; // Adjust terjual
        $sisaakhir = $sisa + $jumlah; // Adjust sisa

        // Update the barang table accordingly
        $sql_barang = "UPDATE barang SET 
            sisa='$sisaakhir', 
            terjual='$terjualakhir' 
            WHERE kode='$keluar'";
        if (!mysqli_query($conn, $sql_barang)) {
            throw new Exception("Error updating stock in barang: " . mysqli_error($conn));
        }

        // Delete from keluar
        $sql = "DELETE FROM keluar WHERE nota='$no'";
        if (!mysqli_query($conn, $sql)) {
            throw new Exception("Error deleting from keluar: " . mysqli_error($conn));
        }

        // Delete from transaksikeluar
        $sql_transaksi = "DELETE FROM transaksikeluar WHERE nota='$no'";
        if (!mysqli_query($conn, $sql_transaksi)) {
            throw new Exception("Error deleting from transaksikeluar: " . mysqli_error($conn));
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
