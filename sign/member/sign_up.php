<?php
require "../../loginSystem/connect.php";
if (isset($_POST["signUp"])) {

  if (signUp($_POST) > 0) {
    echo "<script>
    alert('Sign Up berhasil!')
    window.location.href = 'sign_in.php';
    </script>";
  } else {
    echo "<script>
    alert('Sign Up gagal!')
    </script>";
  }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <title>Sign Up || Member</title>
</head>

<body>
  <div class="container">
    <div class="card p-2 mt-5">
      <div class="position-absolute top-0 start-50 translate-middle">
        <img src="../../assets/memberLogo.png" alt="adminLogo" width="85px">
      </div>
      <h1 class="pt-5 text-center fw-bold">Sign Up</h1>
      <hr>
      <form action="" method="post" class="row g-3 p-4 needs-validation" novalidate>

        <label for="validationCustom01" class="form-label">NPM</label>
        <div class="input-group mt-0">
          <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-hashtag"></i></span>
          <input type="number" class="form-control" name="npm" id="validationCustom01" required>
          <div class="invalid-feedback">
            NPM wajib diisi!
          </div>
        </div>
        <label for="validationCustom01" class="form-label">Kode Member</label>
        <div class="input-group mt-0">
          <input type="text" class="form-control" name="kode_member" id="validationCustom01" required>
          <div class="invalid-feedback">
            Kode member wajib diisi!
          </div>
        </div>
        <label for="validationCustom02" class="form-label">Nama Lengkap Mahasiswa</label>
        <div class="input-group mt-0">
          <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-user"></i></span>
          <input type="text" class="form-control" id="validationCustom02" name="nama" required>
          <div class="invalid-feedback">
            Nama wajib diisi!
          </div>
        </div>
        <label for="validationCustom02" class="form-label">Password</label>
        <div class="input-group mt-0">
          <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-lock"></i></span>
          <input type="password" class="form-control" id="validationCustom02" name="password" required>
          <div class="invalid-feedback">
            Password wajib diisi!
          </div>
        </div>
        <label for="validationCustom02" class="form-label">Confirm Password</label>
        <div class="input-group mt-0">
          <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-lock"></i></span>
          <input type="password" class="form-control" id="validationCustom02" name="confirmPw" required>
          <div class="invalid-feedback">
            Konfirmasi password wajib diisi!
          </div>
        </div>

        <div class="col input-group mb-2">
          <label class="input-group-text" for="inputGroupSelect01">Gender</label>
          <select class="form-select" id="inputGroupSelect01" name="jenis_kelamin">
            <option selected>Choose</option>
            <option value="Laki laki">Laki laki</option>
            <option value="Perempuan">Perempuan</option>
          </select>
        </div>

        <div class="col input-group mb-2">
          <label class="input-group-text" for="inputGroupSelect01">Semester</label>
          <select class="form-select" id="inputGroupSelect01" name="semester">
            <option selected>Choose</option>
            <option value="Semester 1">Semester 1</option>
            <option value="Semester 2">Semester 2</option>
            <option value="Semester 3">Semester 3</option>
            <option value="Semester 4">Semester 4</option>
            <option value="Semester 5">Semester 5</option>
            <option value="Semester 6">Semester 6</option>
            <option value="Semester 7">Semester 7</option>
            <option value="Semester 8">Semester 8</option>
          </select>
        </div>

        <div class="input-group mb-2">
          <label class="input-group-text" for="inputGroupSelect01">Jurusan</label>
          <select class="form-select" id="inputGroupSelect01" name="jurusan">
            <option selected>Choose</option>
            <option value="Sistem Informasi">Sistem Informasi</option>
            <option value="Teknik Informatika">Teknik Informatika</option>
            <option value="Teknik Mesin">Teknik Mesin</option>
            <option value="Teknik Industri">Teknik Industri</option>
            <option value="Teknik Elektro">Teknik Elektro</option>
            <option value="Manajemen">Manejemen</option>
            <option value="Akuntansi">Akuntansi</option>
            <option value="Pendidikan Ekonomi (S1)">Pendidikan Ekonomi (S1)</option>
            <option value="Pendidikan Ekonomi (S2)">Pendidikan Ekonomi (S2)</option>
            <option value="Bimbingan dan Konseling">Bimbingan dan Konseling</option>
            <option value="Pendidikan Sejarah">Pendidikan Sejarah</option>
            <option value="PPKn">PPKn</option>
            <option value="Pendidikan Bahasa dan Sastra Indonesia">Pendidikan Bahasa dan Sastra Indonesia</option>
            <option value="Pendidikan Bahasa Inggris">Pendidikan Bahasa Inggris</option>
            <option value="Pendidikan Guru Sekolah Dasar">Pendidikan Guru Sekolah Dasar</option>
            <option value="Pendidikan Guru Anak Usia Dini">Pendidikan Guru Anak Usia Dini</option>
            <option value="Pendidikan, Jasmani, Kesehatan dan Rekreasi (S1)">Pendidikan, Jasmani, Kesehatan dan Rekreasi (S1)</option>
            <option value="Pendidikan, Jasmani, Kesehatan dan Rekreasi (S2)">Pendidikan, Jasmani, Kesehatan dan Rekreasi (S2)</option>
            <option value="Pendidikan Matematika">Pendidikan Matematika</option>
            <option value="Pendidikan Biologi">Pendidikan Biologi</option>
            <option value="Peternakan">Peternakan</option>
            <option value="Keperawatan">Keperawatan</option>
            <option value="Kebidanan"></option>
            
            
          </select>
        </div>

        <label for="validationCustom01" class="form-label">No Telepon</label>
        <div class="input-group mt-0">
          <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-phone"></i></span>
          <input type="number" class="form-control" name="no_tlp" id="validationCustom01" required>
          <div class="invalid-feedback">
            No telepon wajib diisi!
          </div>
        </div>

        <label for="validationCustom01" class="form-label">Tanggal Pendaftaran</label>
        <div class="input-group mt-0">
          <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-calendar-days"></i></span>
          <input type="date" class="form-control" name="tgl_pendaftaran" id="validationCustom01" required>
          <div class="invalid-feedback">
            Tanggal pendaftaran wajib diisi!
          </div>
        </div>

        <div class="col-12">
          <button class="btn btn-primary" type="submit" name="signUp">Sign Up</button>
          <input type="reset" class="btn btn-warning text-light" value="Reset">
        </div>
        <p>Already have an account? <a href="sign_in.php" class="text-decoration-none text-primary">Sign In</a></p>
      </form>
    </div>
  </div>
</body>

<script>
  // Example starter JavaScript for disabling form submissions if there are invalid fields
  (() => {
    'use strict'

    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    const forms = document.querySelectorAll('.needs-validation')

    // Loop over them and prevent submission
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }

        form.classList.add('was-validated')
      }, false)
    })
  })()
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

</html>