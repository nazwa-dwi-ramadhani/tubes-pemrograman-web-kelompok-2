<?php
    require_once("../includes/koneksi.php");
    require_once("../includes/fungsi.php");

    // halaman ini hanya untuk admin yang sudah login
    if (empty($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        header("Location:../login.php");
        exit();
    }

    $pesan = "";
    $tipe = "success";

    // ----- tambah kelas -----
    if (isset($_POST['btnTambahKelas'])) {
        $nama = trim($_POST['nama_kelas']);
        $nama_db = mysqli_real_escape_string($koneksi, $nama);

        if ($nama == "") {
            $pesan = "Nama kelas tidak boleh kosong!";
            $tipe = "danger";
        } elseif (hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM kelas WHERE nama_kelas = '$nama_db'") > 0) {
            $pesan = "Kelas tersebut sudah ada!";
            $tipe = "danger";
        } else {
            mysqli_query($koneksi, "INSERT INTO kelas(nama_kelas) VALUES ('$nama_db')");
            $pesan = "Kelas berhasil ditambahkan.";
        }
    }

    // ----- tambah mata pelajaran -----
    if (isset($_POST['btnTambahMapel'])) {
        $nama = trim($_POST['nama_mapel']);
        $nama_db = mysqli_real_escape_string($koneksi, $nama);

        if ($nama == "") {
            $pesan = "Nama mata pelajaran tidak boleh kosong!";
            $tipe = "danger";
        } elseif (hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM mapel WHERE nama_mapel = '$nama_db'") > 0) {
            $pesan = "Mata pelajaran tersebut sudah ada!";
            $tipe = "danger";
        } else {
            mysqli_query($koneksi, "INSERT INTO mapel(nama_mapel) VALUES ('$nama_db')");
            $pesan = "Mata pelajaran berhasil ditambahkan.";
        }
    }

    // ----- hapus kelas / mapel (gagal kalau sudah dipakai materi atau kuis) -----
    if (isset($_POST['btnHapusKelas']) || isset($_POST['btnHapusMapel'])) {
        $id = (int) $_POST['id'];

        if (isset($_POST['btnHapusKelas'])) {
            $sql = "DELETE FROM kelas WHERE id_kelas = $id";
        } else {
            $sql = "DELETE FROM mapel WHERE id_mapel = $id";
        }

        try {
            $hapus = mysqli_query($koneksi, $sql);
        } catch (mysqli_sql_exception $e) {
            $hapus = false;
        }

        if ($hapus) {
            $pesan = "Data berhasil dihapus.";
        } else {
            $pesan = "Data tidak bisa dihapus karena sudah dipakai oleh materi atau kuis.";
            $tipe = "danger";
        }
    }

    $daftar_kelas = mysqli_query($koneksi, "SELECT kelas.*, (SELECT COUNT(*) FROM akun WHERE akun.id_kelas = kelas.id_kelas) AS jlh_siswa
                                            FROM kelas ORDER BY nama_kelas");
    $daftar_mapel = mysqli_query($koneksi, "SELECT mapel.*, (SELECT COUNT(*) FROM materi WHERE materi.id_mapel = mapel.id_mapel) AS jlh_materi
                                            FROM mapel ORDER BY nama_mapel");
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kelas & Mapel | Mindora</title>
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
        <li class="nav-item"><a class="nav-link active" href="kelas-mapel.php">Master Data</a></li>
        <li class="nav-item"><a class="nav-link" href="moderasi.php">Konten</a></li>
        <li class="nav-item"><a class="nav-link" href="kata-terlarang.php">Filter Kata</a></li>
        <li class="nav-item"><a class="nav-link" href="pengguna.php">Pengguna</a></li>

      </ul>
    </div>

    <h2 class="h3 fw-bold mb-1">Kelas &amp; Mata pelajaran</h2>
    <p class="text-body-secondary mb-3">Kelas dan mata pelajaran yang akan dipilih siswa dan guru.</p>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-$tipe text-center'>$pesan</p>";
      }
    ?>

    <div class="row g-3">
      <div class="col-lg-6">
        <div class="card card-body vstack gap-3">
          <h3 class="h5 fw-bold m-0">Kelas</h3>
          <form method="POST" class="d-flex gap-2">
            <input class="form-control" name="nama_kelas" maxlength="20" placeholder="Contoh: XII-2" aria-label="Nama kelas" required>
            <button class="btn btn-primary text-nowrap" type="submit" name="btnTambahKelas">+ Tambah</button>
          </form>
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <tr><th>Kelas</th><th>Siswa</th><th></th></tr>
              <?php
                foreach ($daftar_kelas as $data) {
                  echo "<tr><td class='fw-semibold'>" . h($data['nama_kelas']) . "</td><td>$data[jlh_siswa]</td>
                        <td class='text-end'><form onsubmit=\"return confirm('Hapus kelas ini?')\" method='POST'>
                        <input type='hidden' name='id' value='$data[id_kelas]'>
                        <button class='btn btn-sm btn-soft-danger' type='submit' name='btnHapusKelas'>Hapus</button></form></td></tr>";
                }
              ?>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card card-body vstack gap-3">
          <h3 class="h5 fw-bold m-0">Mata pelajaran</h3>
          <form method="POST" class="d-flex gap-2">
            <input class="form-control" name="nama_mapel" maxlength="80" placeholder="Contoh: Fisika" aria-label="Nama mata pelajaran" required>
            <button class="btn btn-primary text-nowrap" type="submit" name="btnTambahMapel">+ Tambah</button>
          </form>
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <tr><th>Mata pelajaran</th><th>Materi</th><th></th></tr>
              <?php
                foreach ($daftar_mapel as $data) {
                  echo "<tr><td class='fw-semibold'>" . h($data['nama_mapel']) . "</td><td>$data[jlh_materi]</td>
                        <td class='text-end'><form onsubmit=\"return confirm('Hapus mata pelajaran ini?')\" method='POST'>
                        <input type='hidden' name='id' value='$data[id_mapel]'>
                        <button class='btn btn-sm btn-soft-danger' type='submit' name='btnHapusMapel'>Hapus</button></form></td></tr>";
                }
              ?>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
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
