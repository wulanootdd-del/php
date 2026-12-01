<?php
include "koneksi.php";
if(isset($_POST['simpan'])){
    $kd = $_POST['kode'];
  $nis = $_POST['nis'];
$nm = $_POST['nama'];
  $th = $_POST['tahun_angkatan'];

  $ambil = mysqli_query($link, "SELECT * FROM kategori_kelompok WHERE kode='$kd'");
    $data_k = mysqli_fetch_array($ambil);
  $komp = $data_k['kompetensi'];

$foto = $_FILES['file_foto']['name'];
  $tmp = $_FILES['file_foto']['tmp_name'];
if($foto != ""){
    move_uploaded_file($tmp, "foto/".$foto);
  }

  $masuk = mysqli_query($link, "INSERT INTO nama_kelas VALUES
   ('', '$kd', '$komp', '$nis', '$nm', '$th', '$foto')");
if($masuk){
    header("location:halaman_main.php");
  exit;
} else {
  echo "Gagal: " . mysqli_error($link);
}
}
?>

<form action="" method="post" enctype="multipart/form-data">
<table border="1" cellpadding="15" cellspacing="0" width="500">
<tr><td>
  <table cellpadding="8" width="100%">
<tr>
  <td width="180">Masukan kompetensi</td>
    <td>
  <select name="kode">
<?php
  $h = mysqli_query($link,"SELECT * FROM kategori_kelompok");
while($d = mysqli_fetch_array($h)){
    echo "<option value='".$d['kode']."'>".$d['kompetensi']."</option>";
}
?>
  </select>
    </td>
</tr>
  <tr><td>Masukan Nis</td><td><input type="text" name="nis" size="15" required></td></tr>
<tr><td>Masukan Nama</td><td><input type="text" name="nama" size="30" required></td></tr>
  <tr><td>Masukan Tahun angkatan</td><td><input type="text" name="tahun_angkatan" size="6" required></td></tr>
<tr><td>Upload File foto</td><td><input type="file" name="file_foto"></td></tr>
  <tr><td></td><td><br><input type="submit" name="simpan" value="Simpan"></td></tr>
  </table>
</td></tr>
</table>
</form>