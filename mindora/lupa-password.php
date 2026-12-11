<?php
	require_once("includes/koneksi.php");

	// kalau sudah login, tidak perlu di sini
	if (!empty($_SESSION['role'])) {
		header("Location:index.php");
		exit();
	}

	$pesan = "";

	if (isset($_POST['btnReset'])) {
		$email = mysqli_real_escape_string($koneksi, strtolower(trim($_POST['email'])));
		$nomor_induk = trim($_POST['nomor_induk']);
		$baru = $_POST['password'];
		$konfirmasi = $_POST['konfirmasi'];

		// hitung percobaan gagal supaya NIS/NIP tidak bisa ditebak terus-menerus
		if (!isset($_SESSION['gagal_reset'])) {
			$_SESSION['gagal_reset'] = 0;
		}

		if ($_SESSION['gagal_reset'] >= 5) {
			$pesan = "Terlalu banyak percobaan. Silakan hubungi administrator.";
		} elseif (strlen($baru) < 6) {
			$pesan = "Kata sandi baru minimal 6 karakter!";
		} elseif ($baru != $konfirmasi) {
			$pesan = "Konfirmasi kata sandi tidak sama!";
		} else {
			// akun admin tidak bisa direset lewat halaman ini
			$query = mysqli_query($koneksi, "SELECT * FROM akun WHERE email = '$email' AND role != 'admin' AND status_akun = 'aktif'");
			$row = mysqli_fetch_array($query);

			// email harus ada DAN NIS/NIP-nya harus cocok
			if ($row && $row['nomor_induk'] != "" && $row['nomor_induk'] == $nomor_induk) {
				$hash = password_hash($baru, PASSWORD_DEFAULT);
				mysqli_query($koneksi, "UPDATE akun SET password = '$hash' WHERE id_akun = $row[id_akun]");

				unset($_SESSION['gagal_reset']);
				header("Location:login.php?reset=berhasil");
				exit();
			} else {
				$_SESSION['gagal_reset']++;
				$pesan = "Email dan NIS / NIP tidak cocok. Jika masih gagal, hubungi administrator.";
			}
		}
	}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lupa Kata Sandi | Mindora</title>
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

      <div class="card-body px-4 pt-4 pb-2">
        <div class="d-flex flex-wrap justify-content-center navbar-brand fw-bold fs-4 p-2">
          <img src="assets/image/mindora-light.png" alt="Logo Mindora" width="60" class="d-inline-block align-text-top px-2">
          <h2 class="p-0 m-0 d-flex align-items-end">Mindora | Lupa Sandi</h2>
        </div>
        <p class="text-body-secondary text-center mb-4">Isi email dan NIS / NIP yang Anda daftarkan, lalu buat kata sandi baru.</p>

        <?php
          if ($pesan != "") {
            echo "<p class='alert alert-danger text-center'>$pesan</p>";
          }
        ?>

        <form action="lupa-password.php" method="post" class="vstack gap-3">
          <div>
            <label class="form-label" for="f-email">Email</label>
            <input class="form-control" id="f-email" name="email" type="email" required autocomplete="email">
          </div>
          <div>
            <label class="form-label" for="f-induk">NIS / NIP</label>
            <input class="form-control" id="f-induk" name="nomor_induk" required>
          </div>

          <div class="row">
            <div class="col-sm-6">
              <label class="form-label" for="f-pw">Kata sandi baru</label>
              <input class="form-control" id="f-pw" name="password" type="password" required minlength="6" autocomplete="new-password">
            </div>
            <div class="col-sm-6">
              <label class="form-label" for="f-pw2">Ulangi kata sandi baru</label>
              <input class="form-control" id="f-pw2" name="konfirmasi" type="password" required minlength="6" autocomplete="new-password">
            </div>
          </div>
          <button class="btn btn-primary" type="submit" name="btnReset">Ubah kata sandi</button>
        </form>
      </div>

      <div class="d-flex justify-content-center px-4 pb-4">
        <p class="ps-2 py-2 mb-0">Ingat kata sandi?</p>
        <a class="btn btn-link py-2 pe-2" href="login.php"> Kembali</a>
      </div>
    </div>
  </div>  
</body>
</html>
