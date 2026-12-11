<?php
// Fungsi-fungsi kecil yang dipakai di banyak halaman

// menghitung jumlah baris dari query "SELECT COUNT(*) AS jumlah ..."
function hitung($koneksi, $sql) {
    $query = mysqli_query($koneksi, $sql);
    $data = mysqli_fetch_array($query);
    return $data['jumlah'];
}

// mengamankan teks sebelum ditampilkan di HTML (cegah script jahat / XSS)
function h($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// warna label mata pelajaran (angka 0-360), selalu sama untuk nama yang sama
function warna_mapel($nama) {
    return crc32($nama) % 360;
}

// tanggal dan jam dalam format 31-12-2026 09:15
function tampil_waktu($waktu) {
    return date("d-m-Y H:i", strtotime($waktu));
}

// hapus file dokumen materi dari folder uploads (dipanggil dari folder admin/guru)
function hapus_dokumen($nama_file) {
    $lokasi = __DIR__ . "../assets/uploads" . basename((string)$nama_file);

    if ($nama_file != "" && file_exists($lokasi)) {
        unlink($lokasi);
    }
}

// ambil data satu akun beserta nama kelasnya
function ambil_akun($koneksi, $id) {
    $query = mysqli_query($koneksi, "SELECT akun.*, kelas.nama_kelas FROM akun
                                     LEFT JOIN kelas ON kelas.id_kelas = akun.id_kelas
                                     WHERE akun.id_akun = " . (int)$id);
    return mysqli_fetch_array($query);
}

// Proses form di halaman profil (ubah nama & ubah kata sandi).
// Dipakai oleh profil admin, guru, dan murid.
// Hasilnya: array(pesan, tipe) -> tipe = success / danger
function proses_profil($koneksi) {
    $id = $_SESSION['id_akun'];
    $pesan = "";
    $tipe = "success";

    // ----- ubah nama -----
    if (isset($_POST['btnNama'])) {
        $nama_baru = trim($_POST['nama']);
        $nama_db = mysqli_real_escape_string($koneksi, $nama_baru);

        if ($nama_baru == "") {
            $pesan = "Nama tidak boleh kosong!";
            $tipe = "danger";
        } else {
            mysqli_query($koneksi, "UPDATE akun SET nama = '$nama_db' WHERE id_akun = $id");
            $_SESSION['nama'] = $nama_baru;
            $pesan = "Nama berhasil diubah.";
        }
    }

    // ----- ubah kata sandi -----
    if (isset($_POST['btnPassword'])) {
        $lama = $_POST['password_lama'];
        $baru = $_POST['password_baru'];
        $konfirmasi = $_POST['konfirmasi'];

        $cek = mysqli_query($koneksi, "SELECT password FROM akun WHERE id_akun = $id");
        $row = mysqli_fetch_array($cek);

        if (!password_verify($lama, $row['password'])) {
            $pesan = "Kata sandi lama salah!";
            $tipe = "danger";
        } elseif (strlen($baru) < 6) {
            $pesan = "Kata sandi baru minimal 6 karakter!";
            $tipe = "danger";
        } elseif ($baru != $konfirmasi) {
            $pesan = "Konfirmasi kata sandi tidak sama!";
            $tipe = "danger";
        } else {
            $hash = password_hash($baru, PASSWORD_DEFAULT);
            mysqli_query($koneksi, "UPDATE akun SET password = '$hash' WHERE id_akun = $id");
            $pesan = "Kata sandi berhasil diubah.";
        }
    }

    return array($pesan, $tipe);
}
?>
