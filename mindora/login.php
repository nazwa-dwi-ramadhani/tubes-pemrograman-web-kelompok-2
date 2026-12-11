<?php
	require_once("includes/koneksi.php");

	// kalau sudah login, langsung arahkan ke dashboard sesuai role
	if (!empty($_SESSION['role'])) {
		if ($_SESSION['role'] == 'admin') {
			header("Location:admin/index.php");
		} elseif ($_SESSION['role'] == 'guru') {
			header("Location:guru/index.php");
		} else {
			header("Location:murid/index.php");
		}
		exit();
	}

	$pesan = "";

	if (isset($_POST['btnLogin'])) {
		$email_login = mysqli_real_escape_string($koneksi, $_POST['email']);
		$pass_login = $_POST['password'];

		// cari akun berdasarkan email
		$sql = "SELECT * FROM akun WHERE email = '$email_login'";
		$query = mysqli_query($koneksi, $sql);

		if (!$query) {
			die("Query gagal".mysqli_error($koneksi));
		}

		$row = mysqli_fetch_array($query);

		// cocokkan password yang diketik dengan password (hash) di database
		if ($row && password_verify($pass_login, $row['password'])) {

			if ($row['status_akun'] == 'nonaktif') {
				$pesan = "Akun Anda dinonaktifkan. Hubungi administrator.";
			} else {
				// simpan data penting ke session
				$_SESSION['id_akun'] = $row['id_akun'];
				$_SESSION['email'] = $row['email'];
				$_SESSION['nama'] = $row['nama'];
				$_SESSION['role'] = $row['role'];

				// arahkan sesuai role
				if ($row['role'] == 'admin') {
					header("Location:admin/index.php");
				} elseif ($row['role'] == 'guru') {
					header("Location:guru/index.php");
				} else {
					header("Location:murid/index.php");
				}
				exit();
			}
		} else {
			$pesan = "Email atau Password Salah!";
		}
	}
?>

<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk | Mindora</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&family=Bricolage+Grotesque:wght@700;800&display=swap" rel="stylesheet">
  <link href="assets/css/style1.css" rel="stylesheet">
  <!-- <link href="assets/css/tema-gelap.css" rel="stylesheet"> -->
  <link rel="icon" href="assets/image/mindora-light.png" type="image/x-icon">
</head>

<body class="bg-body-tertiary d-flex flex-column min-vh-100 mt-auto">
  <div class="container p-4">

    <div class="card mx-auto mt-3" style="max-width:440px">
      <div class="card-body px-4 pt-4 pb-2">
        <div class="d-flex flex-wrap justify-content-center navbar-brand fw-bold fs-4 p-2">
          <img src="assets/image/mindora-light.png" alt="Logo Mindora" width="60" class="d-inline-block align-text-top px-2">
          <h2 class="p-0 m-0 d-flex align-items-end">Mindora | Masuk</h2>
        </div>
        <p class="text-body-secondary text-center mb-4">Masuk untuk melihat progress pembelajaran.</p>
        <?php
          if ($pesan != "") {
            echo "<p class='alert alert-danger text-center'>$pesan</p>";
          }
          if (isset($_GET['reset'])) {
            echo "<p class='alert alert-success text-center'>Kata sandi berhasil diubah, silakan masuk.</p>";
          }
          if (isset($_GET['daftar'])) {
            echo "<p class='alert alert-success text-center'>Registrasi berhasil, silakan masuk.</p>";
          }
        ?>
        
        <form action="login.php" method="post" class="vstack gap-3">
          <div>
            <label class="form-label" for="l-email">Email</label>
            <input class="form-control" id="l-email" name="email" type="email" required autocomplete="email">
            <div class="invalid-feedback">
							Email tidak valid
						</div>
          </div>
          
          <div>
            <label class="form-label" for="l-pw">Kata sandi</label>
            <input class="form-control" id="l-pw" name="password" type="password" required minlength="6" autocomplete="current-password">
            <div class="invalid-feedback">
              Kata sandi wajib diisi
						</div>
          </div>
          
          <div class="text-end small"><a href="lupa-password.php">Lupa kata sandi?</a></div>
          <button class="btn btn-primary" type="submit" name="btnLogin">Masuk</button>
        </form>
      </div>

      <div class="d-flex justify-content-center px-4 pb-4">
        <p class="ps-2 py-2 mb-0">Belum punya akun?</p>
        <a class="btn btn-link py-2 pe-2" href="register.php"> Daftar</a>
      </div>
    </div>

  </div>
</body>

</html>