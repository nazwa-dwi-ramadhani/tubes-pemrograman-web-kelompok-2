<?php
    require_once("../includes/koneksi.php");
    require_once("../includes/fungsi.php");

    // halaman ini hanya untuk admin yang sudah login
    if (empty($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        header("Location:../login.php");
        exit();
    }

    // ----- data untuk kartu ringkasan -----
    $jlh_mapel    = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM mapel");
    $jlh_guru     = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM akun WHERE role = 'guru'");
    $jlh_siswa    = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM akun WHERE role = 'siswa'");
    $jlh_materi   = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM materi");
    $jlh_kuis     = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM kuis");
    $jlh_tersembunyi = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM komentar WHERE status = 'tersembunyi'");
    $jlh_kata     = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM kata_terlarang");

    // 5 pengguna terbaru
    $terbaru = mysqli_query($koneksi, "SELECT * FROM akun ORDER BY id_akun DESC LIMIT 3");
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | Mindora</title>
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
        <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="kelas-mapel.php">Master Data</a></li>
        <li class="nav-item"><a class="nav-link" href="moderasi.php">Konten</a></li>
        <li class="nav-item"><a class="nav-link" href="kata-terlarang.php">Filter Kata</a></li>
        <li class="nav-item"><a class="nav-link" href="pengguna.php">Pengguna</a></li>
      </ul>
    </div>

    <h2 class="h3 fw-bold mb-3">Dashboard</h2>
    <div class="row row-cols-1 row-cols-sm-3 g-3 mb-4">
      <div class="col">
        <div class="card card-body">
          <div class="fs-2 fw-bold text-primary"><?php echo $jlh_mapel; ?></div>
          <div class="text-body-secondary">Mata Pelajaran</div>
        </div>
      </div>

      <div class="col">
        <div class="card card-body">
          <div class="fs-2 fw-bold text-primary"><?php echo $jlh_guru; ?></div>
          <div class="text-body-secondary">Tenaga Pengajar</div>
        </div>
      </div>

      <div class="col">
        <div class="card card-body">
          <div class="fs-2 fw-bold text-primary"><?php echo $jlh_siswa; ?></div>
          <div class="text-body-secondary">Siswa</div>
        </div>
      </div>

      <div class="col">
        <div class="card card-body">
          <div class="fs-2 fw-bold text-primary"><?php echo $jlh_materi; ?></div>
          <div class="text-body-secondary">Materi Diunggah</div>
        </div>
      </div>

      <div class="col">
        <div class="card card-body">
          <div class="fs-2 fw-bold text-primary"><?php echo $jlh_kuis; ?></div>
          <div class="text-body-secondary">Kuis</div>
        </div>
      </div>

      <div class="col">
        <div class="card card-body">
          <div class="fs-2 fw-bold text-primary"><?php echo $jlh_tersembunyi; ?></div>
          <div class="text-body-secondary">Komentar Tersembunyi</div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-lg-8">
        <div class="card h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h3 class="h5 fw-bold m-0">Pengguna terbaru</h3>
              <a class="btn btn-sm btn-soft" href="pengguna.php">Lihat semua</a>
            </div>
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <tr><th>Nama</th><th>Email</th><th>Role</th><th>Bergabung</th></tr>
                <?php
                  foreach ($terbaru as $data) {
                    echo "<tr>";
                    echo "<td>" . h($data['nama']) . "</td>";
                    echo "<td>" . h($data['email']) . "</td>";
                    echo "<td><span class='badge text-bg-primary'>" . h(ucfirst($data['role'])) . "</span></td>";
                    echo "<td>" . date("d-m-Y", strtotime($data['created_at'])) . "</td>";
                    echo "</tr>";
                  }
                ?>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4 vstack gap-3">
        <div class="card">
          <div class="card-body d-flex flex-column">
            <h3 class="h5 fw-bold">Filter konten</h3>
            <p class="text-body-secondary mb-3">
              Komentar yang memuat kata terlarang otomatis disembunyikan.
              Ada <b class="text-primary"><?php echo $jlh_tersembunyi; ?></b> komentar tersembunyi dan
              <b class="text-primary"><?php echo $jlh_kata; ?></b> kata terlarang di dalam daftar.
            </p>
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
