<?php

include 'koneksi.php';

if (isset($_GET['bhapus'])) {
   
    $hapus = mysqli_query($koneksi, "DELETE FROM `tb_siswa` WHERE 'id'='$no') VALUES ('$_GET[nama]','$_GET[nohp]','$_GET[alamat]','$_GET[jurusan]')");
    if($hapus){
        echo"<script>alert('Data Berhasil Dihapus');
                     document.location='index.php'</script>";
    } else {
        echo"<script>alert('Data Gagal Dihapus');
        document.location='index.php'</script>";
    }                                        
}