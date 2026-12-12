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

$daftar_kartu_mapel = [];
$daftar_mapel = null;
$riwayat_nilai = null;
$filter_mapel = 0;
$cari = "";

$jlh_materi_kelas = 0;
$jlh_mapel_kelas = 0;
$jlh_kuis_aktif = 0;
$jlh_data = 0;
$jlh_halaman = 1;
$hal_materi = 1;

// materi, kuis aktif, dan riwayat nilai sesuai kelas & akun siswa ini
if ($id_kelas > 0) {
    if (isset($_GET['mapel']) && (int) $_GET['mapel'] > 0) {
        $filter_mapel = (int) $_GET['mapel'];
    }
    if (isset($_GET['cari'])) {
        $cari = trim($_GET['cari']);
    }
    $cari_aman = mysqli_real_escape_string($koneksi, $cari);

    // angka ringkasan
    $jlh_materi_kelas = (int) hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM materi WHERE id_kelas = $id_kelas");
    $jlh_mapel_kelas = (int) hitung($koneksi, "SELECT COUNT(DISTINCT id_mapel) AS jumlah FROM materi WHERE id_kelas = $id_kelas");

    try {
        $jlh_kuis_aktif = (int) hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM kuis WHERE id_kelas = $id_kelas AND status = 'aktif'");
    } catch (mysqli_sql_exception $e) {
        $jlh_kuis_aktif = 0;
    }

    // dropdown mata pelajaran
    $daftar_mapel = mysqli_query($koneksi, "SELECT DISTINCT mapel.*
                                            FROM materi
                                            JOIN mapel ON mapel.id_mapel = materi.id_mapel
                                            WHERE materi.id_kelas = $id_kelas
                                            ORDER BY mapel.nama_mapel ASC");

    $where = "materi.id_kelas = $id_kelas";
    if ($filter_mapel > 0) {
        $where .= " AND materi.id_mapel = $filter_mapel";
    }
    if ($cari != "") {
        $where .= " AND (mapel.nama_mapel LIKE '%$cari_aman%' OR materi.judul LIKE '%$cari_aman%' OR materi.rangkuman LIKE '%$cari_aman%' OR akun.nama LIKE '%$cari_aman%')";
    }

    $q_semua = mysqli_query($koneksi, "SELECT materi.id_materi, materi.id_mapel, materi.judul, materi.tanggal_materi,
                                              mapel.nama_mapel, akun.nama AS nama_guru
                                       FROM materi
                                       JOIN mapel ON mapel.id_mapel = materi.id_mapel
                                       JOIN akun ON akun.id_akun = materi.id_guru
                                       WHERE $where
                                       ORDER BY materi.id_materi DESC");

    $kelompok_mapel = [];
    if ($q_semua) {
        while ($row = mysqli_fetch_assoc($q_semua)) {
            $idm = (int) $row['id_mapel'];
            if (!isset($kelompok_mapel[$idm])) {
                $kelompok_mapel[$idm] = [
                    'id_mapel'        => $idm,
                    'nama_mapel'      => $row['nama_mapel'],
                    'id_materi_buka'  => (int) $row['id_materi'],
                    'judul_terbaru'   => $row['judul'],
                    'tanggal_terbaru' => $row['tanggal_materi'],
                    'guru_list'       => [],
                    'jumlah_materi'   => 0,
                ];
            }
            $kelompok_mapel[$idm]['jumlah_materi']++;
            if (!in_array($row['nama_guru'], $kelompok_mapel[$idm]['guru_list'], true)) {
                $kelompok_mapel[$idm]['guru_list'][] = $row['nama_guru'];
            }
        }
    }

    $semua_mapel_arr = array_values($kelompok_mapel);
    usort($semua_mapel_arr, function ($a, $b) {
        return strcasecmp($a['nama_mapel'], $b['nama_mapel']);
    });

    // pagination mata pelajaran
    $limit = 6;
    if (isset($_GET['hal_materi']) && (int) $_GET['hal_materi'] > 1) {
        $hal_materi = (int) $_GET['hal_materi'];
    }

    $jlh_data = count($semua_mapel_arr);
    $jlh_halaman = max(1, (int) ceil($jlh_data / $limit));
    if ($hal_materi > $jlh_halaman) {
        $hal_materi = $jlh_halaman;
    }
    $offset = ($hal_materi - 1) * $limit;
    $daftar_kartu_mapel = array_slice($semua_mapel_arr, $offset, $limit);

    // riwayat nilai kuis terakhir milik siswa
    $riwayat_nilai = mysqli_query($koneksi, "SELECT percobaan_kuis.*, kuis.judul AS judul_kuis, mapel.nama_mapel
                                            FROM percobaan_kuis
                                            JOIN kuis ON kuis.id_kuis = percobaan_kuis.id_kuis
                                            JOIN mapel ON mapel.id_mapel = kuis.id_mapel
                                            WHERE percobaan_kuis.id_siswa = $id_siswa
                                              AND percobaan_kuis.waktu_selesai IS NOT NULL
                                            ORDER BY percobaan_kuis.waktu_selesai DESC
                                            LIMIT 3");
}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Beranda Siswa | Mindora</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&family=Bricolage+Grotesque:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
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
        <li class="nav-item"><a class="nav-link" href="murid-profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="murid-materi.php">Materi &amp; Diskusi</a></li>
        <li class="nav-item"><a class="nav-link" href="murid-kuis.php">Kuis</a></li>
      </ul>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <?php $nama_siswa = $saya['nama'] ?? ($_SESSION['nama'] ?? 'Siswa'); ?>
        <h2 class="h3 fw-bold mb-1">Halo, <?php echo h($nama_siswa); ?>!</h2>
        <?php if (!empty($saya['nama_kelas'])): ?>
          <p class="text-body-secondary small m-0">Siswa Kelas <?= h($saya['nama_kelas']) ?></p>
        <?php endif; ?>
      </div>

      <?php if ($jlh_kuis_aktif > 0): ?>
        <a class="btn btn-primary" href="murid-kuis.php">Kerjakan kuis (<?= (int) $jlh_kuis_aktif ?>)</a>
      <?php endif; ?>
    </div>

    <?php if ($id_kelas == 0) { ?>
      <p class="alert alert-warning">Kelas Anda belum diatur, jadi materi belum bisa ditampilkan. Silakan hubungi administrator.</p>
    <?php } else { ?>

      <!-- Ringkasan belajar siswa -->
      <div class="row g-3 mb-4">
        <div class="col-sm-4">
          <div class="card h-100">
            <div class="card-body">
              <div class="text-body-secondary small">Materi di kelas</div>
              <div class="fs-3 fw-bold mt-1"><?= (int) $jlh_materi_kelas ?></div>
            </div>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="card h-100">
            <div class="card-body">
              <div class="text-body-secondary small">Mata pelajaran</div>
              <div class="fs-3 fw-bold mt-1"><?= (int) $jlh_mapel_kelas ?></div>
            </div>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="card h-100">
            <div class="card-body">
              <div class="text-body-secondary small">Kuis aktif</div>
              <div class="fs-3 fw-bold mt-1"><?= (int) $jlh_kuis_aktif ?></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Filter mapel & pencarian -->
      <form method="GET" action="index.php" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
          <select class="form-select" name="mapel" aria-label="Filter mata pelajaran" onchange="this.form.submit()">
            <option value="0">Semua mata pelajaran</option>
            <?php
              if ($daftar_mapel) {
                foreach ($daftar_mapel as $m) {
                  $id_mapel = (int) $m['id_mapel'];
                  $dipilih = ($filter_mapel === $id_mapel) ? "selected" : "";
                  echo "<option value='$id_mapel' $dipilih>" . h($m['nama_mapel']) . "</option>";
                }
              }
            ?>
          </select>
        </div>
        <div class="col-sm-6 col-md-5">
          <input class="form-control" name="cari" placeholder="Cari mata pelajaran, bab materi, atau nama guru" value="<?= h($cari) ?>">
        </div>
        <div class="col-auto">
          <button class="btn btn-primary" type="submit">Cari</button>
          <a class="btn btn-outline-secondary" href="index.php">Reset</a>
        </div>
      </form>

      <?php
        if (empty($daftar_kartu_mapel)) {
          echo "<p class='text-body-secondary'>Belum ada mata pelajaran atau materi yang sesuai untuk kelas Anda.</p>";
        } else {
      ?>

      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
        <?php foreach ($daftar_kartu_mapel as $mapel_item) { ?>
          <?php
            $tgl_tampil = !empty($mapel_item['tanggal_terbaru']) ? date("d-m-Y", strtotime($mapel_item['tanggal_terbaru'])) : "-";
            $nama_guru_tampil = implode(", ", $mapel_item['guru_list']);
          ?>
          <div class="col">
            <div class="card h-100">
              <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center gap-2">
                  <span class="mapel" style="--h:<?php echo h(warna_mapel($mapel_item['nama_mapel'])); ?>">
                    <?php echo h($mapel_item['nama_mapel']); ?>
                  </span>
                  <span class="badge rounded-pill text-bg-light border text-body-secondary">
                    <?php echo (int) $mapel_item['jumlah_materi']; ?> Materi
                  </span>
                </div>

                <h3 class="card-title mt-3 mb-1"><?php echo h($mapel_item['nama_mapel']); ?></h3>
                <div class="meta mb-3">
                  <span class="fw-semibold">Kelas <?php echo h($saya['nama_kelas'] ?? ''); ?></span>
                  <span class="text-body-secondary"> &middot; oleh <?php echo h($nama_guru_tampil); ?></span>
                </div>

                <div class="p-2 px-3 rounded-3 bg-body-tertiary small text-body-secondary mb-3">
                  <div>Terbaru: <span class="fw-semibold text-body"><?php echo h($mapel_item['judul_terbaru']); ?></span></div>
                  <div>Diperbarui: <?php echo h($tgl_tampil); ?></div>
                </div>

                <div class="mt-auto pt-1">
                  <a class="btn btn-sm btn-primary w-100" href="murid-materi.php?id=<?php echo (int) $mapel_item['id_materi_buka']; ?>">
                    Lihat Daftar Materi
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 mx-3">
        <span class="text-body-secondary small">
          <?= (int) $jlh_data ?> mata pelajaran &middot; halaman <?= (int) $hal_materi ?> dari <?= (int) $jlh_halaman ?>
        </span>
        <div class="d-flex flex-wrap gap-1">
          <?php
            $param = [];
            if ($filter_mapel > 0) { $param['mapel'] = $filter_mapel; }
            if ($cari != "") { $param['cari'] = $cari; }

            if ($hal_materi > 1) {
              $prev_link = "index.php?" . http_build_query($param + ['hal_materi' => $hal_materi - 1]);
              echo "<a class='btn btn-sm btn-outline-primary' href='" . h($prev_link) . "'>&laquo;</a>";
            }

            for ($i = 1; $i <= $jlh_halaman; $i++) {
              $link = "index.php?" . http_build_query($param + ['hal_materi' => $i]);
              $cls = ($i === $hal_materi) ? 'btn-primary' : 'btn-outline-primary';
              echo "<a class='btn btn-sm $cls' href='" . h($link) . "'>$i</a>";
            }

            if ($hal_materi < $jlh_halaman) {
              $next_link = "index.php?" . http_build_query($param + ['hal_materi' => $hal_materi + 1]);
              echo "<a class='btn btn-sm btn-outline-primary' href='" . h($next_link) . "'>&raquo;</a>";
            }
          ?>
        </div>
      </div>
      <?php } ?>

      <!-- Riwayat nilai kuis terakhir -->
      <div class="card mt-4">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="h5 fw-bold m-0">Riwayat kuis terakhir</h3>
            <a class="btn btn-sm btn-soft" href="murid-kuis.php">Lihat semua kuis</a>
          </div>

          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead>
                <tr>
                  <th>Kuis</th>
                  <th>Mata Pelajaran</th>
                  <th>Skor</th>
                  <th>Selesai</th>
                  <th class="text-end">Nilai</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  if (!$riwayat_nilai || mysqli_num_rows($riwayat_nilai) == 0) {
                    echo "<tr><td colspan='5' class='text-center text-body-secondary py-3'>Belum ada kuis yang diselesaikan.</td></tr>";
                  } else {
                    foreach ($riwayat_nilai as $r) {
                      $benar = (int) $r['jumlah_benar'];
                      $soal = (int) $r['jumlah_soal'];
                      $selesai = !empty($r['waktu_selesai']) ? date("d-m-Y", strtotime($r['waktu_selesai'])) : "-";
                      $nilai = number_format((float) $r['nilai'], 2);

                      echo "<tr>";
                      echo "<td>" . h($r['judul_kuis']) . "</td>";
                      echo "<td><span class='mapel align-self-start' style='--h:" . h(warna_mapel($r['nama_mapel'])) . "'>" . h($r['nama_mapel']) . "</span></td>";
                      echo "<td class='text-body-secondary small'>$benar dari $soal benar</td>";
                      echo "<td class='text-body-secondary small'>" . h($selesai) . "</td>";
                      echo "<td class='text-end fw-bold text-primary'>" . h($nilai) . "</td>";
                      echo "</tr>";
                    }
                  }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    <?php } ?>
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