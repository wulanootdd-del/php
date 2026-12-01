
<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {

    $kd = $_POST['kode'];
    $nis = $_POST['nis'];
    $nm = $_POST['nama'];
    $th = $_POST['tahun_angkatan'];

    try {

        // 1. Ambil kompetensi berdasarkan kode
        $stmt = mysqli_prepare(
            $link,
            "SELECT kompetensi FROM kategori_kelompok WHERE kode = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $kd);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $data_k = mysqli_fetch_assoc($hasil);

        if (!$data_k) {
            throw new Exception("Kode kompetensi tidak ditemukan.");
        }

        $komp = $data_k['kompetensi'];

        // 2. Proses upload foto
        $foto = "";

        if (
            isset($_FILES['file_foto']) &&
            $_FILES['file_foto']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['file_foto']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("Upload foto gagal.");
            }

            $ekstensi = strtolower(
                pathinfo($_FILES['file_foto']['name'], PATHINFO_EXTENSION)
            );

            $daftar_ekstensi = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ekstensi, $daftar_ekstensi)) {
                throw new Exception("Format foto harus JPG, JPEG, PNG, atau WEBP.");
            }

            $folder = __DIR__ . "/foto/";

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            if (!is_writable($folder)) {
                throw new Exception("Folder foto tidak bisa ditulisi.");
            }

            $foto = uniqid("foto_") . "." . $ekstensi;

            if (!move_uploaded_file(
                $_FILES['file_foto']['tmp_name'],
                $folder . $foto
            )) {
                throw new Exception("Gagal memindahkan foto.");
            }
        }

        // 3. Simpan data ke database
        $sql = "INSERT INTO nama_kelas
                (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($link, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssss",
            $kd,
            $komp,
            $nis,
            $nm,
            $th,
            $foto
        );

        mysqli_stmt_execute($stmt);

        // 4. Kembali ke halaman utama
        header("Location: halaman_main.php");
        exit;

    } catch (Throwable $e) {
        echo "<p style='color:red;'>Gagal menyimpan: "
            . htmlspecialchars($e->getMessage())
            . "</p>";
    }
}
?>

<h2>Tambah Data Siswa</h2>

<form action="" method="post" enctype="multipart/form-data">

<table border="1" cellpadding="15" cellspacing="0" width="500">
<tr>
<td>
<table cellpadding="8" width="100%">

<tr>
<td width="180">Masukan kompetensi</td>
<td>
<select name="kode" required>
<option value="">-- Pilih Kompetensi --</option>

<?php
$h = mysqli_query(
    $link,
    "SELECT * FROM kategori_kelompok"
);

while ($d = mysqli_fetch_assoc($h)) {
    echo "<option value='" .
        htmlspecialchars($d['kode']) . "'>" .
        htmlspecialchars($d['kompetensi']) .
        "</option>";
}
?>

</select>
</td>
</tr>

<tr>
<td>Masukan NIS</td>
<td><input type="text" name="nis" required></td>
</tr>

<tr>
<td>Masukan Nama</td>
<td><input type="text" name="nama" required></td>
</tr>

<tr>
<td>Masukan Tahun Angkatan</td>
<td><input type="text" name="tahun_angkatan" required></td>
</tr>

<tr>
<td>Upload File Foto</td>
<td><input type="file" name="file_foto" accept=".jpg,.jpeg,.png,.webp"></td>
</tr>

<tr>
<td></td>
<td>
<input type="submit" name="simpan" value="Simpan">
</td>
</tr>

</table>
</td>
</tr>
</table>

</form>
