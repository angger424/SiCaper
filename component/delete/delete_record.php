<?php
include "configuration/config_etc.php";
include "configuration/config_include.php";
include "configuration/config_alltotal.php";
session_start();

if (!login_check()) {
    header("Location: logout");
    exit;
}

if ($_SESSION['jabatan'] == 'admin' || $chmod >= 3) {
    if (isset($_GET['nota'])) {
        $nota = mysqli_real_escape_string($conn, $_GET['nota']);
        
        // Delete from transaksibeli table
        $sql = "DELETE FROM transaksibeli WHERE nota = '$nota'";
        mysqli_query($conn, $sql);

        // Delete from beli table
        $sql = "DELETE FROM beli WHERE nota = '$nota'";
        mysqli_query($conn, $sql);
    }

    // Redirect back to the report page
    header("Location: report_trxbeli.php");
} else {
    echo "Access denied.";
}
?>
