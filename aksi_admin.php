<?php

include 'koneksi.php';

//Tombol Tambah
if (isset($_POST['bsimpan'])) {

    $simpan = mysqli_query($koneksi, "INSERT INTO `tb_siswa`(`nama`, `jenkel`, `nohp`, `alamat`, `jurusan`) VALUES ('$_POST[nama]','$_POST[jenkel]', '$_POST[nohp]','$_POST[alamat]','$_POST[jurusan]')");
    if ($simpan) {
        echo "<script>alert('Simpan Data Berhasil');
                     document.location='admin.php'</script>";
    } else {
        echo "<script>alert('Simpan Data Gagal');
        document.location='admin.php'</script>";
    }
}

//Tombol Ubah
if (isset($_POST['bubah'])) {

    $ubah = mysqli_query($koneksi, "UPDATE `tb_siswa` SET `nama`='$_POST[nama]', `jenkel`='$_POST[jenkel]', `nohp`='$_POST[nohp]',`alamat`='$_POST[alamat]',`jurusan`='$_POST[jurusan]' WHERE id_siswa='$_POST[id]'");
    if ($ubah) {
        echo "<script>alert('Ubah Data Berhasil');
                     document.location='admin.php'</script>";
    } else {
        echo "<script>alert('Ubah Data Gagal');
        document.location='admin.php'</script>";
    }
}

//Tombol Hapus
if (isset($_POST['bhapus'])) {

    $hapus = mysqli_query($koneksi, "DELETE FROM `tb_siswa` WHERE id_siswa='$_POST[id]'");
    if ($hapus) {
        echo "<script>alert('Hapus Data Berhasil');
                     document.location='admin.php'</script>";
    } else {
        echo "<script>alert('Hapus Data Gagal');
        document.location='admin.php'</script>";
    }
}
