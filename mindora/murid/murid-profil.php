<?php
    require_once("../includes/koneksi.php");
    require_once("../includes/fungsi.php");

    // halaman ini hanya untuk siswa yang sudah login
    if (empty($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
        header("Location:../login.php");
        exit();
    }

    $id_siswa = $_SESSION['id_akun'];

    // ubah nama / kata sandi
    list($pesan, $tipe) = proses_profil($koneksi);

    $akun = ambil_akun($koneksi, $id_siswa);

    // ringkasan nilai
    $jlh_kuis = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM percobaan_kuis WHERE id_siswa = $id_siswa AND waktu_selesai IS NOT NULL");
    $rata = hitung($koneksi, "SELECT IFNULL(ROUND(AVG(nilai)), 0) AS jumlah FROM percobaan_kuis WHERE id_siswa = $id_siswa AND waktu_selesai IS NOT NULL");

    // riwayat nilai kuis
    $riwayat = mysqli_query($koneksi, "SELECT percobaan_kuis.*, kuis.judul, mapel.nama_mapel FROM percobaan_kuis
                                       JOIN kuis ON kuis.id_kuis = percobaan_kuis.id_kuis
                                       JOIN mapel ON mapel.id_mapel = kuis.id_mapel
                                       WHERE percobaan_kuis.id_siswa = $id_siswa AND percobaan_kuis.waktu_selesai IS NOT NULL
                                       ORDER BY percobaan_kuis.waktu_selesai DESC");
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profil Murid | Mindora</title>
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
        <li class="nav-item"><a class="nav-link active" href="murid-profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="murid-materi.php">Materi &amp; Diskusi</a></li>
        <li class="nav-item"><a class="nav-link" href="murid-kuis.php">Kuis</a></li>
      </ul>
    </div>

    <h2 class="h3 fw-bold mb-3">Identitas Murid</h2>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-$tipe text-center'>$pesan</p>";
      }
    ?>

    <div class="row g-3">
      <div class="col-lg-5 vstack gap-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center"
                style="width:64px;height:64px;font-size:1.75rem">
                <?php echo h(strtoupper(substr($akun['nama'], 0, 1))); ?>
              </div>
              <div>
                <div class="h5 fw-bold m-0"><?php echo h($akun['nama']); ?></div>
                <span class="badge text-bg-primary">Murid</span>
              </div>
            </div>
            <table class="table table-borderless mb-3">
              <tr><td class="text-body-secondary">Email</td><td><?php echo h($akun['email']); ?></td></tr>
              <tr><td class="text-body-secondary">NIS</td><td><?php echo h($akun['nomor_induk']); ?></td></tr>
              <tr><td class="text-body-secondary">Kelas</td><td><?php echo $akun['nama_kelas'] ? h($akun['nama_kelas']) : "Belum diatur"; ?></td></tr>
              <tr><td class="text-body-secondary">Bergabung</td><td><?php echo date("d-m-Y", strtotime($akun['created_at'])); ?></td></tr>
            </table>
            <div class="row text-center g-2">
              <div class="col"><div class="fs-4 fw-bold text-primary"><?php echo $jlh_kuis; ?></div><div class="small text-body-secondary">Kuis dikerjakan</div></div>
              <div class="col"><div class="fs-4 fw-bold text-primary"><?php echo $rata; ?></div><div class="small text-body-secondary">Rata-rata nilai</div></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7 vstack gap-3">
        <?php include("../includes/form-profil.php"); ?>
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
