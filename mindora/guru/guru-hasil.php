<?php
    require_once("../includes/koneksi.php");
    require_once("../includes/fungsi.php");

    // halaman ini hanya untuk guru yang sudah login
    if (empty($_SESSION['role']) || $_SESSION['role'] != 'guru') {
        header("Location:../login.php");
        exit();
    }

    $id_guru = $_SESSION['id_akun'];

    if (!isset($_GET['id'])) {
        header("Location:guru-kuis.php");
        exit();
    }
    $id = (int) $_GET['id'];

    // kuis harus milik guru ini
    $ambil = mysqli_query($koneksi, "SELECT kuis.*, kelas.nama_kelas, mapel.nama_mapel FROM kuis
                                     JOIN kelas ON kelas.id_kelas = kuis.id_kelas
                                     JOIN mapel ON mapel.id_mapel = kuis.id_mapel
                                     WHERE kuis.id_kuis = $id AND kuis.id_guru = $id_guru");
    $kuis = mysqli_fetch_array($ambil);

    if (!$kuis) {
        header("Location:guru-kuis.php");
        exit();
    }

    // siswa yang sudah mengerjakan
    $hasil = mysqli_query($koneksi, "SELECT percobaan_kuis.*, akun.nama FROM percobaan_kuis
                                     JOIN akun ON akun.id_akun = percobaan_kuis.id_siswa
                                     WHERE percobaan_kuis.id_kuis = $id AND percobaan_kuis.waktu_selesai IS NOT NULL
                                     ORDER BY percobaan_kuis.waktu_selesai DESC");
    $jlh_kerja = mysqli_num_rows($hasil);

    $rata = hitung($koneksi, "SELECT IFNULL(ROUND(AVG(nilai)), 0) AS jumlah FROM percobaan_kuis WHERE id_kuis = $id AND waktu_selesai IS NOT NULL");

    // siswa di kelas ini yang belum mengerjakan
    $belum = mysqli_query($koneksi, "SELECT nama FROM akun
                                     WHERE role = 'siswa' AND status_akun = 'aktif' AND id_kelas = $kuis[id_kelas]
                                     AND id_akun NOT IN (SELECT id_siswa FROM percobaan_kuis WHERE id_kuis = $id)
                                     ORDER BY nama");
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hasil kuis | Mindora</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&family=Bricolage+Grotesque:wght@700;800&display=swap" rel="stylesheet">
  <link href="../assets/css/style1.css" rel="stylesheet">
  <link id="css-tema" href="<?= ($_COOKIE['tema'] ?? '') === 'gelap' ? '../assets/css/tema-gelap.css' : '' ?>" rel="stylesheet">
  <link id="favicon" rel="icon" href="../assets/image/<?= ($_COOKIE['tema'] ?? '') === 'gelap' ? 'mindora-dark.png' : 'mindora-light.png' ?>" type="image/x-icon">
</head>

<body class="bg-body-tertiary d-flex flex-column min-vh-100">
  <?php
    include("../includes/header.php");
  ?>

  <div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <ul class="nav nav-tabs">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="guru-profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="guru-materi.php">Materi</a></li>
        <li class="nav-item"><a class="nav-link active" href="guru-kuis.php">Soal &amp; kuis</a></li>
      </ul>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h2 class="h3 fw-bold mb-1">Hasil: <?php echo h($kuis['judul']); ?></h2>
        <p class="text-body-secondary m-0"><?php echo h($kuis['nama_mapel']); ?> &middot; Kelas <?php echo h($kuis['nama_kelas']); ?></p>
      </div>
      <a class="btn btn-outline-secondary" href="guru-kuis.php">Kembali</a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 g-3 mb-3">
      <div class="col">
        <div class="card card-body">
          <div class="fs-2 fw-bold text-primary"><?php echo $jlh_kerja; ?></div>
          <div class="text-body-secondary">Siswa sudah mengerjakan</div>
        </div>
      </div>
      <div class="col">
        <div class="card card-body">
          <div class="fs-2 fw-bold text-primary"><?php echo $rata; ?></div>
          <div class="text-body-secondary">Rata-rata nilai</div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th>Nama Siswa</th>
                <th>Selesai</th>
                <th>Skor</th>
                <th class="text-end">Nilai</th>
              </tr>
            </thead>
            <tbody>
              <?php
                if ((int) $jlh_kerja == 0 || !$hasil) {
                  echo "<tr><td colspan='4' class='text-center text-body-secondary py-4'>Belum ada siswa yang mengerjakan kuis ini.</td></tr>";
                } else {
                  foreach ($hasil as $data) {
                    $nama = h($data['nama'] ?? '');
                    $waktu = !empty($data['waktu_selesai']) ? h(tampil_waktu($data['waktu_selesai'])) : '-';
                    $benar = (int) ($data['jumlah_benar'] ?? 0);
                    $soal = (int) ($data['jumlah_soal'] ?? 0);
                    $nilai = round((float) ($data['nilai'] ?? 0));

                    echo "<tr>";
                    echo "<td class='fw-semibold'>$nama</td>";
                    echo "<td class='text-body-secondary small'>$waktu</td>";
                    echo "<td class='text-body-secondary small'>$benar dari $soal benar</td>";
                    echo "<td class='text-end fw-bold text-primary'>$nilai</td>";
                    echo "</tr>";
                  }
                }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <?php if (mysqli_num_rows($belum) > 0) { ?>
    <div class="card mt-3">
      <div class="card-body">
        <h3 class="h6 fw-bold">Belum mengerjakan (<?php echo mysqli_num_rows($belum); ?>)</h3>
        <p class="mb-0 text-body-secondary">
          <?php
            $nama_belum = array();
            foreach ($belum as $b) { $nama_belum[] = h($b['nama']); }
            echo implode(", ", $nama_belum);
          ?>
        </p>
      </div>
    </div>
    <?php } ?>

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
