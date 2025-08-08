<?php

include 'koneksi.php';

//Tombol Tambah
if (isset($_POST['bsimpan'])) {

    $simpan = mysqli_query($koneksi, "INSERT INTO `tb_siswa`(`nama`, `jenkel`, `nohp`, `alamat`, `jurusan`) VALUES ('$_POST[nama]','$_POST[jenkel]', '$_POST[nohp]','$_POST[alamat]','$_POST[jurusan]')");
    if ($simpan) {
        echo "<script>alert('Pendaftaran Berhasil. Silahkan cek biodata apakah sudah sesuai');
                     document.location='view.php'</script>";
    } else {
        echo "<script>alert('Pendaftaran Gagal');
        document.location='index.php'</script>";
    }
}