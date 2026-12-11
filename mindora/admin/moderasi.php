<?php
    require_once("../includes/koneksi.php");
    require_once("../includes/fungsi.php");

    // halaman ini hanya untuk admin yang sudah login
    if (empty($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        header("Location:../login.php");
        exit();
    }

    $pesan = "";
    $tipe = "success";

    // ----- tampilkan kembali komentar yang tersembunyi -----
    if (isset($_POST['btnTampilkan'])) {
        $id = (int) $_POST['id'];
        mysqli_query($koneksi, "UPDATE komentar SET status = 'tampil', kata_terdeteksi = NULL WHERE id_komentar = $id");
        $pesan = "Komentar ditampilkan kembali.";
    }

    // ----- hapus komentar -----
    if (isset($_POST['btnHapusKomentar'])) {
        $id = (int) $_POST['id'];
        mysqli_query($koneksi, "DELETE FROM komentar WHERE id_komentar = $id");
        $pesan = "Komentar dihapus.";
    }

    // ----- hapus materi guru -----
    if (isset($_POST['btnHapusMateri'])) {
        $id = (int) $_POST['id'];
        $cek = mysqli_query($koneksi, "SELECT dokumen_path FROM materi WHERE id_materi = $id");
        $row = mysqli_fetch_array($cek);

        if ($row) {
            hapus_dokumen($row['dokumen_path']);
            mysqli_query($koneksi, "DELETE FROM materi WHERE id_materi = $id");
            $pesan = "Materi dihapus.";
        }
    }

    $komentar = mysqli_query($koneksi, "SELECT komentar.*, akun.nama, akun.role, materi.judul FROM komentar
                                        JOIN akun ON akun.id_akun = komentar.id_akun
                                        JOIN materi ON materi.id_materi = komentar.id_materi
                                        WHERE komentar.status = 'tersembunyi'
                                        ORDER BY komentar.id_komentar DESC LIMIT 50");

    $materi = mysqli_query($koneksi, "SELECT materi.*, akun.nama AS nama_guru, mapel.nama_mapel, kelas.nama_kelas FROM materi
                                      JOIN akun ON akun.id_akun = materi.id_guru
                                      JOIN mapel ON mapel.id_mapel = materi.id_mapel
                                      JOIN kelas ON kelas.id_kelas = materi.id_kelas
                                      ORDER BY materi.id_materi DESC LIMIT 50");

  // halaman komentar tersembunyi
    $where_komentar = "WHERE komentar.status = 'tersembunyi'";
    $limit_komentar = 10;
    $hal_komentar = 1;
    if (isset($_GET['hal_komentar']) && (int) $_GET['hal_komentar'] > 1) {
        $hal_komentar = (int) $_GET['hal_komentar'];
    }

    // Hitung khusus komentar yang berstatus 'tersembunyi'
    $jlh_komentar = (int) hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM komentar $where_komentar");
    $jlh_hal_komentar = max(1, (int) ceil($jlh_komentar / $limit_komentar));

    if ($hal_komentar > $jlh_hal_komentar) {
        $hal_komentar = $jlh_hal_komentar;
    }

    $offset_komentar = ($hal_komentar - 1) * $limit_komentar;

    // Ambil data komentar tersembunyi sesuai halaman
    $komentar = mysqli_query($koneksi, "SELECT komentar.*, akun.nama, akun.role, materi.judul
                                        FROM komentar
                                        JOIN akun ON akun.id_akun = komentar.id_akun
                                        JOIN materi ON materi.id_materi = komentar.id_materi
                                        $where_komentar
                                        ORDER BY komentar.id_komentar DESC
                                        LIMIT $offset_komentar, $limit_komentar");

  //halaman materi dari guru
    // $where_materi = "WHERE komentar.status = 'tersembunyi'";
    $limit_materi = 10;
    $hal_materi = 1;
    if (isset($_GET['hal_materi']) && (int) $_GET['hal_materi'] > 1) {
        $hal_materi = (int) $_GET['hal_materi'];
    }

    // Hitung khusus komentar yang berstatus 'tersembunyi'
    $jlh_materi = (int) hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM materi");
    $jlh_hal_materi = max(1, (int) ceil($jlh_materi / $limit_materi));

    if ($hal_materi > $jlh_hal_materi) {
        $hal_materi = $jlh_hal_materi;
    }

    $offset_materi = ($hal_materi - 1) * $limit_materi;

    // Ambil data materi sesuai halaman
    $materi = mysqli_query($koneksi, "SELECT materi.*, akun.nama AS nama_guru, mapel.nama_mapel, kelas.nama_kelas 
                                      FROM materi
                                      JOIN akun ON akun.id_akun = materi.id_guru
                                      JOIN mapel ON mapel.id_mapel = materi.id_mapel
                                      JOIN kelas ON kelas.id_kelas = materi.id_kelas
                                      ORDER BY materi.id_materi DESC 
                                      LIMIT $offset_materi, $limit_materi");
    
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Moderasi konten | Mindora</title>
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
        <li class="nav-item"><a class="nav-link active" href="moderasi.php">Konten</a></li>
        <li class="nav-item"><a class="nav-link" href="kata-terlarang.php">Filter Kata</a></li>
        <li class="nav-item"><a class="nav-link" href="pengguna.php">Pengguna</a></li>
      </ul>
    </div>

    <h2 class="h3 fw-bold ">Moderasi Konten</h2>
    <p class="text-body-secondary mb-3">Komentar yang memuat kata terlarang otomatis disembunyikan.</p>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-$tipe text-center'>$pesan</p>";
      }
    ?>

    <div class="mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="h5 fw-bold m-0">Komentar tersembunyi</h3>
          </div>
          <div class="table-responsive">
            <table class="table align-middle rounded-5 mb-0">
              <tr><th>Penulis</th><th>Komentar</th><th>Materi</th><th>Penyebab</th><th>Waktu</th><th>Aksi</th></tr>
              <?php
                if (mysqli_num_rows($komentar) == 0) {
                  echo "<tr><td colspan='6' class='text-center text-body-secondary py-4'>Tidak ada komentar yang tersembunyi.</td></tr>";
                }

                foreach ($komentar as $data) {
                  echo "<tr>";
                  echo "<td>" . h($data['nama']) . " <span class='badge text-bg-secondary'>" . h(ucfirst($data['role'])) . "</span></td>";
                  echo "<td style='max-width:280px'>" . h(strlen($data['isi']) > 140 ? substr($data['isi'], 0, 140) . '...' : $data['isi']) . "</td>";
                  echo "<td>" . h($data['judul']) . "</td>";

                  if ($data['kata_terdeteksi'] != "") {
                    echo "<td>Kata terlarang: <b>" . h($data['kata_terdeteksi']) . "</b></td>";
                  } else {
                    echo "<td>Disembunyikan guru</td>";
                  }

                  echo "<td>" . tampil_waktu($data['created_at']) . "</td>";
                  echo "<td><div class='d-flex flex-wrap gap-2'>
                        <form method='POST'><input type='hidden' name='id' value='$data[id_komentar]'>
                        <button class='btn btn-sm btn-soft' type='submit' name='btnTampilkan'>Tampilkan</button></form>
                        <form onsubmit=\"return confirm('Hapus komentar ini?')\" method='POST'><input type='hidden' name='id' value='$data[id_komentar]'>
                        <button class='btn btn-sm btn-soft-danger' type='submit' name='btnHapusKomentar'>Hapus</button></form>
                        </div></td>";
                  echo "</tr>";
                }
              ?>
            </table>
          </div>
        </div>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 mx-3">
        <span class="text-body-secondary small">
          <?= (int) $jlh_komentar ?> komentar tersembunyi &middot; halaman <?= (int) $hal_komentar ?> dari <?= (int) $jlh_hal_komentar ?>
        </span>

        <div class="d-flex flex-wrap gap-1">
          <?php
            $param_komentar = $_GET;
            unset($param_komentar['hal_komentar']);

            if ($hal_komentar > 1) {
              $prev_url = "?" . http_build_query($param_komentar + ['hal_komentar' => $hal_komentar - 1]);
              echo "<a class='btn btn-sm btn-outline-primary' href='" . h($prev_url) . "'>&laquo;</a>";
            }

            for ($i = 1; $i <= $jlh_hal_komentar; $i++) {
              $url = "?" . http_build_query($param_komentar + ['hal_komentar' => $i]);
              $cls = ($i === $hal_komentar) ? 'btn-primary' : 'btn-outline-primary';
              echo "<a class='btn btn-sm $cls' href='" . h($url) . "'>$i</a>";
            }

            if ($hal_komentar < $jlh_hal_komentar) {
              $next_url = "?" . http_build_query($param_komentar + ['hal_komentar' => $hal_komentar + 1]);
              echo "<a class='btn btn-sm btn-outline-primary' href='" . h($next_url) . "'>&raquo;</a>";
            }
          ?>
        </div>
      </div>
    </div>

    <h3 class="h5 fw-bold"></h3>
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3 class="h5 fw-bold m-0">Materi dari guru</h3>
        </div>
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <tr><th>Judul</th><th>Guru</th><th>Mapel</th><th>Kelas</th><th>Tanggal</th><th>Aksi</th></tr>
            <?php
              if (mysqli_num_rows($materi) == 0) {
                echo "<tr><td colspan='6' class='text-center text-body-secondary py-4'>Belum ada materi.</td></tr>";
              }

              foreach ($materi as $data) {
                echo "<tr>";
                echo "<td class='fw-semibold'>" . h($data['judul']) . "</td>";
                echo "<td>" . h($data['nama_guru']) . "</td>";
                echo "<td>" . h($data['nama_mapel']) . "</td>";
                echo "<td>" . h($data['nama_kelas']) . "</td>";
                echo "<td>" . date("d-m-Y", strtotime($data['tanggal_materi'])) . "</td>";
                echo "<td><form onsubmit=\"return confirm('Hapus materi ini beserta diskusinya?')\" method='POST'>
                      <input type='hidden' name='id' value='$data[id_materi]'>
                      <button class='btn btn-sm btn-soft-danger' type='submit' name='btnHapusMateri'>Hapus</button></form></td>";
                echo "</tr>";
              }
            ?>
          </table>
        </div>
      </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 mx-3">
      <span class="text-body-secondary small">
        <?= (int) $jlh_materi ?> materi &middot; halaman <?= (int) $hal_materi ?> dari <?= (int) $jlh_hal_materi ?>
      </span>

      <div class="d-flex flex-wrap gap-1">
        <?php
          $param_materi = $_GET;
          unset($param_materi['hal_materi']);

          if ($hal_materi > 1) {
            $prev_url = "?" . http_build_query($param_materi + ['hal_materi' => $hal_materi - 1]);
            echo "<a class='btn btn-sm btn-outline-primary' href='" . h($prev_url) . "'>&laquo;</a>";
          }

          for ($i = 1; $i <= $jlh_hal_materi; $i++) {
            $url = "?" . http_build_query($param_materi + ['hal_materi' => $i]);
            $cls = ($i === $hal_materi) ? 'btn-primary' : 'btn-outline-primary';
            echo "<a class='btn btn-sm $cls' href='" . h($url) . "'>$i</a>";
          }

          if ($hal_materi < $jlh_hal_materi) {
            $next_url = "?" . http_build_query($param_materi + ['hal_materi' => $hal_materi + 1]);
            echo "<a class='btn btn-sm btn-outline-primary' href='" . h($next_url) . "'>&raquo;</a>";
          }
        ?>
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
