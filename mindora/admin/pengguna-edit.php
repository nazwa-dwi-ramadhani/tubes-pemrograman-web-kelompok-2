<?php
    require_once("../includes/koneksi.php");
    require_once("../includes/fungsi.php");

    // halaman ini hanya untuk admin yang sudah login
    if (empty($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        header("Location:../login.php");
        exit();
    }

    $pesan = "";

    // id pengguna yang diubah (dari link ?id=...)
    if (!isset($_GET['id']) && !isset($_POST['id'])) {
        header("Location:pengguna.php");
        exit();
    }
    if (isset($_POST['id'])) {
        $id = (int) $_POST['id'];
    } else {
        $id = (int) $_GET['id'];
    }

    $ambil = mysqli_query($koneksi, "SELECT * FROM akun WHERE id_akun = $id");
    $data = mysqli_fetch_array($ambil);

    if (!$data) {
        header("Location:pengguna.php");
        exit();
    }

    $diri_sendiri = ($id == $_SESSION['id_akun']);
    $daftar_kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas");

    // isian form diambil dari database dulu
    $nama = $data['nama']; $email = $data['email']; $role = $data['role'];
    $nomor_induk = $data['nomor_induk']; $id_kelas = (int) $data['id_kelas']; $status_akun = $data['status_akun'];

    if (isset($_POST['btnUpdate'])) {
        $nama = trim($_POST['nama']);
        $email = strtolower(trim($_POST['email']));
        $password = $_POST['password'];            // boleh kosong = tidak diganti
        $role = $_POST['role'];
        $nomor_induk = trim($_POST['nomor_induk']);
        $id_kelas = (int) $_POST['id_kelas'];
        $status_akun = $_POST['status_akun'];

        $nama_db = mysqli_real_escape_string($koneksi, $nama);
        $email_db = mysqli_real_escape_string($koneksi, $email);
        $induk_db = mysqli_real_escape_string($koneksi, $nomor_induk);

        if ($nama == "" || $email == "") {
            $pesan = "Nama dan email wajib diisi!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = "Format email tidak valid!";
        } elseif ($password != "" && strlen($password) < 6) {
            $pesan = "Kata sandi baru minimal 6 karakter!";
        } elseif (!in_array($role, array('admin', 'guru', 'siswa'))) {
            $pesan = "Role tidak valid!";
        } elseif ($status_akun != 'aktif' && $status_akun != 'nonaktif') {
            $pesan = "Status tidak valid!";
        } elseif ($diri_sendiri && ($role != 'admin' || $status_akun != 'aktif')) {
            $pesan = "Anda tidak bisa mengubah role atau menonaktifkan akun sendiri!";
        } else {
            // email tidak boleh sama dengan pengguna lain
            $cek = mysqli_query($koneksi, "SELECT id_akun FROM akun WHERE email = '$email_db' AND id_akun != $id");

            if (mysqli_num_rows($cek) > 0) {
                $pesan = "Email sudah dipakai pengguna lain!";
            } else {
                if ($role == 'siswa' && $id_kelas > 0) {
                    $kelas_sql = $id_kelas;
                } else {
                    $kelas_sql = "NULL";
                }

                // password hanya diubah kalau kolomnya diisi
                $set_password = "";
                if ($password != "") {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $set_password = ", password = '$hash'";
                }

                $query = "UPDATE akun SET nama = '$nama_db', email = '$email_db', role = '$role',
                          status_akun = '$status_akun', nomor_induk = '$induk_db', id_kelas = $kelas_sql
                          $set_password WHERE id_akun = $id";

                if (mysqli_query($koneksi, $query)) {
                    header("Location:pengguna.php?pesan=ubah");
                    exit();
                } else {
                    $pesan = "Terjadi Kesalahan: " . mysqli_error($koneksi);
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
  <title>Ubah Pengguna | Mindora</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&family=Bricolage+Grotesque:wght@700;800&display=swap" rel="stylesheet">
  <link href="../assets/css/style1.css" rel="stylesheet">
  <link id="css-tema" href="<?= ($_COOKIE['tema'] ?? '') === 'gelap' ? '../assets/css/tema-gelap.css' : '' ?>" rel="stylesheet">
  <link id="favicon" rel="icon" href="../assets/image/<?= ($_COOKIE['tema'] ?? '') === 'gelap' ? 'mindora-dark.png' : 'mindora-light.png' ?>" type="image/x-icon">
</head>

<body class="bg-body-tertiary d-flex flex-column min-vh-100">

  <?php include("../includes/header.php"); ?>

  <div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <ul class="nav nav-tabs">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="kelas-mapel.php">Master Data</a></li>
        <li class="nav-item"><a class="nav-link" href="moderasi.php">Konten</a></li>
        <li class="nav-item"><a class="nav-link" href="kata-terlarang.php">Filter Kata</a></li>
        <li class="nav-item"><a class="nav-link active" href="pengguna.php">Pengguna</a></li>
      </ul>
    </div>

    <h2 class="h3 fw-bold mb-3">Ubah pengguna</h2>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-danger text-center'>" . h($pesan) . "</p>";
      }
    ?>

    <form action="pengguna-edit.php" method="post" class="card card-body vstack gap-3">
      <input type="hidden" name="id" value="<?php echo $id; ?>">
      <div>
        <label class="form-label" for="u-nama">Nama lengkap</label>
        <input class="form-control" id="u-nama" name="nama" required maxlength="100" value="<?php echo h($nama); ?>">
      </div>
      <div class="row g-3">
        <div class="col-sm-6">
          <label class="form-label" for="u-email">Email</label>
          <input class="form-control" id="u-email" name="email" type="email" required maxlength="150" value="<?php echo h($email); ?>">
        </div>
        <div class="col-sm-6">
          <label class="form-label" for="u-pw">Kata sandi baru</label>
          <input class="form-control" id="u-pw" name="password" type="password" minlength="6" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah">
          <div class="form-text">Dipakai juga untuk mereset kata sandi pengguna yang lupa.</div>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-sm-6">
          <label class="form-label" for="u-role">Role</label>
          <select class="form-select" id="u-role" name="role">
            <option value="siswa" <?php if ($role == 'siswa') echo "selected"; ?>>Siswa</option>
            <option value="guru" <?php if ($role == 'guru') echo "selected"; ?>>Guru</option>
            <option value="admin" <?php if ($role == 'admin') echo "selected"; ?>>Admin</option>
          </select>
        </div>
        <div class="col-sm-6">
          <label class="form-label" for="u-status">Status akun</label>
          <select class="form-select" id="u-status" name="status_akun">
            <option value="aktif" <?php if ($status_akun == 'aktif') echo "selected"; ?>>Aktif</option>
            <option value="nonaktif" <?php if ($status_akun == 'nonaktif') echo "selected"; ?>>Nonaktif</option>
          </select>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-sm-6">
          <label class="form-label" for="u-induk">NIS / NIP (opsional)</label>
          <input class="form-control" id="u-induk" name="nomor_induk" maxlength="30" value="<?php echo h($nomor_induk); ?>">
        </div>
        <div class="col-sm-6" id="blok-kelas">
          <label class="form-label" for="u-kelas">Kelas (khusus siswa)</label>
          <select class="form-select" id="u-kelas" name="id_kelas">
            <option value="0">Belum dipilih</option>
            <?php
              foreach ($daftar_kelas as $k) {
                $dipilih = "";
                if ($id_kelas == $k['id_kelas']) { $dipilih = "selected"; }
                echo "<option value='$k[id_kelas]' $dipilih>" . h($k['nama_kelas']) . "</option>";
              }
            ?>
          </select>
        </div>
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="pengguna.php">Batal</a>
        <button class="btn btn-primary" type="submit" name="btnUpdate">Simpan perubahan</button>
      </div>
    </form>
  </div>
  <script>
    // pilihan kelas hanya tampil untuk siswa
    var blokKelas = document.getElementById('blok-kelas');
    var pilihRole = document.getElementById('u-role');
    function aturKelas() {
      blokKelas.style.display = (pilihRole.value == 'siswa') ? '' : 'none';
    }
    pilihRole.addEventListener('change', aturKelas);
    aturKelas();
  </script>
  <?php include("../includes/footer.php"); ?>
</body>

<script>
  document.getElementById('btnTema').onclick = function () {
    const sekarangGelap = document.cookie.includes('tema=gelap');
    document.cookie = 'tema=' + (sekarangGelap ? 'terang' : 'gelap') + '; path=/; max-age=31536000';
    location.reload();
  };
</script>

</html>
