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

    // satu kartu soal (dipakai untuk soal awal dan untuk template tombol "+ Tambah soal")
    function kartu_soal($no, $label, $teks = "", $opsi = array("", "", "", ""), $benar = 0) {
        $huruf = array('A', 'B', 'C', 'D');

        echo '<div class="card card-body vstack gap-2 kartu-soal">';
        echo '<b class="no-soal">Soal ' . $label . '</b>';
        echo '<textarea class="form-control" rows="2" name="soal[' . $no . ']" required placeholder="Tulis pertanyaan" aria-label="Pertanyaan soal">' . h($teks) . '</textarea>';

        for ($i = 0; $i < 4; $i++) {
            $cek = ($benar == $i) ? "checked" : "";
            echo '<div class="input-group">';
            echo '<div class="input-group-text"><input class="form-check-input mt-0" type="radio" name="benar[' . $no . ']" value="' . $i . '" ' . $cek . ' aria-label="Jawaban benar"></div>';
            echo '<span class="input-group-text">' . $huruf[$i] . '</span>';
            echo '<input class="form-control" name="opsi[' . $no . '][' . $i . ']" required placeholder="Pilihan ' . $huruf[$i] . '" value="' . h($opsi[$i]) . '">';
            echo '</div>';
        }

        echo '<div class="form-text">Pilih bulatan di sebelah jawaban yang benar.</div>';
        echo '</div>';
    }

    $daftar_mapel = mysqli_query($koneksi, "SELECT * FROM mapel ORDER BY nama_mapel");
    $daftar_kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas");

    $judul = ""; $jenis = "harian"; $id_mapel = 0; $id_kelas = 0;
    $soal_post = array(); $opsi_post = array(); $benar_post = array();

    if (isset($_POST['btnSimpan'])) {
        $judul = trim($_POST['judul']);
        $jenis = $_POST['jenis'];
        $id_mapel = (int) $_POST['id_mapel'];
        $id_kelas = (int) $_POST['id_kelas'];

        if (isset($_POST['soal']) && is_array($_POST['soal'])) { $soal_post = $_POST['soal']; }
        if (isset($_POST['opsi']) && is_array($_POST['opsi'])) { $opsi_post = $_POST['opsi']; }
        if (isset($_POST['benar']) && is_array($_POST['benar'])) { $benar_post = $_POST['benar']; }

        $cek_mapel = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM mapel WHERE id_mapel = $id_mapel");
        $cek_kelas = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM kelas WHERE id_kelas = $id_kelas");

        // cek setiap soal: pertanyaan, 4 pilihan, dan jawaban benar harus lengkap
        $soal_lengkap = true;
        $urutan = 0;
        foreach ($soal_post as $no => $teks) {
            $urutan++;
            if (trim($teks) == "") { $soal_lengkap = false; }
            if (!isset($benar_post[$no]) || $benar_post[$no] < 0 || $benar_post[$no] > 3) { $soal_lengkap = false; }
            for ($i = 0; $i < 4; $i++) {
                if (!isset($opsi_post[$no][$i]) || trim($opsi_post[$no][$i]) == "") { $soal_lengkap = false; }
            }
        }

        if ($judul == "") {
            $pesan = "Judul kuis wajib diisi!";
        } elseif ($jenis != 'harian' && $jenis != 'evaluasi_materi') {
            $pesan = "Jenis kuis tidak valid!";
        } elseif ($cek_mapel == 0 || $cek_kelas == 0) {
            $pesan = "Pilih mata pelajaran dan kelas!";
        } elseif (count($soal_post) == 0) {
            $pesan = "Kuis minimal punya 1 soal!";
        } elseif (!$soal_lengkap) {
            $pesan = "Setiap soal harus punya pertanyaan, 4 pilihan jawaban, dan 1 jawaban benar!";
        } else {
            // ----- simpan kuis + soal + pilihan jawaban dalam satu transaksi -----
            $judul_db = mysqli_real_escape_string($koneksi, $judul);
            $berhasil = true;

            mysqli_begin_transaction($koneksi);
            try {
                $q = "INSERT INTO kuis(id_guru, id_mapel, id_kelas, judul, jenis, tanggal_kuis, status)
                      VALUES ($id_guru, $id_mapel, $id_kelas, '$judul_db', '$jenis', CURDATE(), 'aktif')";
                if (!mysqli_query($koneksi, $q)) { throw new Exception(mysqli_error($koneksi)); }
                $id_kuis = mysqli_insert_id($koneksi);

                $huruf = array('A', 'B', 'C', 'D');
                $no_urut = 0;

                foreach ($soal_post as $no => $teks) {
                    $no_urut++;
                    $teks_db = mysqli_real_escape_string($koneksi, trim($teks));

                    if (!mysqli_query($koneksi, "INSERT INTO soal(id_kuis, no_urut, pertanyaan) VALUES ($id_kuis, $no_urut, '$teks_db')")) {
                        throw new Exception(mysqli_error($koneksi));
                    }
                    $id_soal = mysqli_insert_id($koneksi);

                    for ($i = 0; $i < 4; $i++) {
                        $opsi_db = mysqli_real_escape_string($koneksi, trim($opsi_post[$no][$i]));
                        if ($benar_post[$no] == $i) { $is_benar = 1; } else { $is_benar = 0; }

                        $q = "INSERT INTO opsi_soal(id_soal, label, teks_opsi, is_benar) VALUES ($id_soal, '$huruf[$i]', '$opsi_db', $is_benar)";
                        if (!mysqli_query($koneksi, $q)) { throw new Exception(mysqli_error($koneksi)); }
                    }
                }

                mysqli_commit($koneksi);
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                $berhasil = false;
                $pesan = "Terjadi Kesalahan: " . $e->getMessage();
            }

            if ($berhasil) {
                header("Location:guru-kuis.php?pesan=simpan");
                exit();
            }
        }
    }

    // soal yang ditampilkan: kiriman form (kalau ada error) atau 2 soal kosong
    if (count($soal_post) == 0) {
        $soal_post = array(1 => "", 2 => "");
    }

    // template kartu soal kosong untuk tombol "+ Tambah soal"
    ob_start();
    kartu_soal('__N__', '__L__');
    $template_soal = ob_get_clean();
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Buat kuis | Mindora</title>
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
        <li class="nav-item"><a class="nav-link" href="guru-tambah.php">Materi</a></li>
        <li class="nav-item"><a class="nav-link active" href="guru-kuis.php">Soal &amp; kuis</a></li>
      </ul>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <h2 class="h3 fw-bold m-0">Buat Kuis</h2>
      <a class="btn btn-outline-secondary" href="guru-kuis.php">Kembali</a>
    </div>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-danger text-center'>" . h($pesan) . "</p>";
      }
    ?>

    <form action="guru-buat-kuis.php" method="post" class="vstack gap-3">
      <div class="card card-body vstack gap-3">
        <div>
          <label class="form-label" for="k-judul">Judul kuis</label>
          <input class="form-control" id="k-judul" name="judul" required maxlength="150" value="<?php echo h($judul); ?>">
        </div>
        <div class="row g-3">
          <div class="col-sm-4">
            <div>
              <label class="form-label" for="k-jenis">Jenis kuis</label>
              <select class="form-select" id="k-jenis" name="jenis">
                <option value="harian" <?php if ($jenis == 'harian') echo "selected"; ?>>Kuis harian</option>
                <option value="evaluasi_materi" <?php if ($jenis == 'evaluasi_materi') echo "selected"; ?>>Evaluasi materi</option>
              </select>
            </div>
          </div>
          <div class="col-sm-4">
            <div>
              <label class="form-label" for="k-mapel">Mata pelajaran</label>
              <select class="form-select" id="k-mapel" name="id_mapel" required>
                <option value="">Pilih mata pelajaran</option>
                <?php
                  foreach ($daftar_mapel as $m) {
                    $dipilih = ($id_mapel == $m['id_mapel']) ? "selected" : "";
                    echo "<option value='$m[id_mapel]' $dipilih>" . h($m['nama_mapel']) . "</option>";
                  }
                ?>
              </select>
            </div>
          </div>
          <div class="col-sm-4">
            <div>
              <label class="form-label" for="k-kelas">Kelas</label>
              <select class="form-select" id="k-kelas" name="id_kelas" required>
                <option value="">Pilih kelas</option>
                <?php
                  foreach ($daftar_kelas as $k) {
                    $dipilih = ($id_kelas == $k['id_kelas']) ? "selected" : "";
                    echo "<option value='$k[id_kelas]' $dipilih>" . h($k['nama_kelas']) . "</option>";
                  }
                ?>
              </select>
            </div>
          </div>
        </div>
      </div>

      <div id="daftar-soal" class="vstack gap-3">
        <?php
          $label = 0;
          foreach ($soal_post as $no => $teks) {
            $label++;
            if (isset($opsi_post[$no])) { $opsi_kartu = $opsi_post[$no]; } else { $opsi_kartu = array("", "", "", ""); }
            if (isset($benar_post[$no])) { $benar_kartu = (int) $benar_post[$no]; } else { $benar_kartu = 0; }
            kartu_soal($no, $label, $teks, $opsi_kartu, $benar_kartu);
          }
        ?>
      </div>

      <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-soft" type="button" id="btn-tambah-soal">+ Tambah soal</button>
        <button class="btn btn-soft-danger" type="button" id="btn-hapus-soal">Hapus soal terakhir</button>
      </div>

      <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="guru-kuis.php">Batal</a>
        <button class="btn btn-primary" type="submit" name="btnSimpan">Simpan kuis</button>
      </div>
    </form>

    <template id="template-soal"><?php echo $template_soal; ?></template>
  </div>
  <script>
    // tombol tambah / hapus soal
    var daftarSoal = document.getElementById('daftar-soal');
    var templateSoal = document.getElementById('template-soal').innerHTML;
    var nomorBaru = <?php echo max(array_keys($soal_post)) + 1; ?>;   // nomor unik untuk nama input

    function susunNomor() {
      var judulSoal = daftarSoal.querySelectorAll('.no-soal');
      for (var i = 0; i < judulSoal.length; i++) {
        judulSoal[i].textContent = 'Soal ' + (i + 1);
      }
    }

    document.getElementById('btn-tambah-soal').addEventListener('click', function () {
      var html = templateSoal.replace(/__N__/g, nomorBaru).replace(/__L__/g, '');
      daftarSoal.insertAdjacentHTML('beforeend', html);
      nomorBaru++;
      susunNomor();
    });

    document.getElementById('btn-hapus-soal').addEventListener('click', function () {
      var kartu = daftarSoal.querySelectorAll('.kartu-soal');
      if (kartu.length > 1) {
        kartu[kartu.length - 1].remove();
      }
    });
  </script>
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
