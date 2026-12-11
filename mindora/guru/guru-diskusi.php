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

    if (!isset($_GET['id'])) {
        header("Location:index.php");
        exit();
    }
    $id = (int) $_GET['id'];

    // materi harus milik guru ini
    $ambil = mysqli_query($koneksi, "SELECT materi.*, kelas.nama_kelas FROM materi
                                     JOIN kelas ON kelas.id_kelas = materi.id_kelas
                                     WHERE materi.id_materi = $id AND materi.id_guru = $id_guru");
    $materi = mysqli_fetch_array($ambil);

    if (!$materi) {
        header("Location:index.php");
        exit();
    }

    // ----- balas pertanyaan siswa -----
    if (isset($_POST['btnBalas'])) {
        $id_induk = (int) $_POST['id_induk'];
        $isi = trim($_POST['isi']);
        $isi_db = mysqli_real_escape_string($koneksi, $isi);

        $cek = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM komentar WHERE id_komentar = $id_induk AND id_materi = $id AND id_induk IS NULL");

        if ($isi == "" || strlen($isi) > 1000) {
            $pesan = "Balasan tidak boleh kosong (maksimal 1000 karakter)!";
            $tipe = "danger";
        } elseif ($cek == 0) {
            $pesan = "Pertanyaan tidak ditemukan.";
            $tipe = "danger";
        } else {
            mysqli_query($koneksi, "INSERT INTO komentar(id_materi, id_akun, id_induk, isi, status)
                                    VALUES ($id, $id_guru, $id_induk, '$isi_db', 'tampil')");
            $pesan = "Balasan terkirim.";
        }
    }

    // ----- sembunyikan komentar siswa secara manual -----
    if (isset($_POST['btnSembunyi'])) {
        $id_komentar = (int) $_POST['id_komentar'];
        mysqli_query($koneksi, "UPDATE komentar SET status = 'tersembunyi', kata_terdeteksi = NULL
                                WHERE id_komentar = $id_komentar AND id_materi = $id AND id_akun != $id_guru");
        $pesan = "Komentar disembunyikan.";
    }

    $jlh_sembunyi = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM komentar WHERE id_materi = $id AND status = 'tersembunyi'");

    $tanya = mysqli_query($koneksi, "SELECT komentar.*, akun.nama FROM komentar
                                     JOIN akun ON akun.id_akun = komentar.id_akun
                                     WHERE komentar.id_materi = $id AND komentar.id_induk IS NULL AND komentar.status = 'tampil'
                                     ORDER BY komentar.id_komentar DESC");
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Diskusi materi | Mindora</title>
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
        <li class="nav-item"><a class="nav-link active" href="guru-materi.php">Materi</a></li>
        <li class="nav-item"><a class="nav-link" href="guru-kuis.php">Soal &amp; kuis</a></li>
      </ul>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h2 class="h3 fw-bold mb-1">Diskusi: <?php echo h($materi['judul']); ?></h2>
        <p class="text-body-secondary">Kelas <?php echo h($materi['nama_kelas']); ?>
          <?php if ($jlh_sembunyi > 0) { ?>
            &middot; <?php echo $jlh_sembunyi; ?> komentar disembunyikan (kata terlarang atau disembunyikan manual)
          <?php } ?>
        </p>
      </div>
      <a class="btn btn-outline-secondary" href="guru-materi.php">Kembali</a>
    </div>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-$tipe text-center'>" . h($pesan) . "</p>";
      }
      if (mysqli_num_rows($tanya) == 0) {
        echo "<p class='text-body-secondary'>Belum ada pertanyaan dari siswa.</p>";
      }
    ?>

    <div class="vstack gap-3">
      <?php foreach ($tanya as $t) { ?>
      <div class="card card-body">
        <div class="d-flex justify-content-between align-items-start gap-2">
          <div>
            <b><?php echo h($t['nama']); ?></b>
            <span class="text-body-secondary small"> &middot; <?php echo tampil_waktu($t['created_at']); ?></span>
            <div class="mt-1"><?php echo nl2br(h($t['isi'])); ?></div>
          </div>
          <form method="post" onsubmit="return confirm('Sembunyikan komentar ini?')">
            <input type="hidden" name="id_komentar" value="<?php echo $t['id_komentar']; ?>">
            <button class="btn btn-sm btn-soft-danger" type="submit" name="btnSembunyi">Sembunyikan</button>
          </form>
        </div>

        <?php
          $balasan = mysqli_query($koneksi, "SELECT komentar.*, akun.nama FROM komentar
                                             JOIN akun ON akun.id_akun = komentar.id_akun
                                             WHERE komentar.id_induk = $t[id_komentar] AND komentar.status = 'tampil'
                                             ORDER BY komentar.id_komentar");
          foreach ($balasan as $b) {
        ?>
        <div class="border-start border-3 border-primary ps-3 mt-3">
          <b><?php echo h($b['nama']); ?></b>
          <span class="badge text-bg-primary">Guru</span>
          <span class="text-body-secondary small"> &middot; <?php echo tampil_waktu($b['created_at']); ?></span>
          <div class="mt-1"><?php echo nl2br(h($b['isi'])); ?></div>
        </div>
        <?php } ?>

        <form method="post" class="mt-3 d-flex gap-2">
          <input type="hidden" name="id_induk" value="<?php echo $t['id_komentar']; ?>">
          <input class="form-control" name="isi" maxlength="1000" placeholder="Tulis balasan" aria-label="Balasan" required>
          <button class="btn btn-primary text-nowrap" type="submit" name="btnBalas">Balas</button>
        </form>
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
