<?php
    require_once("../includes/koneksi.php");
    require_once("../includes/fungsi.php");

    // halaman ini hanya untuk guru yang sudah login
    if (empty($_SESSION['role']) || $_SESSION['role'] != 'guru') {
        header("Location:../login.php");
        exit();
    }

    $id_guru = $_SESSION['id_akun'];
    $pesan = "";
    $tipe = "success";

    if (isset($_GET['pesan']) && $_GET['pesan'] == 'simpan') {
        $pesan = "Kuis berhasil dibuat dan langsung aktif untuk siswa.";
    }

    // ----- hapus kuis (hanya milik guru ini) -----
    if (isset($_POST['btnHapus'])) {
        $id = (int) $_POST['id'];
        mysqli_query($koneksi, "DELETE FROM kuis WHERE id_kuis = $id AND id_guru = $id_guru");
        $pesan = "Kuis berhasil dihapus.";
    }

    // ----- buka / tutup kuis -----
    if (isset($_POST['btnStatus'])) {
        $id = (int) $_POST['id'];
        mysqli_query($koneksi, "UPDATE kuis SET status = IF(status = 'aktif', 'selesai', 'aktif') WHERE id_kuis = $id AND id_guru = $id_guru");
        $pesan = "Status kuis berhasil diubah.";
    }

    $daftar = mysqli_query($koneksi, "SELECT kuis.*, mapel.nama_mapel, kelas.nama_kelas,
        (SELECT COUNT(*) FROM soal WHERE soal.id_kuis = kuis.id_kuis) AS jlh_soal,
        (SELECT COUNT(*) FROM percobaan_kuis p WHERE p.id_kuis = kuis.id_kuis AND p.waktu_selesai IS NOT NULL) AS jlh_kerja,
        (SELECT ROUND(AVG(p.nilai)) FROM percobaan_kuis p WHERE p.id_kuis = kuis.id_kuis AND p.waktu_selesai IS NOT NULL) AS rata
        FROM kuis
        JOIN mapel ON mapel.id_mapel = kuis.id_mapel
        JOIN kelas ON kelas.id_kelas = kuis.id_kelas
        WHERE kuis.id_guru = $id_guru ORDER BY kuis.id_kuis DESC");
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Soal & kuis | Mindora</title>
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
      <h2 class="h3 fw-bold m-0">Soal &amp; kuis</h2>
      <a class="btn btn-primary" href="guru-buat-kuis.php">+ Buat kuis</a>
    </div>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-$tipe text-center'>$pesan</p>";
      }
      if (mysqli_num_rows($daftar) == 0) {
        echo "<p class='text-body-secondary'>Belum ada kuis. Klik <b>+ Buat kuis</b> untuk membuat yang pertama.</p>";
      }
    ?>

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
      <?php
        foreach ($daftar as $data) {
          if ($data['rata'] === null) { $rata = "-"; } else { $rata = $data['rata']; }
          if ($data['status'] == 'aktif') { $teks_status = "Tutup kuis"; } else { $teks_status = "Buka kuis"; }
      ?>
      <div class="col">
        <div class="card h-100">
          <div class="card-body d-flex flex-column">
            <div class="d-flex flex-wrap gap-2 align-items-center">
              <span class="mapel align-self-start" style="--h:<?php echo warna_mapel($data['nama_mapel']); ?>"><?php echo h($data['nama_mapel']); ?></span>
              <span class="badge text-bg-secondary"><?php echo $data['jenis'] == 'harian' ? 'Harian' : 'Evaluasi materi'; ?></span>
              <?php if ($data['status'] == 'aktif') { ?>
                <span class="badge text-bg-success">Aktif</span>
              <?php } else { ?>
                <span class="badge text-bg-secondary">Ditutup</span>
              <?php } ?>
            </div>
            <h3 class="card-title mt-3"><?php echo h($data['judul']); ?></h3>
            <div class="meta mb-3"><span class="fw-semibold">Kelas <?php echo h($data['nama_kelas']); ?> &middot; <?php echo $data['jlh_soal']; ?> soal</span></div>
            <div class="mb-2 small text-body-secondary"><?php echo $data['jlh_kerja']; ?> pengerjaan &middot; rata-rata <b class="text-primary"><?php echo $rata; ?></b></div>
            <div class="d-flex flex-wrap gap-2 mt-auto pt-2">
              <a class="btn btn-sm btn-soft" href="guru-hasil.php?id=<?php echo $data['id_kuis']; ?>">Lihat hasil</a>
              <form method="post">
                <input type="hidden" name="id" value="<?php echo $data['id_kuis']; ?>">
                <button class="btn btn-sm btn-soft" type="submit" name="btnStatus"><?php echo $teks_status; ?></button>
              </form>
              <form method="post" onsubmit="return confirm('Hapus kuis ini beserta semua nilai siswa?')">
                <input type="hidden" name="id" value="<?php echo $data['id_kuis']; ?>">
                <button class="btn btn-sm btn-soft-danger" type="submit" name="btnHapus">Hapus</button>
              </form>
            </div>
          </div>
        </div>
      </div>
      <?php } ?>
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
