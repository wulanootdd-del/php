<?php
include "koneksi.php";
$hasil = mysqli_query($link, "SELECT * FROM nama_kelas");
echo "<h2>Tampil Modify</h2><table border='1' cellpadding='5' cellspacing='0'><tr><th>no</th>
<th>kode</th><th>kompetensi</th><th>nis</th><th>nama</th><th>tahun_angkatan</th><th>file_foto</th><th>Modify</th></tr>";
$no = 1;
while ($d = mysqli_fetch_row($hasil)) {
    $foto = (!empty($d[6]) && file_exists("foto/" . $d[6])) ? "<img src='foto/" . $d[6] . "' width='80'>" : $d[6];
    echo "<tr><td>" . $no++ . "</td><td>" . implode("</td><td>", array_slice($d, 1, 5)) . "</td><td>$foto</td><td><a href='halaman_delete.php?no=" . 
    $d[0] . "' onclick=\"return confirm('Yakin hapus?')\">delete</a> <a href='halaman_tambah.php?no=" . $d[0] . "'>edit</a></td></tr>";
}
echo "</table><br><a href='./'>Kembali</a>";
?>