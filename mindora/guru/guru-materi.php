    <?php
        require_once("../includes/koneksi.php");
        require_once("../includes/fungsi.php");

        // halaman ini hanya untuk guru yang sudah login
        if (empty($_SESSION['role']) || $_SESSION['role'] != 'guru' || empty($_SESSION['id_akun'])) {
            header("Location:../login.php");
            exit();
        }

        $id_guru = (int) $_SESSION['id_akun'];
        $pesan = "";
        $tipe = "success";

        if (isset($_GET['pesan']) && $_GET['pesan'] == 'tambah') {
            $pesan = "Materi baru berhasil ditambahkan.";
        }
        if (isset($_GET['pesan']) && $_GET['pesan'] == 'ubah') {
            $pesan = "Data materi berhasil diubah.";
        }

        // ----- hapus materi (hanya milik guru yang login) -----
        if (isset($_POST['btnHapus'])) {
            $id = (int) $_POST['id'];

            try {
                $cek = mysqli_query($koneksi, "SELECT dokumen_path FROM materi WHERE id_materi = $id AND id_guru = $id_guru");
                $row = $cek ? mysqli_fetch_assoc($cek) : null;

                if ($row) {
                    if (!empty($row['dokumen_path']) && function_exists('hapus_dokumen')) {
                        hapus_dokumen($row['dokumen_path']);
                    }
                    $hapus = mysqli_query($koneksi, "DELETE FROM materi WHERE id_materi = $id AND id_guru = $id_guru");
                } else {
                    $hapus = false;
                }
            } catch (mysqli_sql_exception $e) {
                $hapus = false;
            }

            if ($hapus) {
                $pesan = "Materi berhasil dihapus.";
            } else {
                $pesan = "Materi tidak bisa dihapus atau bukan milik Anda.";
                $tipe = "danger";
            }
        }

        // ----- data dropdown filter mapel & kelas -----
        $daftar_mapel = mysqli_query($koneksi, "SELECT id_mapel, nama_mapel FROM mapel ORDER BY nama_mapel ASC");
        $daftar_kelas = mysqli_query($koneksi, "SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC");

        // ----- filter & pencarian -----
        $filter_mapel = 0;
        if (isset($_GET['mapel']) && (int) $_GET['mapel'] > 0) {
            $filter_mapel = (int) $_GET['mapel'];
        }

        $filter_kelas = 0;
        if (isset($_GET['kelas']) && (int) $_GET['kelas'] > 0) {
            $filter_kelas = (int) $_GET['kelas'];
        }

        $cari = "";
        if (isset($_GET['cari'])) {
            $cari = trim($_GET['cari']);
        }
        $cari_aman = mysqli_real_escape_string($koneksi, $cari);

        // selalu batasi ke materi milik guru yang login
        $where = "WHERE materi.id_guru = $id_guru";
        if ($filter_mapel > 0) {
            $where .= " AND materi.id_mapel = $filter_mapel";
        }
        if ($filter_kelas > 0) {
            $where .= " AND materi.id_kelas = $filter_kelas";
        }
        if ($cari != "") {
            $where .= " AND (materi.judul LIKE '%$cari_aman%' OR materi.rangkuman LIKE '%$cari_aman%')";
        }

        // ----- halaman (pagination) -----
        $limit = 5;
        $halaman = 1;
        if (isset($_GET['halaman']) && (int) $_GET['halaman'] > 1) {
            $halaman = (int) $_GET['halaman'];
        }

        $jlh_data = (int) hitung($koneksi, "SELECT COUNT(*) AS jumlah FROM materi $where");
        $jlh_halaman = max(1, (int) ceil($jlh_data / $limit));
        if ($halaman > $jlh_halaman) {
            $halaman = $jlh_halaman;
        }
        $offset = ($halaman - 1) * $limit;

        $hasil = mysqli_query($koneksi, "SELECT materi.*, mapel.nama_mapel, kelas.nama_kelas
                                        FROM materi
                                        JOIN mapel ON mapel.id_mapel = materi.id_mapel
                                        JOIN kelas ON kelas.id_kelas = materi.id_kelas
                                        $where
                                        ORDER BY materi.id_materi DESC
                                        LIMIT $offset, $limit");
    ?>
    <!doctype html>
    <html lang="id">

    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Materi Guru | Mindora</title>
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
                <li class="nav-item"><a class="nav-link" href="guru-profil.php">Profil</a></li>
                <li class="nav-item"><a class="nav-link active" href="guru-materi.php">Materi</a></li>
                <li class="nav-item"><a class="nav-link" href="guru-kuis.php">Soal &amp; kuis</a></li>
            </ul>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h3 fw-bold m-0">Materi Saya</h2>
            <a class="btn btn-primary" href="guru-tambah.php">+ Tambah</a>
        </div>

        <?php
        if ($pesan != "") {
            $tipe_aman = in_array($tipe, ['success', 'danger', 'warning', 'info'], true) ? $tipe : 'success';
            echo "<p class='alert alert-" . h($tipe_aman) . " text-center'>" . h($pesan) . "</p>";
        }
        ?>

        <form method="GET" action="guru-materi.php" class="row g-2 mb-3">
            <div class="col-sm-6 col-md-3">
                <select class="form-select" name="mapel" aria-label="Filter mapel">
                <option value="">Semua mata pelajaran</option>
                <?php if ($daftar_mapel): ?>
                    <?php foreach ($daftar_mapel as $m): ?>
                    <option value="<?= (int) $m['id_mapel'] ?>" <?= $filter_mapel === (int) $m['id_mapel'] ? 'selected' : '' ?>>
                        <?= h($m['nama_mapel']) ?>
                    </option>
                    <?php endforeach; ?>
                <?php endif; ?>
                </select>
            </div>
            <div class="col-sm-4 col-md-2">
                <select class="form-select" name="kelas" aria-label="Filter kelas">
                <option value="">Semua kelas</option>
                <?php if ($daftar_kelas): ?>
                    <?php foreach ($daftar_kelas as $k): ?>
                    <option value="<?= (int) $k['id_kelas'] ?>" <?= $filter_kelas === (int) $k['id_kelas'] ? 'selected' : '' ?>>
                        <?= h($k['nama_kelas']) ?>
                    </option>
                    <?php endforeach; ?>
                <?php endif; ?>
                </select>
            </div>
            <div class="col-sm-8 col-md-4">
                <input class="form-control" name="cari" placeholder="Cari judul atau rangkuman" value="<?= h($cari) ?>">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary" type="submit">Cari</button>
                <a class="btn btn-outline-secondary" href="guru-materi.php">Reset</a>
            </div>
        </form>

        <div class="card">
        <div class="card-body">
            <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                <tr>
                    <th style="width: 40%;">Judul</th>
                    <th>Mapel</th>
                    <th>Kelas</th>
                    <th>Lampiran</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php
                    if ($jlh_data == 0 || !$hasil) {
                    echo "<tr><td colspan='5' class='text-center text-body-secondary py-4'>Belum ada materi yang sesuai.</td></tr>";
                    } else {
                    foreach ($hasil as $data) {
                        $id_materi = (int) $data['id_materi'];
                        $rangkuman_singkat = !empty($data['rangkuman'])
                        ? (mb_strlen($data['rangkuman']) > 50 ? mb_substr($data['rangkuman'], 0, 50) . '...' : $data['rangkuman'])
                        : '';

                        echo "<tr>";
                        echo "<td><div class='fw-semibold'>" . h($data['judul']) . "</div>
                                " . ($rangkuman_singkat !== '' ? "<div class='small text-body-secondary'>" . h($rangkuman_singkat) . "</div>" : "") . "</td>";
                        echo "<td><span class='mapel align-self-start' style='--h:" . h(warna_mapel($data['nama_mapel'])) . "'>" . h($data['nama_mapel']) . "</span></td>";
                        echo "<td>" . h($data['nama_kelas']) . "</td>";

                        $lampiran = [];
                        if (!empty($data['dokumen_nama']) || !empty($data['dokumen_path'])) {
                        $lampiran[] = "Dokumen";
                        }
                        if (!empty($data['tautan'])) {
                        $lampiran[] = "Tautan";
                        }
                        if (!empty($data['video_url'])) {
                        $lampiran[] = "Video";
                        }
                        echo "<td>" . (!empty($lampiran) ? h(implode(", ", $lampiran)) : "<span class='text-body-secondary small'>-</span>") . "</td>";

                        echo "<td class='text-end'>
                                <div class='d-inline-flex flex-wrap justify-content-end gap-2'>
                                <a class='btn btn-sm btn-soft' href='guru-tambah.php?id=$id_materi'>Ubah</a>
                                <a class='btn btn-sm btn-soft' href='guru-diskusi.php?id=$id_materi'>Lihat Diskusi</a>
                                <form class='m-0' onsubmit=\"return confirm('Anda yakin mau menghapus materi ini?')\" method='POST'>
                                    <input type='hidden' name='id' value='$id_materi'>
                                    <button class='btn btn-sm btn-soft-danger' type='submit' name='btnHapus'>Hapus</button>
                                </form>
                                </div>
                            </td>";
                        echo "</tr>";
                    }
                    }
                ?>
                </tbody>
            </table>
            </div>
        </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 mx-3">
        <span class="text-body-secondary small">
            <?= (int) $jlh_data ?> materi &middot; halaman <?= (int) $halaman ?> dari <?= (int) $jlh_halaman ?>
        </span>
        <div class="d-flex flex-wrap gap-1">
            <?php
            $param = [];
            if ($filter_mapel > 0) { $param['mapel'] = $filter_mapel; }
            if ($filter_kelas > 0) { $param['kelas'] = $filter_kelas; }
            if ($cari != "") { $param['cari'] = $cari; }

            if ($halaman > 1) {
                $prev_link = "guru-materi.php?" . http_build_query($param + ['halaman' => $halaman - 1]);
                echo "<a class='btn btn-sm btn-outline-primary' href='" . h($prev_link) . "'>&laquo;</a>";
            }

            for ($i = 1; $i <= $jlh_halaman; $i++) {
                $link = "guru-materi.php?" . http_build_query($param + ['halaman' => $i]);

                if ($i == $halaman) {
                echo "<a class='btn btn-sm btn-primary' href='" . h($link) . "'>$i</a>";
                } else {
                echo "<a class='btn btn-sm btn-outline-primary' href='" . h($link) . "'>$i</a>";
                }
            }

            if ($halaman < $jlh_halaman) {
                $next_link = "guru-materi.php?" . http_build_query($param + ['halaman' => $halaman + 1]);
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