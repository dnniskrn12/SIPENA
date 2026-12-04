<?php
//Halaman pengelolaan pengembalian Buku Perustakaaan
require "../../config/config.php";
$dataPeminjam = queryReadData("SELECT pengembalian.id_pengembalian, pengembalian.id_buku, buku.judul, buku.kategori, pengembalian.npm, member.nama, member.semester, member.jurusan, admin.nama_admin, pengembalian.buku_kembali, pengembalian.keterlambatan
FROM pengembalian
INNER JOIN buku ON pengembalian.id_buku = buku.id_buku
INNER JOIN member ON pengembalian.npm = member.npm
INNER JOIN admin ON pengembalian.id_admin = admin.id")
  ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <title>Kelola pengembalian buku || admin</title>
</head>

<body>

  <nav class="navbar fixed-top bg-body-tertiary shadow-sm">
    <div class="container-fluid p-3">
      <a class="navbar-brand" href="#">
        <img src="../../assets/sipena-nav.png" alt="logo" width="170px">
      </a>

      <a class="btn btn-tertiary" href="../dashboardAdmin.php">Dashboard</a>
    </div>
  </nav>

  <div class="p-4 mt-5">
    <div class="mt-5">
      <caption>List of pengembalian</caption>
      <div class="table-responsive mt-3">
        <table class="table table-striped table-hover">
          <thead class="text-center">
            <tr>
              <th class="bg-primary text-light">Id Pengembalian</th>
              <th class="bg-primary text-light">Id Buku</th>
              <th class="bg-primary text-light">Judul Buku</th>
              <th class="bg-primary text-light">Kategori</th>
              <th class="bg-primary text-light">NPM</th>
              <th class="bg-primary text-light">Nama Mahasiswa</th>
              <th class="bg-primary text-light">Semester</th>
              <th class="bg-primary text-light">Jurusan</th>
              <th class="bg-primary text-light">Nama Admin</th>
              <th class="bg-primary text-light">Tanggal Pengembalian</th>
              <th class="bg-primary text-light">Keterlambatan</th>
              <th class="bg-primary text-light">Delete</th>
            </tr>
          </thead>
          <?php
          $no = 1;
          foreach ($dataPeminjam as $item): ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><?= $item["id_buku"]; ?></td>
              <td><?= $item["judul"]; ?></td>
              <td><?= $item["kategori"]; ?></td>
              <td><?= $item["npm"]; ?></td>
              <td><?= $item["nama"]; ?></td>
              <td><?= $item["semester"]; ?></td>
              <td><?= $item["jurusan"]; ?></td>
              <td><?= $item["nama_admin"]; ?></td>
              <td><?= $item["buku_kembali"]; ?></td>
              <td><?= $item["keterlambatan"]; ?></td>
              <td>
                <div class="action">
                  <a href="deletePengembalian.php?id=<?= $item["id_pengembalian"]; ?>" class="btn btn-danger"
                    onclick="return confirm('Yakin ingin menghapus data ?');"><i class="fa-solid fa-trash"></i></a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
    crossorigin="anonymous"></script>
</body>

</html>