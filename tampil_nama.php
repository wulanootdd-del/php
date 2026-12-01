<?php
include_once "koneksi.php";
$w = isset($_GET['kode']) ? "WHERE TRIM(kode)='" . mysqli_real_escape_string($link, trim($_GET['kode'])) . "'" : "";
$h = mysqli_query($link, "SELECT * FROM nama_kelas $w");

echo "<table border='1' cellpadding='5' cellspacing='0'>
<tr><th>no</th><th>kode</th><th>kompetensi</th><th>nis</th><th>nama</th><th>tahun_angkatan</th><th>file_foto</th></tr>";

for ($n = 1; $d = mysqli_fetch_assoc($h); $n++) {
    $foto = ($d['file_foto'] != "" && file_exists("foto/" . $d['file_foto'])) ? "foto/" . $d['file_foto'] : "";
    $img = ($foto != "") ? "<img src='$foto' width='60'>" : "- [" . $d['file_foto'] . "]";
    echo "<tr><td>$n</td><td>{$d['kode']}</td><td>{$d['kompetensi']}</td><td>{$d['nis']}</td><td>{$d['nama']}</td><td>{$d['tahun_angkatan']}</td><td>$img</td></tr>";
}
echo "</table>";
?>