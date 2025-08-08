<?php
include 'koneksi.php';
?>
<div class="table-responsive">
  <table border="2" id="dt" class="table align-middle cell-border table-hover">
    <title>FORM PENDAFTARAN SISWA</title>
    <link rel="stylesheet" type="text/css" href="pelengkap.css">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet">
    <thead style="background-color:#20B2AA; color:black;">
      <tr>
        <th>
          <center>NO
        </th>
        <th>
          <center>NAMA
        </th>
        <th>
          <center>NO Handphone
        </th>
        <th>
          <center>ALAMAT
        </th>
        <th>
          <center>JURUSAN
        </th>
      </tr>
    </thead>
    <tbody>
      <?php
      include "koneksi.php";
      $data = mysqli_query($koneksi, "SELECT * FROM `tb_siswa`");
      $urut   = 1;
      while ($row = mysqli_fetch_array($data)) :
        $no         = $row['id_siswa'];
        $nama     = $row['nama'];
        $nohp     = $row['nohp'];
        $alamat     = $row['alamat'];
        $jurusan     = $row['jurusan'];
      ?>
        <td style="text-align: center; font-weight: bold;"><?php echo $urut++; ?></td>
        <td style="text-align: center; font-weight: bold;"><?php echo $row["nama"]; ?></td>
        <td style="text-align: center; font-weight: bold;"><?php echo $row["nohp"]; ?></td>
        <td style="text-align: center; font-weight: bold;"><?php echo $row["alamat"]; ?></td>
        <td style="text-align: center; font-weight: bold;"><?php echo $row["jurusan"]; ?></td>
        </tr>
      <?php
      endwhile;
      ?>
    </tbody>
  </table>
  <script>
    window.print();
  </script>