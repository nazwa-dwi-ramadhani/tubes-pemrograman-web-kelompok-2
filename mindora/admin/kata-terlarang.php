<?php
    require_once("../includes/koneksi.php");
    require_once("../includes/fungsi.php");

    // halaman ini hanya untuk admin yang sudah login
    if (empty($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        header("Location:../login.php");
        exit();
    }

    require_once("../includes/filter.php");

    $pesan = "";
    $tipe = "success";
    $hasil_uji = "";

    // ----- tambah kata -----
    if (isset($_POST['btnTambah'])) {
        $kata = strtolower(trim($_POST['kata']));
        $kata_db = mysqli_real_escape_string($koneksi, $kata);
        $id_admin = $_SESSION['id_akun'];

        if ($kata == "") {
            $pesan = "Kata tidak boleh kosong!";
            $tipe = "danger";
        } else {
            $cek = mysqli_query($koneksi, "SELECT id_kata FROM kata_terlarang WHERE kata = '$kata_db'");

            if (mysqli_num_rows($cek) > 0) {
                $pesan = "Kata tersebut sudah ada di daftar!";
                $tipe = "danger";
            } else {
                mysqli_query($koneksi, "INSERT INTO kata_terlarang(kata, id_admin) VALUES ('$kata_db', $id_admin)");
                $pesan = "Kata berhasil ditambahkan.";
            }
        }
    }

    // ----- hapus kata -----
    if (isset($_POST['btnHapus'])) {
        $id = (int) $_POST['id'];
        mysqli_query($koneksi, "DELETE FROM kata_terlarang WHERE id_kata = $id");
        $pesan = "Kata berhasil dihapus dari daftar.";
    }

    // ----- uji filter -----
    $teks_uji = "";
    if (isset($_POST['btnUji'])) {
        $teks_uji = $_POST['teks_uji'];
        $ketemu = cek_kata_terlarang($koneksi, $teks_uji);

        if ($ketemu != "") {
            $hasil_uji = "<p class='alert alert-danger mt-3 mb-0'>Komentar ini akan <b>disembunyikan</b> karena memuat kata: <b>" . h($ketemu) . "</b></p>";
        } else {
            $hasil_uji = "<p class='alert alert-success mt-3 mb-0'>Komentar ini aman, akan <b>ditampilkan</b>.</p>";
        }
    }

    $daftar = mysqli_query($koneksi, "SELECT * FROM kata_terlarang ORDER BY kata");

    // ----- pagination kata terlarang -----
    $limit_kata = 5;
    $hal_kata = 1;
    if (isset($_GET['hal_kata']) && (int) $_GET['hal_kata'] > 1) {
        $hal_kata = (int) $_GET['hal_kata'];
    }

    $jlh_kata = (int) hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM kata_terlarang");
    $jlh_hal_kata = max(1, (int) ceil($jlh_kata / $limit_kata));

    if ($hal_kata > $jlh_hal_kata) {
        $hal_kata = $jlh_hal_kata;
    }

    $offset_kata = ($hal_kata - 1) * $limit_kata;

    $kata_terlarang = mysqli_query($koneksi, "SELECT * FROM kata_terlarang
                                              ORDER BY id_kata DESC
                                              LIMIT $offset_kata, $limit_kata");
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kata Terlarang | Mindora</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&family=Bricolage+Grotesque:wght@700;800&display=swap" rel="stylesheet">
  <link href="../assets/css/style1.css" rel="stylesheet">
  <link id="css-tema" href="<?= ($_COOKIE['tema'] ?? '') === 'gelap' ? '../assets/css/tema-gelap.css' : '' ?>" rel="stylesheet">
  <link id="favicon" rel="icon" href="../assets/image/<?= ($_COOKIE['tema'] ?? '') === 'gelap' ? 'mindora-dark.png' : 'mindora-light.png' ?>" type="image/x-icon">
</head>

<body class="bg-body-tertiary d-flex flex-column min-vh-100">

  <?php include("../includes/header.php"); ?>

  <div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <ul class="nav nav-tabs">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="kelas-mapel.php">Master Data</a></li>
        <li class="nav-item"><a class="nav-link" href="moderasi.php">Konten</a></li>
        <li class="nav-item"><a class="nav-link active" href="kata-terlarang.php">Filter Kata</a></li>
        <li class="nav-item"><a class="nav-link" href="pengguna.php">Pengguna</a></li>
      </ul>
    </div>

    <h2 class="h3 fw-bold mb-1">Kata terlarang</h2>
    <p class="text-body-secondary">Komentar siswa yang memuat salah satu kata di bawah otomatis disembunyikan, tanpa perlu disetujui manual.</p>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-$tipe text-center'>" . h($pesan) . "</p>";
      }
    ?>

    <div class="row g-3">
      <div class="col-lg-6">
        <div class="card card-body vstack gap-3">
          <form method="POST" action="kata-terlarang.php" class="d-flex gap-2">
            <input class="form-control" name="kata" maxlength="100" placeholder="Tambah kata terlarang" aria-label="Kata terlarang" required>
            <button class="btn btn-primary text-nowrap" type="submit" name="btnTambah">+ Tambah</button>
          </form>

          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <tr><th>Kata</th><th>Ditambahkan</th><th></th></tr>
              <?php
                if (mysqli_num_rows($kata_terlarang) == 0) {
                  echo "<tr><td colspan='3' class='text-center text-body-secondary py-3'>Belum ada kata terlarang.</td></tr>";
                }

                foreach ($kata_terlarang as $data) {
                  echo "<tr>";
                  echo "<td class='fw-semibold'>" . h($data['kata']) . "</td>";
                  echo "<td>" . date("d-m-Y", strtotime($data['created_at'])) . "</td>";
                  echo "<td class='text-end'><form onsubmit=\"return confirm('Hapus kata ini dari daftar?')\" method='POST'>
                        <input type='hidden' name='id' value='$data[id_kata]'>
                        <button class='btn btn-sm btn-soft-danger' type='submit' name='btnHapus'>Hapus</button></form></td>";
                  echo "</tr>";
                }
              ?>
            </table>
          </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 mx-3">
          <span class="text-body-secondary small">
            <?= (int) $jlh_kata ?> kata &middot; halaman <?= (int) $hal_kata ?> dari <?= (int) $jlh_hal_kata ?>
          </span>

          <div class="d-flex flex-wrap gap-1">
            <?php
              $param_kata = $_GET;
              unset($param_kata['hal_kata']);

              if ($hal_kata > 1) {
                $prev_url = "?" . http_build_query($param_kata + ['hal_kata' => $hal_kata - 1]);
                echo "<a class='btn btn-sm btn-outline-primary' href='" . h($prev_url) . "'>&laquo;</a>";
              } 

              for ($i = 1; $i <= $jlh_hal_kata; $i++) {
                $url = "?" . http_build_query($param_kata + ['hal_kata' => $i]);
                $cls = ($i === $hal_kata) ? 'btn-primary' : 'btn-outline-primary';
                echo "<a class='btn btn-sm $cls' href='" . h($url) . "'>$i</a>";
              }

              if ($hal_kata < $jlh_hal_kata) {
                $next_url = "?" . http_build_query($param_kata + ['hal_kata' => $hal_kata + 1]);
                echo "<a class='btn btn-sm btn-outline-primary' href='" . h($next_url) . "'>&raquo;</a>";
              }
            ?>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <form method="POST" action="kata-terlarang.php" class="card card-body vstack gap-3">
          <h3 class="h5 fw-bold m-0">Coba filter</h3>
          <div>
            <label class="form-label" for="k-uji">Ketik contoh komentar</label>
            <textarea class="form-control" id="k-uji" name="teks_uji" rows="3"><?php echo h($teks_uji); ?></textarea>
          </div>
          <div><button class="btn btn-primary" type="submit" name="btnUji">Cek komentar</button></div>
          <?php echo $hasil_uji; ?>
        </form>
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
