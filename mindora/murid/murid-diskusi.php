<?php
    require_once("../includes/koneksi.php");
    require_once("../includes/fungsi.php");

    // halaman ini hanya untuk siswa yang sudah login
    if (empty($_SESSION['role']) || $_SESSION['role'] != 'siswa' || empty($_SESSION['id_akun'])) {
        header("Location:../login.php");
        exit();
    }

    require_once("../includes/filter.php");

    $id_siswa = (int) $_SESSION['id_akun'];
    $saya = ambil_akun($koneksi, $id_siswa);
    $id_kelas = (int) ($saya['id_kelas'] ?? 0);
    $pesan = "";
    $tipe = "success";

    if (!isset($_GET['id'])) {
        header("Location:index.php");
        exit();
    }
    $id = (int) $_GET['id'];

    // materi harus untuk kelas siswa ini
    $ambil = mysqli_query($koneksi, "SELECT materi.*, mapel.nama_mapel, akun.nama AS nama_guru FROM materi
                                     JOIN mapel ON mapel.id_mapel = materi.id_mapel
                                     JOIN akun ON akun.id_akun = materi.id_guru
                                     WHERE materi.id_materi = $id AND materi.id_kelas = $id_kelas");
    $materi = mysqli_fetch_array($ambil);

    if (!$materi) {
        header("Location:index.php");
        exit();
    }

    // ----- kirim pertanyaan -----
    if (isset($_POST['btnKirim'])) {
        $isi = trim($_POST['isi']);

        if ($isi == "" || strlen($isi) > 1000) {
            $pesan = "Pertanyaan tidak boleh kosong (maksimal 1000 karakter)!";
            $tipe = "danger";
        } else {
            // saring kata terlarang: kalau ada, komentar langsung disembunyikan
            $kata = cek_kata_terlarang($koneksi, $isi);
            $isi_db = mysqli_real_escape_string($koneksi, $isi);

            if ($kata != "") {
                $status = "tersembunyi";
                $kata_sql = "'" . mysqli_real_escape_string($koneksi, $kata) . "'";
            } else {
                $status = "tampil";
                $kata_sql = "NULL";
            }

            mysqli_query($koneksi, "INSERT INTO komentar(id_materi, id_akun, id_induk, isi, status, kata_terdeteksi)
                                    VALUES ($id, $id_siswa, NULL, '$isi_db', '$status', $kata_sql)");

            header("Location:murid-diskusi.php?id=$id&pesan=" . $status);
            exit();
        }
    }

    if (isset($_GET['pesan']) && $_GET['pesan'] == 'tampil') {
        $pesan = "Pertanyaan terkirim.";
    }
    if (isset($_GET['pesan']) && $_GET['pesan'] == 'tersembunyi') {
        $pesan = "Pertanyaan Anda tidak ditampilkan karena memuat kata yang tidak diperbolehkan. Silakan tulis ulang dengan bahasa yang sopan.";
        $tipe = "warning";
    }

    $tanya = mysqli_query($koneksi, "SELECT komentar.*, akun.nama, akun.role FROM komentar
                                     JOIN akun ON akun.id_akun = komentar.id_akun
                                     WHERE komentar.id_materi = $id AND komentar.id_induk IS NULL AND komentar.status = 'tampil'
                                     ORDER BY komentar.id_komentar ASC");
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tanya guru | Mindora</title>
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
        <li class="nav-item"><a class="nav-link active" href="murid-materi.php">Materi &amp; Diskusi</a></li>
        <li class="nav-item"><a class="nav-link" href="murid-kuis.php">Kuis</a></li>
      </ul>
    </div>

    <h2 class="h3 fw-bold mb-1">Tanya guru: <?php echo h($materi['judul']); ?></h2>
    <p class="text-body-secondary"><?php echo h($materi['nama_mapel']); ?> &middot; oleh <?php echo h($materi['nama_guru']); ?></p>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-$tipe text-center'>" . h($pesan) . "</p>";
      }
    ?>

    <form method="post" class="card card-body vstack gap-3 mb-3">
      <div>
        <label class="form-label" for="d-isi">Pertanyaan atau komentar</label>
        <textarea class="form-control" id="d-isi" name="isi" rows="3" maxlength="1000" required placeholder="Tulis bagian yang belum Anda pahami"></textarea>
      </div>
      <div><button class="btn btn-primary" type="submit" name="btnKirim">Kirim</button></div>
    </form>

    <div class="vstack gap-3">
      <?php
        if (mysqli_num_rows($tanya) == 0) {
          echo "<p class='text-body-secondary'>Belum ada pertanyaan. Jadilah yang pertama bertanya!</p>";
        }

        foreach ($tanya as $t) {
      ?>
      <div class="card card-body">
        <div>
          <b><?php echo h($t['nama']); ?></b>
          <?php if ((int)$t['id_akun'] === $id_siswa) { echo "<span class='text-body-secondary small'>(Anda)</span>"; } elseif ($t['role'] === 'guru') { echo "<span class='badge text-bg-primary'>Guru</span>"; } ?>
          <span class="text-body-secondary small"> &middot; <?php echo tampil_waktu($t['created_at']); ?></span>
          <div class="mt-1"><?php echo nl2br(h($t['isi'])); ?></div>
        </div>

        <?php
          $balasan = mysqli_query($koneksi, "SELECT komentar.*, akun.nama, akun.role FROM komentar
                                             JOIN akun ON akun.id_akun = komentar.id_akun
                                             WHERE komentar.id_induk = $t[id_komentar] AND komentar.status = 'tampil'
                                             ORDER BY komentar.id_komentar");
          foreach ($balasan as $b) {
        ?>
        <div class="border-start border-3 border-primary ps-3 mt-3">
          <b><?php echo h($b['nama']); ?></b>
          <?php if ($b['role'] === 'guru'): ?>
            <span class="badge text-bg-primary">Guru</span>
          <?php elseif ($b['role'] === 'admin'): ?>
            <span class="badge text-bg-secondary">Admin</span>
          <?php endif; ?>
          <span class="text-body-secondary small"> &middot; <?php echo tampil_waktu($b['created_at']); ?></span>
          <div class="mt-1"><?php echo nl2br(h($b['isi'])); ?></div>
        </div>
        <?php } ?>
      </div>
      <?php } ?>
    </div>

    <a class="btn btn-outline-secondary mt-3" href="murid-materi.php?id=<?php echo $id; ?>">Kembali ke materi</a>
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
