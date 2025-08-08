<?php
include 'koneksi.php';
// persiapan untuk excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Export Excel Data Siswa.xls");
header("Pragma: no-cache");
header("Expires:0");
?>

<table border="5">
	<thead>
		<tr>
			<th colspan="5"> Rekap Data Siswa</th>
		</tr>
		 <tr>
         <th><center>NO</th>
        <th><center>NAMA</th>
        <th><center>NO Handphone</th>
        <th><center>ALAMAT</th>
        <th><center>JURUSAN</th>
        </tr>
        </thead>
	 <tbody>
     <?php

$data = mysqli_query($koneksi, "SELECT * FROM `tb_siswa`") ;
						$urut   = 1;
						while ($row = mysqli_fetch_array($data)) :
							$no         = $row['id_siswa'];       
                            $nama     = $row['nama'];
                            $nohp     = $row['nohp'];
                            $alamat     = $row['alamat'];
                            $jurusan     = $row['jurusan'];
					?>
<tr>    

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