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

    if (isset($_GET['pesan']) && $_GET['pesan'] == 'tambah') {
        $pesan = "Pengguna baru berhasil ditambahkan.";
    }
    if (isset($_GET['pesan']) && $_GET['pesan'] == 'ubah') {
        $pesan = "Data pengguna berhasil diubah.";
    }

    // ----- hapus pengguna -----
    if (isset($_POST['btnHapus'])) {
        $id = (int) $_POST['id'];

        if ($id == $_SESSION['id_akun']) {
            $pesan = "Anda tidak bisa menghapus akun sendiri!";
            $tipe = "danger";
        } else {
            // pengguna yang sudah punya materi/kuis/komentar tidak bisa dihapus (akan error), jadi kita tangkap
            try {
                $hapus = mysqli_query($koneksi, "DELETE FROM akun WHERE id_akun = $id");
            } catch (mysqli_sql_exception $e) {
                $hapus = false;
            }

            if ($hapus) {
                $pesan = "Pengguna berhasil dihapus.";
            } else {
                $pesan = "Pengguna tidak bisa dihapus karena sudah punya data (materi, kuis, atau komentar). Nonaktifkan saja akunnya.";
                $tipe = "danger";
            }
        }
    }

    // ----- aktifkan / nonaktifkan pengguna -----
    if (isset($_POST['btnStatus'])) {
        $id = (int) $_POST['id'];

        if ($id == $_SESSION['id_akun']) {
            $pesan = "Anda tidak bisa menonaktifkan akun sendiri!";
            $tipe = "danger";
        } else {
            mysqli_query($koneksi, "UPDATE akun SET status_akun = IF(status_akun = 'aktif', 'nonaktif', 'aktif') WHERE id_akun = $id");
            $pesan = "Status pengguna berhasil diubah.";
        }
    }

    // ----- filter & pencarian -----
    $filter_role = "";
    if (isset($_GET['role']) && in_array($_GET['role'], array('admin', 'guru', 'siswa'))) {
        $filter_role = $_GET['role'];
    }

    $cari = "";
    if (isset($_GET['cari'])) {
        $cari = trim($_GET['cari']);
    }
    $cari_aman = mysqli_real_escape_string($koneksi, $cari);

    $where = "WHERE 1 = 1";
    if ($filter_role != "") {
        $where .= " AND akun.role = '$filter_role'";
    }
    if ($cari != "") {
        $where .= " AND (akun.nama LIKE '%$cari_aman%' OR akun.email LIKE '%$cari_aman%')";
    }

    // ----- halaman (pagination) -----
    $limit = 5;
    $halaman = 1;
    if (isset($_GET['halaman']) && (int) $_GET['halaman'] > 1) {
        $halaman = (int) $_GET['halaman'];
    }

    $jlh_data = hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM akun $where");
    $jlh_halaman = max(1, ceil($jlh_data / $limit));
    if ($halaman > $jlh_halaman) {
        $halaman = $jlh_halaman;
    }
    $offset = ($halaman * $limit) - $limit;

    $hasil = mysqli_query($koneksi, "SELECT akun.*, kelas.nama_kelas FROM akun
                                     LEFT JOIN kelas ON kelas.id_kelas = akun.id_kelas
                                     $where ORDER BY akun.id_akun DESC LIMIT $offset, $limit");
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengguna | Mindora</title>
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
        <li class="nav-item"><a class="nav-link" href="kata-terlarang.php">Filter Kata</a></li>
        <li class="nav-item"><a class="nav-link active" href="pengguna.php">Pengguna</a></li>
      </ul>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <h2 class="h3 fw-bold m-0">Pengguna</h2>
      <a class="btn btn-primary" href="pengguna-tambah.php">+ Tambah</a>
    </div>

    <?php
      if ($pesan != "") {
        echo "<p class='alert alert-$tipe text-center'>$pesan</p>";
      }
    ?>

    <form method="GET" action="pengguna.php" class="row g-2 mb-3">
      <div class="col-sm-4 col-md-3">
        <select class="form-select" name="role" aria-label="Filter role">
          <option value="">Semua role</option>
          <option value="admin" <?php if ($filter_role == 'admin') echo "selected"; ?>>Admin</option>
          <option value="guru" <?php if ($filter_role == 'guru') echo "selected"; ?>>Guru</option>
          <option value="siswa" <?php if ($filter_role == 'siswa') echo "selected"; ?>>Siswa</option>
        </select>
      </div>
      <div class="col-sm-8 col-md-6">
        <input class="form-control" name="cari" placeholder="Cari nama atau email" value="<?php echo h($cari); ?>">
      </div>
      <div class="col-auto">
        <button class="btn btn-primary" type="submit">Cari</button>
        <a class="btn btn-outline-secondary" href="pengguna.php">Reset</a>
      </div>
    </form>

    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <tr>
              <th>Nama</th><th>Email</th><th>Role</th><th>Kelas</th><th>NIS / NIP</th><th>Status</th><th>Aksi</th>
            </tr>
            <?php
              if ($jlh_data == 0) {
                echo "<tr><td colspan='7' class='text-center text-body-secondary py-4'>Tidak ada pengguna yang cocok.</td></tr>";
              }

              foreach ($hasil as $data) {
                $diri_sendiri = ($data['id_akun'] == $_SESSION['id_akun']);

                echo "<tr>";
                echo "<td class='fw-semibold'>" . h($data['nama']);
                if ($diri_sendiri) {
                  echo " <span class='text-body-secondary small'>(Anda)</span>";
                }
                echo "</td>";
                echo "<td>" . h($data['email']) . "</td>";
                echo "<td><span class='badge text-bg-primary'>" . h(ucfirst($data['role'])) . "</span></td>";
                echo "<td>" . h($data['nama_kelas']) . "</td>";
                echo "<td>" . h($data['nomor_induk']) . "</td>";

                if ($data['status_akun'] == 'aktif') {
                  echo "<td><span class='badge text-bg-success'>Aktif</span></td>";
                } else {
                  echo "<td><span class='badge text-bg-secondary'>Nonaktif</span></td>";
                }

                echo "<td><div class='d-flex flex-wrap gap-2'>";
                echo "<a class='btn btn-sm btn-soft' href='pengguna-edit.php?id=$data[id_akun]'>Ubah</a>";

                if (!$diri_sendiri) {
                  // tombol aktif / nonaktif
                  if ($data['status_akun'] == 'aktif') {
                    $teks_status = "Nonaktifkan";
                  } else {
                    $teks_status = "Aktifkan";
                  }
                  echo "<form method='POST'><input type='hidden' name='id' value='$data[id_akun]'>
                        <button class='btn btn-sm btn-soft' type='submit' name='btnStatus'>$teks_status</button></form>";

                  // tombol hapus (ada konfirmasi)
                  echo "<form onsubmit=\"return confirm('Anda yakin mau menghapus pengguna ini?')\" method='POST'>
                        <input type='hidden' name='id' value='$data[id_akun]'>
                        <button class='btn btn-sm btn-soft-danger' type='submit' name='btnHapus'>Hapus</button></form>";
                }
                echo "</div></td>";
                echo "</tr>";
              }
            ?>
          </table>
        </div>
      </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 mx-3">
      <span class="text-body-secondary small">
        <?php echo $jlh_data; ?> pengguna &middot; halaman <?php echo $halaman; ?> dari <?php echo $jlh_halaman; ?>
      </span>
      <div class="d-flex flex-wrap gap-1">
        <?php
          // tombol nomor halaman (filter & pencarian ikut dibawa)
          $param = array();
          if ($filter_role != "") { $param['role'] = $filter_role; }
          if ($cari != "") { $param['cari'] = $cari; }

          if ($halaman > 1) {
            $prev_link = "pengguna.php?" . http_build_query($param + ['halaman' => $halaman - 1]);
            echo "<a class='btn btn-sm btn-outline-primary' href='" . h($prev_link) . "'>&laquo;</a>";
          }

          for ($i = 1; $i <= $jlh_halaman; $i++) {
            $link = "pengguna.php?" . http_build_query($param + ['halaman' => $i]);

            if ($i == $halaman) {
              echo "<a class='btn btn-sm btn-primary' href='" . h($link) . "'>$i</a>";
            } else {
              echo "<a class='btn btn-sm btn-outline-primary' href='" . h($link) . "'>$i</a>";
            }
          }

          if ($halaman < $jlh_halaman) {
            $next_link = "pengguna.php?" . http_build_query($param + ['halaman' => $halaman + 1]);
            echo "<a class='btn btn-sm btn-outline-primary' href='" . h($next_link) . "'>&raquo;</a>";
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
