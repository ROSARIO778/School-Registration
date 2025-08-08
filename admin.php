<?php
include "koneksi.php";
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect ke halaman login jika belum login
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ADMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="pelengkap.css">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="fontawesome/css/all.css">

    <!-- Data Tables-->
    <link rel="stylesheet" type="text/css" href="datatables/datatables.css">
    <script type="text/javascript" src="datatables/datatables.js"></script>

    <!-- Judul -->
    <div class="container">
        <h1 class="mt-4">ADMIN</h1>
        <figure>
            <blockquote class="blockquote">
                <p>Tampilan Admin</p>
            </blockquote>
            <figcaption class="blockquote-footer">
                FORM <cite title="Source Title">PENDAFTARAN</cite>
            </figcaption>
        </figure>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#modaltambah" style="font-weight: bold;">
            <i class="fa-solid fa-circle-plus"></i>
            TAMBAH DATA
        </button>
        <nav class="navbar navbar-expand-lg navbar-dark mt-2 mb-3">
            <div class="container-fluid">
                <a class="navbar-brand text-white" href="admin.php">HOME</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDarkDropdown" aria-controls="navbarNavDarkDropdown" aria-expanded="false" aria-label="Toggle navigation">
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDarkDropdown">
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                EXPORT
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDarkDropdownMenuLink">
                                <li><a class="dropdown-item" href="excel.php" style="font-weight: bold;">
                                        <i class="fa-regular fa-file-excel fa-lg"></i>
                                        EXPORT EXCEL</a></li>
                                <li><a class="dropdown-item" href="cetak.php" style="font-weight: bold;" target="_blank">
                                        <i class="fa-regular fa-file-pdf fa-lg"></i>
                                        EXPORT PDF</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
                <a class="navbar-brand text-white" href="logout.php">LOGOUT</a>
                <img src="logo.png" width="30" height="30">
            </div>
        </nav>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#dt').DataTable();
            });
        </script>
        <div class="table-responsive">
            <table id="dt" class="table align-middle cell-border table-hover">
                <thead style="background-color:#20B2AA; color:white;">
                    <tr>
                        <th>
                            <center>NO
                        </th>
                        <th>
                            <center>NAMA
                        </th>
                        <th>
                            <center>Jenis Kelamin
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
                        <th>
                            <center>AKSI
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
                        $jenkel     = $row['jenkel'];
                        $nohp     = $row['nohp'];
                        $alamat     = $row['alamat'];
                        $jurusan     = $row['jurusan'];
                    ?>
                        <td style="text-align: center; font-weight: bold;"><?php echo $urut ?></td>
                        <td style="text-align: center; font-weight: bold;"><?php echo $row["nama"]; ?></td>
                        <td style="text-align: center; font-weight: bold;"><?php echo $row["jenkel"]; ?></td>
                        <td style="text-align: center; font-weight: bold;"><?php echo $row["nohp"]; ?></td>
                        <td style="text-align: center; font-weight: bold;"><?php echo $row["alamat"]; ?></td>
                        <td style="text-align: center; font-weight: bold;"><?php echo $row["jurusan"]; ?></td>
                        <td>
                            <center>
                                <a href="#" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalUbah<?= $no ?>">
                                    <i class="fa-solid fa-pen-to-square fa-lg"></i>
                                </a>
                                <a href="#" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $no ?>">
                                    <i class="fa-solid fa-trash-can fa-lg"></i>
                                </a>
                                <a href="#" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalView<?= $no ?>">
                                    <i class="fa-solid fa-eye fa-lg"></i>
                                </a>

                                <!-- Awal Modal View-->
                                <div class="modal fade modal-lg" id="modalView<?= $no ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header" style="background-color: #20B2AA;">
                                                <h1 class="modal-title fs-5" id="staticBackdropLabel" style="font-weight: bold;"><i class="fa-solid fa-list-ul"></i> DETAIL DATA</h1>
                                            </div>
                                            <form method="POST" action="aksi_admin.php">
                                                <input type="hidden" name="id" value="<?= $row['id_siswa'] ?>">

                                                <div class="modal-body">
                                                    <table class="table table-bordered table-hover" style="border: 10px;">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" style="text-align: center;">No</th>
                                                                <th scope="col" style="text-align: center;">Nama</th>
                                                                <th scope="col" style="text-align: center;">Jenis Kelamin</th>
                                                                <th scope="col" style="text-align: center;">Handphone</th>
                                                                <th scope="col" style="text-align: center;">Alamat</th>
                                                                <th scope="col" style="text-align: center;">Jurusan</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <th style="text-align: center;"><?= $urut++; ?></th>
                                                                <td style="text-align: center;"><?= $row['nama'] ?></td>
                                                                <td style="text-align: center;"><?= $row['jenkel'] ?></td>
                                                                <td style="text-align: center;"><?= $row['nohp'] ?></td>
                                                                <td style="text-align: center;"><?= $row['alamat'] ?></td>
                                                                <td style="text-align: center;"><?= $row['jurusan'] ?></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-sm" data-bs-dismiss="modal">
                                                            <i class="fa fa-times" aria-hidden="true"></i>
                                                            Tutup</button>
                                                    </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- Akhir Modal View-->
                        </td>
                        <!-- Awal Modal Hapus-->
                        <div class="modal fade" id="modalHapus<?= $no ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger">
                                        <h1 class="modal-title fs-5" id="staticBackdropLabel" style="font-weight: bold;"><i class="fa-solid fa-triangle-exclamation"></i> KONFIRMASI HAPUS DATA</h1>
                                    </div>
                                    <form method="POST" action="aksi_admin.php">
                                        <input type="hidden" name="id" value="<?= $row['id_siswa'] ?>">

                                        <div class="modal-body">

                                            <h5 class="text-center">Hapus Data Ini?<br>
                                                <span class="text-danger"><?= $row['nama'] ?> - <?= $row['jurusan'] ?></span>
                                            </h5>

                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-sm" name="bhapus">
                                                    <i class="fa fa-exclamation" aria-hidden="true"></i>
                                                    Hapus</button>
                                                <button type="button" class="btn btn-sm" data-bs-dismiss="modal">
                                                    <i class="fa fa-times" aria-hidden="true"></i>
                                                    Batal</button>
                                            </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Akhir Modal Hapus-->
                        </tr>
                        <!-- Awal Modal Ubah-->
                        <div class="modal fade" id="modalUbah<?= $no ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-warning">
                                        <h1 class="modal-title fs-5" id="staticBackdropLabel" style="font-weight: bold;"><i class="fa-solid fa-pen-to-square fa-lg"></i> FORM UBAH DATA</h1>
                                    </div>
                                    <form method="POST" action="aksi_admin.php">
                                        <input type="hidden" name="id" value="<?= $row['id_siswa'] ?>">
                                        <div class="modal-body">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="nama" name="nama" value="<?= $row['nama'] ?>" placeholder="Masukkan NIK" required autocomplete="off">
                                                <label for="nama">Masukkan NAMA</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <select class="form-select" id="jenkel" aria-label="Floating label select example" name="jenkel">
                                                    <option value="<?= $row['jenkel'] ?>"><?= $row['jenkel'] ?></option>
                                                    <option value="LAKI-LAKI">LAKI-LAKI</option>
                                                    <option value="PEREMPUAN">PEREMPUAN</option>
                                                </select>
                                                <label for="jenkel">Jenis Kelamin</label>
                                            </div>
                                            <div class="form-floating">
                                                <input type="text" class="form-control" id="nohp" name="nohp" value="<?= $row['nohp'] ?>" placeholder="Masukkan Nomor HP" required autocomplete="off">
                                                <label for="nohp">Masukkan Nomor HP</label>
                                            </div>
                                            <div class="form-floating mt-3">
                                                <input type="text" class="form-control" id="alamat" name="alamat" value="<?= $row['alamat'] ?>" placeholder="Masukkan ALAMAT" required autocomplete="off">
                                                <label for="alamat">Masukkan ALAMAT</label>
                                            </div>
                                            <div class="form-floating mt-3">
                                                <select class="form-select" id="jurusan" aria-label="Floating label select example" name="jurusan">
                                                    <option value="<?= $row['jurusan'] ?>"><?= $row['jurusan'] ?></option>
                                                    <option value="TEKNIK KOMPUTER JARINGAN">TEKNIK KOMPUTER JARINGAN</option>
                                                    <option value="MULTIMEDIA">MULTIMEDIA</option>                   
                                                    <option value="REKAYASA PERANGKAT LUNAK">REKAYASA PERANGKAT LUNAK</option>
                                                    <option value="TRANSMISI JARINGAN DATA">TRANSMISI JARINGAN DATA</option>
                                                </select>
                                                <label for="jurusan">PILIH Jurusan</label>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-sm" name="bubah">
                                                    <i class="fa fa-check" aria-hidden="true"></i>
                                                    Simpan</button>
                                                <button type="button" class="btn btn-sm" data-bs-dismiss="modal">
                                                    <i class="fa fa-times" aria-hidden="true"></i>
                                                    Tutup</button>
                                            </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Akhir Modal Ubah-->

                    <?php
                    endwhile;
                    ?>
                </tbody>

                <!-- Awal Modal Tambah-->
                <div class="modal fade" id="modaltambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header" style="background-color: #20B2AA;">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel" style="font-weight: bold;"><i class="fa-solid fa-circle-plus"></i> FORM DATA</h1>
                            </div>
                            <div class="container">
                                <form method="POST" action="aksi_admin.php">
                                    <input type="hidden" name="id" value="<?= $row['id_siswa'] ?>">
                                    <div class="modal-body">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan NIK" required autocomplete="off">
                                            <label for="nama" style="font-weight: bold;">Masukkan NAMA</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <select class="form-select" id="jenkel" aria-label="Floating label select example" name="jenkel">
                                                <option value="Jenis Kelamin">--Pilih Jenis Kelamin--</option>
                                                <option value="LAKI-LAKI">LAKI-LAKI</option>
                                                <option value="PEREMPUAN">PEREMPUAN</option>
                                            </select>
                                            <label for="jenkel">Pilih</label>
                                        </div>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="nohp" name="nohp" placeholder="Masukkan Nomor HP" required autocomplete="off">
                                            <label for="nohp" style="font-weight: bold;">Masukkan Nomor HP</label>
                                        </div>
                                        <div class="form-floating mt-3">
                                            <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Masukkan ALAMAT" required autocomplete="off">
                                            <label for="alamat" style="font-weight: bold;">Masukkan ALAMAT</label>
                                        </div>
                                        <div class="form-floating mt-3">
                                            <select class="form-select" id="jurusan" aria-label="Floating label select example" name="jurusan" style="font-weight: bold;">
                                            <option value="Minat Jurusan">--Pilih Minat Jurusan--</option>
                                            <option value="TEKNIK KOMPUTER JARINGAN">TEKNIK KOMPUTER JARINGAN</option>
                                            <option value="MULTIMEDIA">MULTIMEDIA</option>
                                            <option value="REKAYASA PERANGKAT LUNAK">REKAYASA PERANGKAT LUNAK</option>
                                            <option value="TRANSMISI JARINGAN DATA">TRANSMISI JARINGAN DATA</option>
                                            </select>
                                            <label for="jurusan" style="font-weight: bold;">PILIH Jurusan</label>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-sm" name="bsimpan">
                                                <i class="fa fa-check" aria-hidden="true"></i>
                                                Simpan</button>
                                            <button type="button" class="btn btn-sm" data-bs-dismiss="modal">
                                                <i class="fa fa-times" aria-hidden="true"></i>
                                                Tutup</button>
                                            <button type="reset" class="btn btn-sm">
                                                <i class="fa fa-refresh" aria-hidden="true"></i>
                                                Reset</button>
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Akhir Modal Tambah-->
                    </head>
            </table>
</body>

</html>