<?php
    require_once("../includes/koneksi.php");
    require_once("../includes/fungsi.php");

    // halaman ini hanya untuk siswa yang sudah login
    if (empty($_SESSION['role']) || $_SESSION['role'] != 'siswa' || empty($_SESSION['id_akun'])) {
        header("Location:../login.php");
        exit();
    }

    $id_siswa = (int) $_SESSION['id_akun'];
    $saya = ambil_akun($koneksi, $id_siswa);
    $id_kelas = (int) ($saya['id_kelas'] ?? 0);

    // pesan setelah selesai mengerjakan kuis
    $pesan = "";
    if (isset($_GET['selesai'])) {
        $id_selesai = (int) $_GET['selesai'];
        $q = mysqli_query($koneksi, "SELECT * FROM percobaan_kuis WHERE id_kuis = $id_selesai AND id_siswa = $id_siswa");
        $hasil = mysqli_fetch_array($q);

        if ($hasil) {
            $pesan = "Kuis selesai! Nilai Anda <b>" . round($hasil['nilai']) . "</b> (" . $hasil['jumlah_benar'] . " dari " . $hasil['jumlah_soal'] . " soal benar).";
        }
    }

    $daftar = null;
    if ($id_kelas > 0) {
        // kuis aktif untuk kelas ini + kuis yang sudah pernah dikerjakan
        $daftar = mysqli_query($koneksi, "SELECT kuis.*, mapel.nama_mapel, akun.nama AS nama_guru,
            (SELECT COUNT(*) FROM soal WHERE soal.id_kuis = kuis.id_kuis) AS jlh_soal,
            p.nilai, p.id_percobaan
            FROM kuis
            JOIN mapel ON mapel.id_mapel = kuis.id_mapel
            JOIN akun ON akun.id_akun = kuis.id_guru
            LEFT JOIN percobaan_kuis p ON p.id_kuis = kuis.id_kuis AND p.id_siswa = $id_siswa
            WHERE kuis.id_kelas = $id_kelas AND (kuis.status = 'aktif' OR p.id_percobaan IS NOT NULL)
            ORDER BY kuis.id_kuis DESC");
    }
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kuis | Mindora</title>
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
        <li class="nav-item"><a class="nav-link" href="murid-profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="murid-materi.php">Materi &amp; Diskusi</a></li>
        <li class="nav-item"><a class="nav-link active" href="murid-kuis.php">Kuis</a></li>
      </ul>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h2 class="h3 fw-bold mb-1">Kuis</h2>
      </div>
    </div>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-success text-center'>$pesan</p>";
      }
    ?>

    <?php if ($id_kelas == 0) { ?>
      <p class="alert alert-warning">Kelas Anda belum diatur, jadi kuis belum bisa ditampilkan. Silakan hubungi administrator.</p>
    <?php } else {
      if (!$daftar || mysqli_num_rows($daftar) == 0) {
        echo "<p class='text-body-secondary'>Belum ada kuis untuk kelas Anda.</p>";
      }
    ?>

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
      <?php if ($daftar) { foreach ($daftar as $data) { ?>
      <div class="col">
        <div class="card h-100">
          <div class="card-body d-flex flex-column">
            <div class="d-flex flex-wrap gap-2 align-items-center">
              <span class="mapel align-self-start" style="--h:<?php echo warna_mapel($data['nama_mapel']); ?>"><?php echo h($data['nama_mapel']); ?></span>
              <span class="badge text-bg-secondary"><?php echo $data['jenis'] == 'harian' ? 'Harian' : 'Evaluasi materi'; ?></span>
            </div>
            <h3 class="card-title mt-3"><?php echo h($data['judul']); ?></h3>
            <div class="meta mb-3"><span class="fw-semibold">Kelas <?php echo h($saya['nama_kelas']); ?> &middot; <?php echo $data['jlh_soal']; ?> soal</span><span class="text-body-secondary">
                &middot; oleh <?php echo h($data['nama_guru']); ?></span></div>

            <?php if ($data['id_percobaan'] != null) { ?>
              <div class="mb-2">Nilai diperoleh: <b class="text-primary"><?php echo round($data['nilai']); ?></b></div>
              <a class="btn btn-soft mt-auto" href="murid-kerjakan.php?id=<?php echo $data['id_kuis']; ?>">Lihat pembahasan</a>
            <?php } else { ?>
              <a class="btn btn-primary mt-auto" href="murid-kerjakan.php?id=<?php echo $data['id_kuis']; ?>">Mulai kuis</a>
            <?php } ?>
          </div>
        </div>
      </div>
      <?php } } ?>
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
