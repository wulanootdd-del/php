
<?php
include "koneksi.php";

$edit = false;

// Data awal untuk form tambah
$data = [
    'no' => '',
    'kode' => '',
    'kompetensi' => '',
    'nis' => '',
    'nama' => '',
    'tahun_angkatan' => '',
    'file_foto' => ''
];

// Jika ada parameter no, ambil data untuk diedit
if (isset($_GET['no'])) {

    $id = $_GET['no'];

    $stmt = mysqli_prepare(
        $link,
        "SELECT * FROM nama_kelas WHERE no = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($hasil);

    if (!$data) {
        die("Data tidak ditemukan!");
    }

    $edit = true;
}

// Proses simpan atau update
if (isset($_POST['simpan'])) {

    $kd = $_POST['kode'];
    $nis = $_POST['nis'];
    $nm = $_POST['nama'];
    $th = $_POST['tahun_angkatan'];

    // Ambil kompetensi
    $stmt = mysqli_prepare(
        $link,
        "SELECT kompetensi FROM kategori_kelompok WHERE kode = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $kd);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $kategori = mysqli_fetch_assoc($hasil);

    if (!$kategori) {
        die("Kompetensi tidak ditemukan!");
    }

    $komp = $kategori['kompetensi'];

    // Foto lama
    $foto = $_POST['foto_lama'] ?? '';

    // Jika upload foto baru
    if (
        isset($_FILES['file_foto']) &&
        $_FILES['file_foto']['error'] === UPLOAD_ERR_OK
    ) {

        $ekstensi = strtolower(
            pathinfo($_FILES['file_foto']['name'], PATHINFO_EXTENSION)
        );

        if (!in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'])) {
            die("Format foto tidak diperbolehkan!");
        }

        $folder = __DIR__ . "/foto/";

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $foto_baru = uniqid("foto_") . "." . $ekstensi;

        if (!move_uploaded_file(
            $_FILES['file_foto']['tmp_name'],
            $folder . $foto_baru
        )) {
            die("Upload foto gagal!");
        }

        $foto = $foto_baru;
    } elseif (
        isset($_FILES['file_foto']) &&
        $_FILES['file_foto']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        die("Terjadi kesalahan upload foto!");
    }

    // Jika sedang edit
    if (!empty($_POST['no'])) {

        $id = $_POST['no'];

        $sql = "UPDATE nama_kelas SET
                kode = ?,
                kompetensi = ?,
                nis = ?,
                nama = ?,
                tahun_angkatan = ?,
                file_foto = ?
                WHERE no = ?";

        $stmt = mysqli_prepare($link, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssssss",
            $kd, $komp, $nis, $nm, $th, $foto, $id
        );

    } else {

        // Jika sedang tambah data
        $sql = "INSERT INTO nama_kelas
                (kode, kompetensi, nis, nama,
                 tahun_angkatan, file_foto)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($link, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssss",
            $kd, $komp, $nis, $nm, $th, $foto
        );
    }

    if (mysqli_stmt_execute($stmt)) {
        header("Location: modify.php");
        exit;
    } else {
        echo "Gagal menyimpan: " . htmlspecialchars(mysqli_stmt_error($stmt));
    }
}
?>

<h2>
<?php echo $edit ? "Edit Data Siswa" : "Tambah Data Siswa"; ?>
</h2>

<form method="POST" action="" enctype="multipart/form-data">

<?php if ($edit): ?>
    <input type="hidden" name="no"
        value="<?php echo htmlspecialchars($data['no']); ?>">
<?php endif; ?>

<input type="hidden" name="foto_lama"
    value="<?php echo htmlspecialchars($data['file_foto']); ?>">

<table border="1" cellpadding="8" cellspacing="0">

<tr>
<td>Kompetensi</td>
<td>
<select name="kode" required>

<?php
$h = mysqli_query($link, "SELECT * FROM kategori_kelompok");

while ($d = mysqli_fetch_assoc($h)) {

    $selected = ($d['kode'] == $data['kode'])
        ? "selected"
        : "";

    echo "<option value='" .
        htmlspecialchars($d['kode']) . "' $selected>" .
        htmlspecialchars($d['kompetensi']) .
        "</option>";
}
?>

</select>
</td>
</tr>

<tr>
<td>NIS</td>
<td>
<input type="text" name="nis" required
value="<?php echo htmlspecialchars($data['nis']); ?>">
</td>
</tr>

<tr>
<td>Nama</td>
<td>
<input type="text" name="nama" required
value="<?php echo htmlspecialchars($data['nama']); ?>">
</td>
</tr>

<tr>
<td>Tahun Angkatan</td>
<td>
<input type="text" name="tahun_angkatan" required
value="<?php echo htmlspecialchars($data['tahun_angkatan']); ?>">
</td>
</tr>

<tr>
<td>Foto</td>
<td>

<?php if (!empty($data['file_foto'])): ?>
    <img src="foto/<?php echo htmlspecialchars($data['file_foto']); ?>"
    width="100"><br><br>
<?php endif; ?>

<input type="file" name="file_foto"
accept=".jpg,.jpeg,.png,.webp">

</td>
</tr>

<tr>
<td></td>
<td>
<input type="submit" name="simpan"
value="<?php echo $edit ? 'Update Data' : 'Simpan Data'; ?>">
</td>
</tr>

</table>
</form>
