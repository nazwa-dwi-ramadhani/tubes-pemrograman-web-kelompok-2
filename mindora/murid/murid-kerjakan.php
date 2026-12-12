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
    $pesan = "";

    $id = 0;
    if (isset($_GET['id'])) { $id = (int) $_GET['id']; }
    if (isset($_POST['id'])) { $id = (int) $_POST['id']; }

    // kuis harus untuk kelas siswa ini
    $ambil = mysqli_query($koneksi, "SELECT kuis.*, mapel.nama_mapel, kelas.nama_kelas, akun.nama AS nama_guru FROM kuis
                                     JOIN mapel ON mapel.id_mapel = kuis.id_mapel
                                     JOIN kelas ON kelas.id_kelas = kuis.id_kelas
                                     JOIN akun ON akun.id_akun = kuis.id_guru
                                     WHERE kuis.id_kuis = $id AND kuis.id_kelas = $id_kelas");
    $kuis = mysqli_fetch_array($ambil);

    if (!$kuis) {
        header("Location:murid-kuis.php");
        exit();
    }

    // sudah pernah mengerjakan?
    $q = mysqli_query($koneksi, "SELECT * FROM percobaan_kuis WHERE id_kuis = $id AND id_siswa = $id_siswa");
    $percobaan = mysqli_fetch_array($q);
    $sudah = ($percobaan != null);

    // kuis yang ditutup hanya boleh dilihat kalau sudah dikerjakan
    if (!$sudah && $kuis['status'] != 'aktif') {
        header("Location:murid-kuis.php");
        exit();
    }

    // daftar soal + pilihan jawaban
    $daftar_soal = array();
    $q = mysqli_query($koneksi, "SELECT * FROM soal WHERE id_kuis = $id ORDER BY no_urut");
    foreach ($q as $s) {
        $s['opsi'] = array();
        $qo = mysqli_query($koneksi, "SELECT * FROM opsi_soal WHERE id_soal = $s[id_soal] ORDER BY label");
        foreach ($qo as $o) { $s['opsi'][] = $o; }
        $daftar_soal[] = $s;
    }

    // ----- kirim jawaban (dinilai oleh server) -----
    if (!$sudah && isset($_POST['btnKirim'])) {
        $jawab = array();
        if (isset($_POST['jawaban']) && is_array($_POST['jawaban'])) { $jawab = $_POST['jawaban']; }

        $total = count($daftar_soal);
        $lengkap = true;
        foreach ($daftar_soal as $s) {
            if (!isset($jawab[$s['id_soal']])) { $lengkap = false; }
        }

        if ($total === 0) {
            $pesan = "Kuis ini belum memiliki soal untuk dikerjakan.";
        } elseif (!$lengkap) {
            $pesan = "Jawab semua soal dulu sebelum mengirim!";
        } else {
            $benar = 0;
            $rekap = array();     // id_soal, id_opsi, is_benar

            foreach ($daftar_soal as $s) {
                $id_opsi = (int) $jawab[$s['id_soal']];

                // pilihan harus milik soal ini, lalu cek benar / salah
                $qo = mysqli_query($koneksi, "SELECT is_benar FROM opsi_soal WHERE id_opsi = $id_opsi AND id_soal = $s[id_soal]");
                $opsi = mysqli_fetch_array($qo);

                if ($opsi) {
                    $is_benar = (int) $opsi['is_benar'];
                    $opsi_sql = $id_opsi;
                } else {
                    $is_benar = 0;
                    $opsi_sql = "NULL";
                }

                if ($is_benar == 1) { $benar++; }
                $rekap[] = array($s['id_soal'], $opsi_sql, $is_benar);
            }

            $nilai = round($benar / $total * 100, 2);
            $berhasil = true;

            mysqli_begin_transaction($koneksi);
            try {
                $q = "INSERT INTO percobaan_kuis(id_kuis, id_siswa, waktu_mulai, waktu_selesai, jumlah_benar, jumlah_soal, nilai)
                      VALUES ($id, $id_siswa, NOW(), NOW(), $benar, $total, $nilai)";
                if (!mysqli_query($koneksi, $q)) { throw new Exception(mysqli_error($koneksi)); }
                $id_percobaan = mysqli_insert_id($koneksi);

                foreach ($rekap as $r) {
                    $q = "INSERT INTO jawaban_siswa(id_percobaan, id_soal, id_opsi, is_benar) VALUES ($id_percobaan, $r[0], $r[1], $r[2])";
                    if (!mysqli_query($koneksi, $q)) { throw new Exception(mysqli_error($koneksi)); }
                }

                mysqli_commit($koneksi);
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                $berhasil = false;
            }

            if ($berhasil) {
                header("Location:murid-kuis.php?selesai=$id");
                exit();
            } else {
                // paling sering: kuis ini sudah terkirim sebelumnya (klik dua kali)
                header("Location:murid-kerjakan.php?id=$id");
                exit();
            }
        }
    }

    // ----- mode pembahasan: ambil jawaban siswa -----
    $jawaban_saya = array();
    if ($sudah) {
        $q = mysqli_query($koneksi, "SELECT * FROM jawaban_siswa WHERE id_percobaan = $percobaan[id_percobaan]");
        foreach ($q as $j) { $jawaban_saya[$j['id_soal']] = $j['id_opsi']; }
    }
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kerjakan kuis | Mindora</title>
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

    <h2 class="h3 fw-bold mb-1"><?php echo h($kuis['judul']); ?></h2>
    <p class="text-body-secondary"><?php echo h($kuis['nama_mapel']); ?> &middot; Kelas <?php echo h($kuis['nama_kelas']); ?> &middot; <?php echo count($daftar_soal); ?> soal &middot; oleh <?php echo h($kuis['nama_guru']); ?></p>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-danger text-center'>" . h($pesan) . "</p>";
      }
      if ($sudah) {
        echo "<p class='alert alert-success'>Nilai Anda <b>" . round($percobaan['nilai']) . "</b> (" . $percobaan['jumlah_benar'] . " dari " . $percobaan['jumlah_soal'] . " soal benar). Berikut pembahasannya.</p>";
      }
    ?>

    <form action="murid-kerjakan.php" method="post" class="vstack gap-3">
      <input type="hidden" name="id" value="<?php echo $id; ?>">

      <?php
        $nomor = 0;
        foreach ($daftar_soal as $s) {
          $nomor++;
      ?>
      <div class="card card-body">
        <div class="fw-semibold mb-2"><?php echo $nomor; ?>. <?php echo h($s['pertanyaan']); ?></div>

        <?php
          $pertama = true;
          foreach ($s['opsi'] as $o) {
            $teks = h($o['label']) . ". " . h($o['teks_opsi']);

            if (!$sudah) {
              // ----- mode mengerjakan -----
              $wajib = $pertama ? "required" : "";
              $pertama = false;
              echo "<div class='form-check'><input class='form-check-input' type='radio' name='jawaban[$s[id_soal]]' id='s$s[id_soal]-$o[id_opsi]' value='$o[id_opsi]' $wajib>
                    <label class='form-check-label' for='s$s[id_soal]-$o[id_opsi]'>$teks</label></div>";
            } else {
              // ----- mode pembahasan -----
              $dipilih = (isset($jawaban_saya[$s['id_soal']]) && $jawaban_saya[$s['id_soal']] == $o['id_opsi']);

              if ($o['is_benar'] == 1) {
                echo "<div class='text-success fw-semibold'>&#10003; $teks <span class='badge text-bg-success'>Jawaban benar</span></div>";
              } elseif ($dipilih) {
                echo "<div class='text-danger fw-semibold'>&#10007; $teks <span class='badge text-bg-danger'>Jawaban Anda</span></div>";
              } else {
                echo "<div class='text-body-secondary'>$teks</div>";
              }
            }
          }
        ?>
      </div>
      <?php } ?>

      <?php if (count($daftar_soal) === 0): ?>
        <p class="alert alert-warning">Kuis ini belum memiliki soal. Silakan kembali lagi nanti.</p>
      <?php endif; ?>

      <div class="d-flex gap-2">
        <?php if (!$sudah && count($daftar_soal) > 0) { ?>
          <a class="btn btn-outline-secondary" href="murid-kuis.php">Batal</a>
          <button class="btn btn-primary" type="submit" name="btnKirim">Kirim jawaban</button>
        <?php } else { ?>
          <a class="btn btn-outline-secondary" href="murid-kuis.php">Kembali</a>
        <?php } ?>
      </div>
    </form>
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
