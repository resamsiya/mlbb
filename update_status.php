<?php
include '../koneksi.php';

$id = $_POST['id'];

if (isset($_POST['set_selesai'])) {
    $status = "Selesai";
} 
else if (isset($_POST['set_belum'])) {
    $status = "Belum";
}

$sql = "UPDATE top_up_orders SET status = '$status' WHERE id = '$id'";
mysqli_query($conn, $sql);

// kembali ke admin page
header("Location: admin_page.php");
exit;
?>
