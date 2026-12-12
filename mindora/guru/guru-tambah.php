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

    // id materi (0 = materi baru, > 0 = ubah materi)
    $id = 0;
    if (isset($_GET['id'])) { $id = (int) $_GET['id']; }
    if (isset($_POST['id'])) { $id = (int) $_POST['id']; }

    // nilai awal form
    $judul = ""; $id_mapel = 0; $id_kelas = 0; $isi = ""; $tautan = ""; $video_url = "";
    $dokumen_path = ""; $dokumen_nama = "";

    if ($id > 0) {
        // ambil materi lama, hanya boleh milik guru ini
        $ambil = mysqli_query($koneksi, "SELECT * FROM materi WHERE id_materi = $id AND id_guru = $id_guru");
        $lama = mysqli_fetch_array($ambil);

        if (!$lama) {
            header("Location:index.php");
            exit();
        }

        $judul = $lama['judul']; $id_mapel = $lama['id_mapel']; $id_kelas = $lama['id_kelas'];
        $isi = $lama['rangkuman']; $tautan = $lama['tautan']; $video_url = $lama['video_url'];
        $dokumen_path = $lama['dokumen_path']; $dokumen_nama = $lama['dokumen_nama'];
    }

    $daftar_mapel = mysqli_query($koneksi, "SELECT * FROM mapel ORDER BY nama_mapel");
    $daftar_kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas");

    if (isset($_POST['btnSimpan'])) {
        $judul = isset($_POST['judul']) ? trim($_POST['judul']) : "";
        $id_mapel = isset($_POST['id_mapel']) ? (int) $_POST['id_mapel'] : 0;
        $id_kelas = isset($_POST['id_kelas']) ? (int) $_POST['id_kelas'] : 0;
        $isi = isset($_POST['isi']) ? trim($_POST['isi']) : "";
        $tautan = isset($_POST['link']) ? trim($_POST['link']) : "";
        $video_url = isset($_POST['video']) ? trim($_POST['video']) : "";

        $cek_mapel = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM mapel WHERE id_mapel = $id_mapel");
        $cek_kelas = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM kelas WHERE id_kelas = $id_kelas");

        // cek file dokumen (kalau ada) - belum disimpan, hanya diperiksa
        $ada_file = (isset($_FILES['dokumen']) && $_FILES['dokumen']['error'] != UPLOAD_ERR_NO_FILE);
        $ekstensi = "";
        if ($ada_file) {
            $ekstensi = strtolower(pathinfo($_FILES['dokumen']['name'], PATHINFO_EXTENSION));
        }

        if ($judul == "") {
            $pesan = "Judul materi wajib diisi!";
        } elseif ($cek_mapel == 0 || $cek_kelas == 0) {
            $pesan = "Pilih mata pelajaran dan kelas!";
        } elseif ($tautan != "" && !filter_var($tautan, FILTER_VALIDATE_URL)) {
            $pesan = "Tautan materi harus berupa alamat lengkap (https://...)!";
        } elseif ($video_url != "" && !filter_var($video_url, FILTER_VALIDATE_URL)) {
            $pesan = "Tautan video harus berupa alamat lengkap (https://...)!";
        } elseif ($ada_file && $_FILES['dokumen']['error'] != UPLOAD_ERR_OK) {
            $pesan = "Dokumen gagal diunggah. Ukuran terlalu besar atau terjadi kesalahan.";
        } elseif ($ada_file && $ekstensi != 'pdf' && $ekstensi != 'pptx') {
            $pesan = "Dokumen harus berformat PDF atau PPTX!";
        } elseif ($ada_file && $_FILES['dokumen']['size'] > 5 * 1024 * 1024) {
            $pesan = "Ukuran dokumen maksimal 5 MB!";
        } else {
            // ----- semua valid, simpan dokumen -----
            if ($ada_file) {
                $nama_simpan = uniqid("materi_") . "." . $ekstensi;
                move_uploaded_file($_FILES['dokumen']['tmp_name'], "../assets/uploads/" . $nama_simpan);

                hapus_dokumen($dokumen_path);            // file lama diganti
                $dokumen_path = $nama_simpan;
                $dokumen_nama = $_FILES['dokumen']['name'];
            } elseif (isset($_POST['hapus_dokumen'])) {
                hapus_dokumen($dokumen_path);
                $dokumen_path = "";
                $dokumen_nama = "";
            }

            $judul_db = mysqli_real_escape_string($koneksi, $judul);
            $isi_db = mysqli_real_escape_string($koneksi, $isi);
            $tautan_db = mysqli_real_escape_string($koneksi, $tautan);
            $video_db = mysqli_real_escape_string($koneksi, $video_url);
            $path_db = mysqli_real_escape_string($koneksi, $dokumen_path);
            $nama_db = mysqli_real_escape_string($koneksi, $dokumen_nama);

            if ($id > 0) {
                $query = "UPDATE materi SET judul = '$judul_db', id_mapel = $id_mapel, id_kelas = $id_kelas,
                          rangkuman = '$isi_db', tautan = '$tautan_db', video_url = '$video_db',
                          dokumen_path = '$path_db', dokumen_nama = '$nama_db'
                          WHERE id_materi = $id AND id_guru = $id_guru";
            } else {
                $query = "INSERT INTO materi(id_guru, id_mapel, id_kelas, judul, rangkuman, tautan, video_url, dokumen_path, dokumen_nama, tanggal_materi)
                          VALUES ($id_guru, $id_mapel, $id_kelas, '$judul_db', '$isi_db', '$tautan_db', '$video_db', '$path_db', '$nama_db', CURDATE())";
            }

            if (mysqli_query($koneksi, $query)) {
                header("Location:guru-tambah.php?pesan=simpan");
                exit();
            } else {
                $pesan = "Terjadi Kesalahan: " . mysqli_error($koneksi);
            }
        }
    }

    if ($id > 0) { $judul_halaman = "Ubah materi"; } else { $judul_halaman = "Tambah materi"; }
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Materi | Mindora</title>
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
      <h2 class="h3 fw-bold m-0"><?php echo $judul_halaman; ?></h2>
      <a class="btn btn-outline-secondary" href="guru-materi.php">Kembali</a>
    </div>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-danger text-center'>" . h($pesan) . "</p>";
      }
    ?>

    <form action="guru-tambah.php" method="post" enctype="multipart/form-data" class="card card-body vstack gap-3">
      <input type="hidden" name="id" value="<?php echo $id; ?>">
      <div><label class="form-label" for="m-judul">Judul materi</label><input class="form-control" id="m-judul"
          name="judul" required maxlength="150" value="<?php echo h($judul); ?>"></div>
      <div class="row g-3">
        <div class="col-sm-6">
          <div><label class="form-label" for="m-mapel">Mata pelajaran</label>
            <select class="form-select" id="m-mapel" name="id_mapel" required>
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
        <div class="col-sm-6">
          <div><label class="form-label" for="m-kelas">Kelas</label>
            <select class="form-select" id="m-kelas" name="id_kelas" required>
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
      <div>
        <label class="form-label" for="m-isi">Isi materi (rangkuman)</label>
        <textarea class="form-control" id="m-isi" name="isi" rows="6"><?php echo h($isi); ?></textarea>
      </div>
      <div>
        <label class="form-label" for="m-dok">Dokumen materi (PDF atau PPTX, maksimal 5 MB)</label>
        <input class="form-control" id="m-dok" name="dokumen" type="file" accept=".pdf,.pptx">
        <?php if ($dokumen_path != "") { ?>
          <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="hapus_dokumen" id="m-hapus">
            <label class="form-check-label" for="m-hapus">
              Dokumen saat ini: <b><?php echo h($dokumen_nama); ?></b> &mdash; centang untuk menghapus (atau pilih file baru untuk mengganti)
            </label>
          </div>
        <?php } ?>
      </div>
      <div>
        <label class="form-label" for="m-video">Video pembelajaran (opsional)</label>
        <input class="form-control" id="m-video" name="video" type="url" placeholder="https://youtube.com/..." value="<?php echo h($video_url); ?>">
      </div>
      <div>
        <label class="form-label" for="m-link">Tautan materi (opsional)</label>
        <input class="form-control" id="m-link" name="link" type="url" placeholder="https://" value="<?php echo h($tautan); ?>">
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="index.php">Batal</a>
        <button class="btn btn-primary" type="submit" name="btnSimpan">Simpan materi</button>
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
