<?php
include "koneksi.php";
$no = (int)$_GET['no'];
mysqli_query($conn, "DELETE FROM nama_kelas WHERE no=$no");
header("Location: modify.php");