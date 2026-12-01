
<?php
$c = mysqli_connect("localhost", "admin_ujian", "123", "ujian_radit") 
; $k = mysqli_real_escape_string($c, $_GET['kode'] ?? '');
 ?> 



<table border="1" width="900" align="center" cellpadding="15" cellspacing="0">
    <tr><td colspan="2" align="center" height="60">BANNER GAMBAR</td></tr>
    <tr align="center" valign="top">
        <td width="160" height="220"><br>
            <?php foreach (mysqli_query($c, "SELECT * FROM 
            kategori_kelompok") as $r) echo "<a href='?kode={$r['kode']}
            '>{$r['kompetensi']}</a><br>"; ?>
            <br><a href="?">Semua</a>
				<div class="tombol-aksi">
				<br>
				<br>
    <a href="halaman_tambah.php">
        + Tambah Data
    </a>
    <a href="modify.php" >
        Modifikasi Data
    </a>
</div>
        </td>
        <td><br>
            <table border="1" cellpadding="4" cellspacing="0" width="85%">
                <tr><th>no</th><th>kode</th><th>kompetensi</th><th>nis

                </th><th>nama</th><th>tahun_angkatan</th><th>file_foto</th></tr>
                <?php $no = 1; foreach (mysqli_query($c, 
                "SELECT * FROM nama_kelas" .
                 ($k ? " WHERE kode='$k'" : "")) as $s)
                    echo "<tr align='center'><td align='right'>" 
                    . $no++ . "</td><td>{$s['kode']}</td><td>
                  
                  
            {$s['kompetensi']}</td><td>{$s['nis']}</td><td align='left'>
            {$s['nama']}</td><td align='left'>{$s['tahun_angkatan']}
            </td><td align='left'>{$s['file_foto']}</td></tr>"; ?>
            </table>
        </td>

    </tr>

</table>

