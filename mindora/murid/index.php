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

      $daftar = null;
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
              $where .= " AND (materi.judul LIKE '%$cari_aman%' OR materi.rangkuman LIKE '%$cari_aman%' OR akun.nama LIKE '%$cari_aman%')";
          }

          // pagination materi
          $limit = 6;
          if (isset($_GET['hal_materi']) && (int) $_GET['hal_materi'] > 1) {
              $hal_materi = (int) $_GET['hal_materi'];
          }

          $jlh_data = (int) hitung($koneksi, "SELECT COUNT(*) AS jumlah
                                              FROM materi
                                              JOIN akun ON akun.id_akun = materi.id_guru
                                              WHERE $where");
          $jlh_halaman = max(1, (int) ceil($jlh_data / $limit));
          if ($hal_materi > $jlh_halaman) {
              $hal_materi = $jlh_halaman;
          }
          $offset = ($hal_materi - 1) * $limit;

          $daftar = mysqli_query($koneksi, "SELECT materi.*, mapel.nama_mapel, akun.nama AS nama_guru
                                            FROM materi
                                            JOIN mapel ON mapel.id_mapel = materi.id_mapel
                                            JOIN akun ON akun.id_akun = materi.id_guru
                                            WHERE $where
                                            ORDER BY materi.id_materi DESC
                                            LIMIT $offset, $limit");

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
          <h2 class="h3 fw-bold mb-1">Halo, <?php echo $nama_siswa ?>!</h2>
          <?php if (!empty($saya['nama_kelas'])): ?>
            <p class="text-body-secondary small m-0">Siswa Kelas <?= h($saya['nama_kelas']) ?></p>
          <?php endif; ?>
        </div>

        <?php if ($jlh_kuis_aktif > 0): ?>
          <a class="btn btn-sm btn-primary" href="murid-kuis.php">Kerjakan kuis (<?= (int) $jlh_kuis_aktif ?>)</a>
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
            <input class="form-control" name="cari" placeholder="Cari judul, rangkuman, atau nama guru" value="<?= h($cari) ?>">
          </div>
          <div class="col-auto">
            <button class="btn btn-primary" type="submit">Cari</button>
            <a class="btn btn-outline-secondary" href="index.php">Reset</a>
          </div>
        </form>

        <?php
          if (!$daftar || mysqli_num_rows($daftar) == 0) {
            echo "<p class='text-body-secondary'>Belum ada materi yang sesuai untuk kelas Anda.</p>";
          } else {
        ?>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
          <?php foreach ($daftar as $data) { ?>
            <?php
              $id_materi = (int) $data['id_materi'];
              $tgl_tampil = !empty($data['tanggal_materi']) ? date("d-m-Y", strtotime($data['tanggal_materi'])) : "-";
            ?>
            <div class="col">
              <div class="card h-100">
                <div class="card-body d-flex flex-column">
                  <span class="mapel align-self-start" style="--h:<?php echo h(warna_mapel($data['nama_mapel'])); ?>"><?php echo h($data['nama_mapel']); ?></span>
                  <h3 class="card-title mt-3"><?php echo h($data['judul']); ?></h3>
                  <div class="meta mb-3">
                    <span class="fw-semibold">Kelas <?php echo h($saya['nama_kelas'] ?? ''); ?></span>
                    <span class="text-body-secondary"> &middot; oleh <?php echo h($data['nama_guru']); ?> &middot; <?php echo h($tgl_tampil); ?></span>
                  </div>

                  <?php if (trim($data['rangkuman'] ?? '') != "") { ?>
                    <details class="mb-2">
                      <summary class="text-primary fw-semibold">Baca materi</summary>
                      <p class="mt-2 mb-0"><?php echo nl2br(h($data['rangkuman'])); ?></p>
                    </details>
                  <?php } ?>

                  <?php if (!empty($data['dokumen_path'])) { ?>
                    <a class="fw-semibold d-block mb-1" href="../assets/uploads/<?php echo h($data['dokumen_path']); ?>" target="_blank" rel="noopener">Unduh dokumen (<?php echo h($data['dokumen_nama'] ?? 'File'); ?>)</a>
                  <?php } ?>
                  <?php if (!empty($data['video_url'])) { ?>
                    <a class="fw-semibold d-block mb-1" href="<?php echo h($data['video_url']); ?>" target="_blank" rel="noopener">Tonton video pembelajaran</a>
                  <?php } ?>
                  <?php if (!empty($data['tautan'])) { ?>
                    <a class="fw-semibold d-block mb-1" href="<?php echo h($data['tautan']); ?>" target="_blank" rel="noopener">Buka tautan materi</a>
                  <?php } ?>

                  <div class="mt-auto pt-2">
                    <a class="btn btn-sm btn-soft" href="murid-diskusi.php?id=<?php echo $id_materi; ?>">Tanya guru</a>
                  </div>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 mx-3">
          <span class="text-body-secondary small">
            <?= (int) $jlh_data ?> materi &middot; halaman <?= (int) $hal_materi ?> dari <?= (int) $jlh_halaman ?>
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