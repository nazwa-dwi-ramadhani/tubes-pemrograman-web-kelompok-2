<?php
	require_once("includes/koneksi.php");

	$pesan = "";

	// ambil daftar kelas untuk pilihan siswa
	$daftar_kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas");
	$jumlah_kelas = mysqli_num_rows($daftar_kelas);

	if (isset($_POST['btnDaftar'])) {
		$nama_mentah = trim($_POST['nama']);
		$nama = mysqli_real_escape_string($koneksi, $nama_mentah);
		$email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
		$password = $_POST['password'];
		$role = 'siswa';    // pendaftaran mandiri khusus siswa, akun guru dibuat oleh admin
		$nomor_induk = mysqli_real_escape_string($koneksi, trim($_POST['nomor_induk']));
		$id_kelas = (int) $_POST['id_kelas'];

		// validasi lengkap
		if ($nama_mentah == "") {
			$pesan = "Nama wajib diisi!";
		} elseif (!preg_match("/^[a-zA-Z\s'.-]+$/", $nama_mentah)) {
			$pesan = "Nama lengkap hanya boleh berisi huruf!";
		} elseif (trim($_POST['nomor_induk']) == "") {
			$pesan = "NIS wajib diisi!";
		} elseif ($jumlah_kelas > 0 && $id_kelas == 0) {
			$pesan = "Pilih kelas Anda!";
		} elseif (strlen($password) < 8) {
			$pesan = "Kata sandi minimal 8 karakter!";
		} elseif (
			!preg_match('/[a-zA-Z]/', $password) ||
			!preg_match('/[0-9]/', $password) ||
			!preg_match('/[^a-zA-Z0-9]/', $password)
		) {
			$pesan = "Kata sandi wajib kombinasi huruf, angka, dan karakter spesial!";
		} else {
			// cek apakah email sudah dipakai
			$cek = mysqli_query($koneksi, "SELECT id_akun FROM akun WHERE email = '$email'");

			if (mysqli_num_rows($cek) > 0) {
				$pesan = "Email sudah terdaftar!";
			} else {
				// password diacak dulu sebelum disimpan
				$hash = password_hash($password, PASSWORD_DEFAULT);

				// kelas yang dipilih siswa (kalau belum ada kelas di database, diisi NULL)
				if ($id_kelas > 0) {
					$kelas_sql = $id_kelas;
				} else {
					$kelas_sql = "NULL";
				}

				$query = "INSERT INTO akun(nama, email, password, role, nomor_induk, id_kelas) VALUES ('$nama', '$email', '$hash', '$role', '$nomor_induk', $kelas_sql)";

				if (mysqli_query($koneksi, $query)) {
					header("Location:login.php?daftar=berhasil");
					exit();
				} else {
					$pesan = "Terjadi Kesalahan: ".mysqli_error($koneksi);
				}
			}
		}
	}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar | Mindora</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&family=Bricolage+Grotesque:wght@700;800&display=swap" rel="stylesheet">
  <link href="assets/css/style1.css" rel="stylesheet">
  <!-- <link href="assets/css/tema-gelap.css" rel="stylesheet"> -->
  <link rel="icon" href="assets/image/mindora-light.png" type="image/x-icon">
</head>

<body class="bg-body-tertiary d-flex flex-column min-vh-100 mt-auto">
  <div class="container py-4">
    <div class="card mx-auto mt-3" style="max-width:500px">
      <div class="card-body px-4 pt-4">
        <div class="d-flex flex-wrap justify-content-center navbar-brand fw-bold fs-4 p-2">
          <img src="assets/image/mindora-light.png" alt="Logo Mindora" width="60" class="d-inline-block align-text-top px-2">
          <h2 class="p-0 m-0 d-flex align-items-end">Mindora | Daftar</h2>
        </div>

        <p class="text-body-secondary text-center mb-4">Salam semangat! Buat akun Mindora mu!</p>
        <?php
          if ($pesan != "") {
            echo "<p class='alert alert-danger text-center'>$pesan</p>";
          }
        ?>
        <form action="register.php" method="post" class="vstack gap-3">
          <div class="row">
            <div class="col-sm-12">
              <label class="form-label" for="r-nama">Nama lengkap</label>
              <input class="form-control" id="r-nama" name="nama" required autocomplete="name" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
            </div>
          </div>
          
          <div class="row g-3">
            <div class="col-sm-6">
              <label class="form-label" for="r-email">Email</label>
              <input class="form-control" id="r-email" name="email" type="email" required autocomplete="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            
            <div class="col-sm-6">
              <label class="form-label" for="r-pw">Kata sandi</label>
              <input class="form-control" id="r-pw" name="password" type="password" required minlength="8" autocomplete="new-password">
            </div>
          </div>

          <div class="row g-3">
            <div class="col-sm-6">
              <label class="form-label" for="r-kelas">Kelas</label>
              <select class="form-select" id="r-kelas" name="id_kelas" required>
                <option value="">Pilih kelas</option>
                <?php
                  $kelas_terpilih = (int) ($_POST['id_kelas'] ?? 0);
                  foreach ($daftar_kelas as $k) {
                    $selected = ($kelas_terpilih === (int) $k['id_kelas']) ? "selected" : "";
                    echo "<option value='$k[id_kelas]' $selected>$k[nama_kelas]</option>";
                  }
                ?>
              </select>
            </div>

            <div class="col-sm-6">
              <label class="form-label" for="r-induk">NIS (Nomor Induk Siswa)</label>
              <input class="form-control" id="r-induk" name="nomor_induk" maxlength="30" required value="<?= htmlspecialchars($_POST['nomor_induk'] ?? '') ?>">
            </div>
          </div>

          <button class="btn btn-primary" type="submit" name="btnDaftar">Daftar</button>
        </form>
      </div>

      <div class="d-flex justify-content-center px-4 pb-4">
        <p class="ps-2 py-2 mb-0">Sudah punya akun?</p>
        <a class="btn btn-link py-2 pe-2" href="login.php"> Masuk</a>
      </div>
    </div>
  </div>
</body>

</html>