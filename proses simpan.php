<?php
include "koneksi.php";

$kode  = mysqli_real_escape_string($link, trim($_POST['kode']));
$nis   = trim($_POST['nis']);
$nama  = mysqli_real_escape_string($link, trim($_POST['nama']));
$tahun = trim($_POST['tahun_angkatan']);
$foto  = str_replace(" ", "_", basename($_FILES['file_foto']['name']));
$ext   = strtolower(pathinfo($foto, PATHINFO_EXTENSION));

if ($nis == "" || $nama == "" || $tahun == "" || $foto == "") $pesan = "Semua data harus diisi";
elseif (!is_numeric($nis)) $pesan = "NIS harus angka";
elseif (!is_numeric($tahun) || strlen($tahun) != 4) $pesan = "Tahun angkatan harus 4 angka";
elseif (!in_array($ext, ["jpg", "jpeg", "png"])) $pesan = "Foto harus jpg atau png";
elseif ($_FILES['file_foto']['error'] != 0) $pesan = "Upload gagal (kode error " . $_FILES['file_foto']['error'] . ")";
else $pesan = "";

if ($pesan != "") {
    echo "$pesan<br><a href='tambah_database.php'>Kembali</a>";
} else {
    $dir = __DIR__ . "/foto/";
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    // kalau nama file sudah ada, tambahkan waktu supaya tidak menimpa
    if (file_exists($dir . $foto)) $foto = time() . "_" . $foto;

    if (!move_uploaded_file($_FILES['file_foto']['tmp_name'], $dir . $foto)) {
        echo "Foto gagal disimpan ke folder foto/<br><a href='tambah_database.php'>Kembali</a>";
        exit;
    }

    $k = mysqli_fetch_array(mysqli_query($link, "SELECT * FROM kategori_kelompok WHERE TRIM(kode)='$kode'"));
    mysqli_query($link, "INSERT INTO nama_kelas (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
                         VALUES ('$kode', '$k[2]', '$nis', '$nama', '$tahun', '$foto')");
    header("Location: tampil_modi_database.php");
}