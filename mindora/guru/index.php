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
        $pesan = "Materi berhasil disimpan.";
    }

    // ----- hapus materi (hanya milik guru ini) -----
    if (isset($_POST['btnHapus'])) {
        $id = (int) $_POST['id'];

        $cek = mysqli_query($koneksi, "SELECT dokumen_path FROM materi WHERE id_materi = $id AND id_guru = $id_guru");
        $row = mysqli_fetch_array($cek);

        if ($row) {
            hapus_dokumen($row['dokumen_path']);
            mysqli_query($koneksi, "DELETE FROM materi WHERE id_materi = $id AND id_guru = $id_guru");
            $pesan = "Materi berhasil dihapus.";
        } else {
            $pesan = "Materi tidak ditemukan.";
            $tipe = "danger";
        }
    }

    // ----- angka ringkasan -----
    $jlh_materi = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM materi WHERE id_guru = $id_guru");
    $jlh_kuis_aktif = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM kuis WHERE id_guru = $id_guru AND status = 'aktif'");
    $jlh_kerja = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM percobaan_kuis
                                   JOIN kuis ON kuis.id_kuis = percobaan_kuis.id_kuis
                                   WHERE kuis.id_guru = $id_guru AND percobaan_kuis.waktu_selesai IS NOT NULL");

  
    $terbaru = mysqli_query($koneksi, "SELECT materi.*, mapel.nama_mapel, kelas.nama_kelas FROM materi
                                      JOIN mapel ON mapel.id_mapel = materi.id_mapel
                                      JOIN kelas ON kelas.id_kelas = materi.id_kelas
                                      WHERE materi.id_guru = $id_guru ORDER BY materi.id_materi ASC LIMIT 3");
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Beranda guru | Mindora</title>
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
        <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="guru-profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="guru-materi.php">Materi</a></li>
        <li class="nav-item"><a class="nav-link" href="guru-kuis.php">Soal &amp; kuis</a></li>
      </ul>
    </div>
    
    
    <?php $nama_guru = $saya['nama'] ?? ($_SESSION['nama'] ?? 'Guru'); ?>
    <h2 class="h3 fw-bold mb-3">Halo, <?php echo $nama_guru ?>!</h2>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-$tipe text-center'>$pesan</p>";
      }
    ?>

    <div class="row row-cols-1 row-cols-sm-3 g-3 mb-4">
      <div class="col">
        <div class="card card-body">
          <div class="fs-2 fw-bold text-primary"><?php echo $jlh_materi; ?></div>
          <div class="text-body-secondary">Materi dibuat</div>
        </div>
      </div>

      <div class="col">
        <div class="card card-body">
          <div class="fs-2 fw-bold text-primary"><?php echo $jlh_kuis_aktif; ?></div>
          <div class="text-body-secondary">Kuis aktif</div>
        </div>
      </div>

      <div class="col">
        <div class="card card-body">
          <div class="fs-2 fw-bold text-primary"><?php echo $jlh_kerja; ?></div>
          <div class="text-body-secondary">Pengerjaan kuis</div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-lg-12">
        <div class="card h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h3 class="h5 fw-bold m-0">Materi terbaru</h3>
              <a class="btn btn-sm btn-soft" href="guru-materi.php">Lihat semua</a>
            </div>
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <tr><th style="width: 50%;">Judul</th><th>Mapel</th><th>Kelas</th><th>Tanggal</th></tr>
                <?php
                  if (!$terbaru || mysqli_num_rows($terbaru) == 0) {
                    echo "<tr><td colspan='4' class='text-center text-body-secondary py-4'>Belum ada materi.</td></tr>";
                  } else {
                    foreach ($terbaru as $data) {
                      $id_materi = (int) $data['id_materi'];
                      $tgl_raw = $data['tanggal_materi'] ?? ($data['created_at'] ?? null);
                      $tgl_tampil = $tgl_raw ? date("d-m-Y", strtotime($tgl_raw)) : "-";
                      $rangkuman_singkat = !empty($data['rangkuman'])
                        ? (mb_strlen($data['rangkuman']) > 70 ? mb_substr($data['rangkuman'], 0, 70) . '...' : $data['rangkuman'])
                        : '';

                      echo "<tr>";
                      echo "<td><div class='fw-semibold'>" . h($data['judul']) . "</div>
                                " . ($rangkuman_singkat !== '' ? "<div class='small text-body-secondary'>" . h($rangkuman_singkat) . "</div>" : "") . "</td>";
                      echo "<td><span class='mapel align-self-start' style='--h:" . h(warna_mapel($data['nama_mapel'])) . "'>" . h($data['nama_mapel']) . "</span></td>";
                      echo "<td>" . h($data['nama_kelas']) . "</td>";
                      echo "<td>" . h($tgl_tampil) . "</td>";
                      echo "</tr>";
                    }
                  }
                ?>
              </table>
            </div>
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
