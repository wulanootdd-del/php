<?php
include_once "koneksi.php";

if (!isset($tujuan)) {
    $tujuan = "tampil_nama.php";
}
$hasil = mysqli_query($link, "SELECT * FROM kategori_kelompok");
while ($databaris = mysqli_fetch_array($hasil))
     {
    echo "<a href='" . $tujuan . "?kode=" . trim($databaris[1]) . "'>" . $databaris[2] . "</a><br><br>";
}