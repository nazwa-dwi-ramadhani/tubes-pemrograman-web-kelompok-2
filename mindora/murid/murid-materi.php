<?php
require_once("../includes/koneksi.php");
require_once("../includes/fungsi.php");
require_once("../includes/filter.php");

// halaman ini hanya untuk siswa yang sudah login
if (empty($_SESSION['role']) || $_SESSION['role'] != 'siswa' || empty($_SESSION['id_akun'])) {
    header("Location:../login.php");
    exit();
}

$id_siswa = (int) $_SESSION['id_akun'];
$saya = ambil_akun($koneksi, $id_siswa);
$id_kelas = (int) ($saya['id_kelas'] ?? 0);

// helper: ekstrak ID video YouTube dari berbagai format URL
function ambil_id_youtube($url) {
    $url = trim((string)$url);
    if ($url === '') {
        return '';
    }
    if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|v\/))([A-Za-z0-9_-]{11})/', $url, $cocok)) {
        return $cocok[1];
    }
    return '';
}

$id_materi_aktif = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$materi_aktif = null;
$daftar_sidebar = null;
$kuis_terkait = null;
$tanya = null;
$pesan_diskusi = "";
$tipe_diskusi = "success";

// ----- MODE DETAIL MATERI (jika parameter ?id= dipilih) -----
if ($id_kelas > 0 && $id_materi_aktif > 0) {
    $ambil = mysqli_query($koneksi, "SELECT materi.*, mapel.nama_mapel, akun.nama AS nama_guru
                                     FROM materi
                                     JOIN mapel ON mapel.id_mapel = materi.id_mapel
                                     JOIN akun ON akun.id_akun = materi.id_guru
                                     WHERE materi.id_materi = $id_materi_aktif AND materi.id_kelas = $id_kelas");
    $materi_aktif = $ambil ? mysqli_fetch_assoc($ambil) : null;

    if (!$materi_aktif) {
        header("Location:murid-materi.php");
        exit();
    }

    // kirim pertanyaan diskusi langsung dari halaman detail materi
    if (isset($_POST['btnKirimDiskusi'])) {
        $isi = trim((string)($_POST['isi'] ?? ''));

        if ($isi === "" || strlen($isi) > 1000) {
            $pesan_diskusi = "Pertanyaan tidak boleh kosong (maksimal 1000 karakter)!";
            $tipe_diskusi = "danger";
        } else {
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
                                    VALUES ($id_materi_aktif, $id_siswa, NULL, '$isi_db', '$status', $kata_sql)");

            header("Location:murid-materi.php?id=$id_materi_aktif&pesan=$status#diskusi");
            exit();
        }
    }

    if (isset($_GET['pesan']) && $_GET['pesan'] == 'tampil') {
        $pesan_diskusi = "Pertanyaan terkirim.";
    }
    if (isset($_GET['pesan']) && $_GET['pesan'] == 'tersembunyi') {
        $pesan_diskusi = "Pertanyaan Anda tidak ditampilkan karena memuat kata yang tidak diperbolehkan. Silakan tulis ulang dengan bahasa yang sopan.";
        $tipe_diskusi = "warning";
    }

    // daftar materi untuk sidebar (satu mapel yang sama)
    $id_mapel_aktif = (int) $materi_aktif['id_mapel'];
    $daftar_sidebar = mysqli_query($koneksi, "SELECT id_materi, judul, tanggal_materi
                                              FROM materi
                                              WHERE id_kelas = $id_kelas AND id_mapel = $id_mapel_aktif
                                              ORDER BY id_materi ASC");

    // kuis terkait materi ini (atau kuis aktif mapel yang sama di kelas ini)
    $kuis_terkait = mysqli_query($koneksi, "SELECT kuis.*,
                                            (SELECT COUNT(*) FROM soal WHERE soal.id_kuis = kuis.id_kuis) AS jlh_soal,
                                            p.nilai, p.id_percobaan
                                            FROM kuis
                                            LEFT JOIN percobaan_kuis p ON p.id_kuis = kuis.id_kuis AND p.id_siswa = $id_siswa
                                            WHERE kuis.id_kelas = $id_kelas
                                              AND (kuis.id_materi = $id_materi_aktif OR (kuis.id_mapel = $id_mapel_aktif AND kuis.status = 'aktif'))
                                              AND (kuis.status = 'aktif' OR p.id_percobaan IS NOT NULL)
                                            ORDER BY (kuis.id_materi = $id_materi_aktif) DESC, kuis.id_kuis DESC
                                            LIMIT 2");

    // komentar diskusi pada materi ini
    $tanya = mysqli_query($koneksi, "SELECT komentar.*, akun.nama, akun.role
                                     FROM komentar
                                     JOIN akun ON akun.id_akun = komentar.id_akun
                                     WHERE komentar.id_materi = $id_materi_aktif
                                       AND komentar.id_induk IS NULL
                                       AND komentar.status = 'tampil'
                                     ORDER BY komentar.id_komentar DESC");
}

// ----- MODE KATALOG MATA PELAJARAN (jika ?id= tidak diisi) -----
$daftar_kartu_mapel = [];
$daftar_mapel = null;
$filter_mapel = 0;
$cari = "";
$jlh_data = 0;
$jlh_halaman = 1;
$hal_materi = 1;

if ($id_kelas > 0 && !$materi_aktif) {
    if (isset($_GET['mapel']) && (int) $_GET['mapel'] > 0) {
        $filter_mapel = (int) $_GET['mapel'];
    }
    if (isset($_GET['cari'])) {
        $cari = trim($_GET['cari']);
    }
    $cari_aman = mysqli_real_escape_string($koneksi, $cari);

    // dropdown mata pelajaran
    $daftar_mapel = mysqli_query($koneksi, "SELECT DISTINCT mapel.*
                                            FROM materi
                                            JOIN mapel ON mapel.id_mapel = materi.id_mapel
                                            WHERE materi.id_kelas = $id_kelas
                                            ORDER BY mapel.nama_mapel ASC");

    // ambil semua materi yang cocok di kelas ini, lalu kelompokkan per Mata Pelajaran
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
                    'id_materi_buka'  => (int) $row['id_materi'], // materi terbaru langsung dibuka saat diklik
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

    // urutkan abjad nama mata pelajaran & pagination per mata pelajaran
    $semua_mapel_arr = array_values($kelompok_mapel);
    usort($semua_mapel_arr, function ($a, $b) {
        return strcasecmp($a['nama_mapel'], $b['nama_mapel']);
    });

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
}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $materi_aktif ? h($materi_aktif['judul']) . ' | ' : 'Materi & Diskusi | ' ?>Mindora</title>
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
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="murid-profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link active" href="murid-materi.php">Materi &amp; Diskusi</a></li>
        <li class="nav-item"><a class="nav-link" href="murid-kuis.php">Kuis</a></li>
      </ul>
    </div>

    <?php if ($id_kelas == 0) { ?>
      <p class="alert alert-warning">Kelas Anda belum diatur, jadi materi belum bisa ditampilkan. Silakan hubungi administrator.</p>
    <?php } elseif ($materi_aktif) { ?>
      <!-- ==============================================================
           TAMPILAN DETAIL MATERI (Sidebar Daftar Materi + Konten + Kuis + Diskusi)
           ============================================================== -->
      <div class="row g-4 align-items-start">
        <!-- Sidebar Kiri: Daftar Materi Mapel -->
        <div class="col-lg-4">
          <div class="card sticky-lg-top" style="top: 86px;">
            <div class="card-body">
              <a class="small fw-semibold text-decoration-none d-inline-flex align-items-center gap-1 mb-2" href="murid-materi.php">
                <i class="fa-solid fa-arrow-left"></i> Semua mata pelajaran
              </a>
              <div class="mb-2">
                <span class="mapel" style="--h:<?= h(warna_mapel($materi_aktif['nama_mapel'])) ?>">
                  <?= h($materi_aktif['nama_mapel']) ?>
                </span>
              </div>
              <div class="small text-body-secondary mb-3">
                Kelas <?= h($saya['nama_kelas'] ?? '') ?>
              </div>

              <div class="text-uppercase small fw-bold text-body-secondary mb-2">Daftar materi</div>
              <div class="list-group list-group-flush">
                <?php
                  $no_urut = 0;
                  if ($daftar_sidebar) {
                    foreach ($daftar_sidebar as $item) {
                      $no_urut++;
                      $sedang_buka = ((int)$item['id_materi'] === (int)$materi_aktif['id_materi']);
                ?>
                  <a href="murid-materi.php?id=<?= (int)$item['id_materi'] ?>"
                     class="list-group-item list-group-item-action rounded-3 mb-1 border-0 <?= $sedang_buka ? 'active' : '' ?>"
                     style="<?= $sedang_buka ? 'background: var(--accent-soft); color: rgb(var(--bs-primary-rgb)); font-weight: 600;' : '' ?>">
                    <span class="me-1"><?= $no_urut ?>.</span> <?= h($item['judul']) ?>
                  </a>
                <?php
                    }
                  }
                ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Konten Utama Kanan -->
        <div class="col-lg-8 vstack gap-4">
          <div class="card">
            <div class="card-body p-4">
              <span class="mapel mb-2" style="--h:<?= h(warna_mapel($materi_aktif['nama_mapel'])) ?>">
                <?= h($materi_aktif['nama_mapel']) ?>
              </span>
              <h2 class="h3 fw-bold mb-1"><?= h($materi_aktif['judul']) ?></h2>
              <div class="meta text-body-secondary mb-4">
                Kelas <?= h($saya['nama_kelas'] ?? '') ?> &middot; oleh <?= h($materi_aktif['nama_guru']) ?> &middot; <?= !empty($materi_aktif['tanggal_materi']) ? date("d-m-Y", strtotime($materi_aktif['tanggal_materi'])) : "-" ?>
              </div>

              <!-- 1. Video Pembelajaran (Embed YouTube jika link valid) -->
              <?php if (!empty($materi_aktif['video_url'])): ?>
                <?php $yt_id = ambil_id_youtube($materi_aktif['video_url']); ?>
                <div class="mb-4">
                  <div class="fw-semibold mb-2">
                    <i class="fa-brands fa-youtube text-danger me-1"></i> Video Pembelajaran
                  </div>
                  <?php if ($yt_id !== ''): ?>
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden border mb-2 bg-dark">
                      <iframe src="https://www.youtube.com/embed/<?= h($yt_id) ?>?rel=0"
                              title="Video Pembelajaran"
                              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                              allowfullscreen></iframe>
                    </div>
                  <?php endif; ?>
                  <a class="small fw-semibold" href="<?= h($materi_aktif['video_url']) ?>" target="_blank" rel="noopener">
                    Buka video di tab baru <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i>
                  </a>
                </div>
              <?php endif; ?>

              <!-- 2. Dokumen & Tautan Materi -->
              <?php if (!empty($materi_aktif['dokumen_path']) || !empty($materi_aktif['tautan'])): ?>
                <div class="p-3 rounded-3 bg-body-tertiary border mb-4 d-flex flex-column gap-2">
                  <?php if (!empty($materi_aktif['dokumen_path'])): ?>
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                      <div>
                        <div class="fw-semibold"><i class="fa-solid fa-file-lines text-primary me-1"></i> Dokumen Materi</div>
                        <div class="small text-body-secondary"><?= h($materi_aktif['dokumen_nama'] ?? 'Lampiran Materi') ?></div>
                      </div>
                      <a class="btn btn-sm btn-primary" href="../assets/uploads/<?= h($materi_aktif['dokumen_path']) ?>" target="_blank" rel="noopener">
                        Unduh dokumen
                      </a>
                    </div>
                  <?php endif; ?>

                  <?php if (!empty($materi_aktif['tautan'])): ?>
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                      <div>
                        <div class="fw-semibold"><i class="fa-solid fa-link text-primary me-1"></i> Tautan Referensi</div>
                      </div>
                      <a class="btn btn-sm btn-soft" href="<?= h($materi_aktif['tautan']) ?>" target="_blank" rel="noopener">
                        Buka tautan materi
                      </a>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endif; ?>

              <!-- 3. Rangkuman Materi -->
              <div>
                <h3 class="h6 fw-bold text-uppercase text-body-secondary mb-2">Rangkuman Materi</h3>
                <?php if (trim((string)($materi_aktif['rangkuman'] ?? '')) !== ''): ?>
                  <div class="materi-isi"><?= h($materi_aktif['rangkuman']) ?></div>
                <?php else: ?>
                  <p class="text-body-secondary mb-0">Tidak ada rangkuman teks pada materi ini. Silakan simak video atau unduh dokumen di atas.</p>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- 4. Kuis Terkait Materi -->
          <div class="card">
            <div class="card-body p-4">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                  <h3 class="h5 fw-bold m-0">Kuis Evaluasi Terkait</h3>
                  <div class="small text-body-secondary">Uji pemahaman Anda setelah mempelajari materi ini</div>
                </div>
                <a class="btn btn-sm btn-soft" href="murid-kuis.php">Semua kuis</a>
              </div>
              <?php if ($kuis_terkait && mysqli_num_rows($kuis_terkait) > 0): ?>
                <div class="vstack gap-2">
                  <?php foreach ($kuis_terkait as $kt): ?>
                    <div class="p-3 rounded-3 bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2">
                      <div>
                        <div class="fw-semibold"><?= h($kt['judul']) ?></div>
                        <div class="small text-body-secondary">
                          <?= (int)$kt['jlh_soal'] ?> soal &middot; <?= $kt['jenis'] == 'harian' ? 'Harian' : 'Evaluasi materi' ?>
                          <?php if ($kt['id_percobaan'] != null): ?>
                            &middot; Nilai Anda: <b class="text-primary"><?= round($kt['nilai']) ?></b>
                          <?php endif; ?>
                        </div>
                      </div>
                      <?php if ($kt['id_percobaan'] != null): ?>
                        <a class="btn btn-sm btn-soft" href="murid-kerjakan.php?id=<?= (int)$kt['id_kuis'] ?>">Lihat pembahasan</a>
                      <?php else: ?>
                        <a class="btn btn-sm btn-primary" href="murid-kerjakan.php?id=<?= (int)$kt['id_kuis'] ?>">Mulai kuis</a>
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <p class="text-body-secondary mb-0">Belum ada kuis untuk materi ini.</p>
              <?php endif; ?>
            </div>
          </div>

          <!-- 5. Ruang Diskusi & Tanya Guru (Inline di Detail Materi) -->
          <div class="card" id="diskusi">
            <div class="card-body p-4">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                  <h3 class="h5 fw-bold m-0">Ruang Diskusi &amp; Tanya Guru</h3>
                  <div class="small text-body-secondary">Tulis pertanyaan jika ada bagian materi yang belum Anda pahami</div>
                </div>
                <a class="btn btn-sm btn-outline-secondary" href="murid-diskusi.php?id=<?= (int)$materi_aktif['id_materi'] ?>">Buka halaman penuh</a>
              </div>

              <?php
                if ($pesan_diskusi != "") {
                  echo "<p class='alert alert-$tipe_diskusi text-center'>" . h($pesan_diskusi) . "</p>";
                }
              ?>

              <form method="post" action="murid-materi.php?id=<?= (int)$materi_aktif['id_materi'] ?>#diskusi" class="vstack gap-2 mb-4">
                <textarea class="form-control" name="isi" rows="3" maxlength="1000" required placeholder="Tulis pertanyaan atau komentar tentang materi ini..."></textarea>
                <div>
                  <button class="btn btn-primary btn-sm px-3" type="submit" name="btnKirimDiskusi">Kirim pertanyaan</button>
                </div>
              </form>

              <div class="vstack gap-3">
                <?php
                  if (!$tanya || mysqli_num_rows($tanya) == 0) {
                    echo "<p class='text-body-secondary mb-0'>Belum ada pertanyaan pada materi ini. Jadilah yang pertama bertanya!</p>";
                  } else {
                    foreach ($tanya as $t) {
                ?>
                  <div class="p-3 rounded-3 bg-body-tertiary">
                    <div>
                      <b><?= h($t['nama']) ?></b>
                      <?php if ((int)$t['id_akun'] === $id_siswa): ?>
                        <span class="text-body-secondary small">(Anda)</span>
                      <?php elseif ($t['role'] === 'guru'): ?>
                        <span class="badge text-bg-primary">Guru</span>
                      <?php endif; ?>
                      <span class="text-body-secondary small"> &middot; <?= tampil_waktu($t['created_at']) ?></span>
                      <div class="mt-1"><?= nl2br(h($t['isi'])) ?></div>
                    </div>

                    <?php
                      $id_kom = (int) $t['id_komentar'];
                      $balasan = mysqli_query($koneksi, "SELECT komentar.*, akun.nama, akun.role FROM komentar
                                                         JOIN akun ON akun.id_akun = komentar.id_akun
                                                         WHERE komentar.id_induk = $id_kom AND komentar.status = 'tampil'
                                                         ORDER BY komentar.id_komentar");
                      if ($balasan) {
                        foreach ($balasan as $b) {
                    ?>
                      <div class="border-start border-3 border-primary ps-3 mt-3">
                        <b><?= h($b['nama']) ?></b>
                        <?php if ($b['role'] === 'guru'): ?>
                          <span class="badge text-bg-primary">Guru</span>
                        <?php elseif ($b['role'] === 'admin'): ?>
                          <span class="badge text-bg-secondary">Admin</span>
                        <?php endif; ?>
                        <span class="text-body-secondary small"> &middot; <?= tampil_waktu($b['created_at']) ?></span>
                        <div class="mt-1"><?= nl2br(h($b['isi'])) ?></div>
                      </div>
                    <?php
                        }
                      }
                    ?>
                  </div>
                <?php
                    }
                  }
                ?>
              </div>
            </div>
          </div>
        </div>
      </div>

    <?php } else { ?>
      <!-- ==============================================================
           TAMPILAN KATALOG MATA PELAJARAN (1 Kartu = 1 Mata Pelajaran)
           ============================================================== -->
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h2 class="h3 fw-bold mb-1">Materi Saya</h2>
          <p class="text-body-secondary small m-0">Pilih mata pelajaran untuk melihat daftar bab, menyimak video, dan berdiskusi dengan guru!</p>
        </div>
      </div>

      <!-- Filter mapel & pencarian -->
      <form method="GET" action="murid-materi.php" class="row g-2 mb-3">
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
          <a class="btn btn-outline-secondary" href="murid-materi.php">Reset</a>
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
                $prev_link = "murid-materi.php?" . http_build_query($param + ['hal_materi' => $hal_materi - 1]);
                echo "<a class='btn btn-sm btn-outline-primary' href='" . h($prev_link) . "'>&laquo;</a>";
              }

              for ($i = 1; $i <= $jlh_halaman; $i++) {
                $link = "murid-materi.php?" . http_build_query($param + ['hal_materi' => $i]);
                $cls = ($i === $hal_materi) ? 'btn-primary' : 'btn-outline-primary';
                echo "<a class='btn btn-sm $cls' href='" . h($link) . "'>$i</a>";
              }

              if ($hal_materi < $jlh_halaman) {
                $next_link = "murid-materi.php?" . http_build_query($param + ['hal_materi' => $hal_materi + 1]);
                echo "<a class='btn btn-sm btn-outline-primary' href='" . h($next_link) . "'>&raquo;</a>";
              }
            ?>
          </div>
        </div>
      <?php }

    } ?>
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