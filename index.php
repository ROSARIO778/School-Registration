<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Form Pendaftaran Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-image: url('sekolah.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100dvh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .form-wrapper {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-radius: 15px;
            padding: 30px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        h1 {
            font-size: 1.6rem;
        }
    </style>
</head>

<body>

    <div class="form-wrapper">
        <h1 class="text-center mb-4">Form Pendaftaran Sekolah</h1>
        <form action="proses.php" method="POST">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required autocomplete="off">
            </div>
            <div class="mb-3">
                <label for="jenkel" class="form-label">Jenis Kelamin</label>
                <select class="form-control" id="jenkel" name="jenkel" required autocomplete="off">
                    <option value="" selected disabled>--Pilih Jenis Kelamin--</option>
                    <option value="LAKI-LAKI">LAKI-LAKI</option>
                    <option value="PEREMPUAN">PEREMPUAN</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="nohp" class="form-label">Nomor HP</label>
                <input type="number" class="form-control" id="nohp" name="nohp" placeholder="Masukkan nomor HP" required autocomplete="off">
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat" required autocomplete="off"></textarea>
            </div>
            <div class="mb-4">
                <label for="jurusan" class="form-label">Jurusan</label>
                <select class="form-select" id="jurusan" name="jurusan" required>
                    <option value="" selected disabled>--Pilih Minat Jurusan--</option>
                    <option value="TEKNIK KOMPUTER JARINGAN">TEKNIK KOMPUTER JARINGAN</option>
                    <option value="MULTIMEDIA">MULTIMEDIA</option>
                    <option value="REKAYASA PERANGKAT LUNAK">REKAYASA PERANGKAT LUNAK</option>
                    <option value="TRANSMISI JARINGAN DATA">TRANSMISI JARINGAN DATA</option>
                </select>
            </div>
            <button type="submit" class="btn btn-outline-success w-100 text-uppercase" name="bsimpan">Daftar</button>
        </form>
    </div>

</body>

</html>