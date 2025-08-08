<?php
include "koneksi.php";

// Ambil data siswa dari database
$sql = "SELECT * FROM `tb_siswa` ORDER BY id_siswa DESC LIMIT 1";
$result = $koneksi->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FORM PENDAFTARAN SEKOLAH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet">
    <style>
        body {
            background-image: url('sekolah.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="center">
            <h1>Data Siswa</h1>
            <?php
            if ($result->num_rows > 0) { // Menggunakan $result, bukan $results
                echo '<div class="table-responsive text-center">';
                echo '<table class="table table-bordered table-striped">';
                echo '<thead class="thead-dark">';
                echo '<tr><th>Nama Lengkap</th><th>Jenis Kelamin</th><th>Nomor HP</th><th>Alamat</th><th>Jurusan</th></tr>';
                echo '</thead>';
                echo '<tbody>';

                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . $row["nama"] . '</td>';
                    echo '<td>' . $row["jenkel"] . '</td>';
                    echo '<td>' . $row["nohp"] . '</td>';
                    echo '<td>' . $row["alamat"] . '</td>';
                    echo '<td>' . $row["jurusan"] . '</td>';
                    echo '</tr>';
                }

                echo '</tbody>';
                echo '</table>';
                echo '</div>';
            } else {
                echo '<p class="alert alert-info">Tidak ada data siswa.</p>';
            }

            $koneksi->close();
            ?>
            <a href="index.php" class="btn btn-outline-primary">Kembali ke Pendaftaran</a>
        </div>
    </div>
</body>

</html>