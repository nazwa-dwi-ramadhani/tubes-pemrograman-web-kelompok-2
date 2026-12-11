<?php
// Filter komentar: cek apakah teks mengandung kata terlarang.
// Daftar kata ada di tabel kata_terlarang (dikelola admin).
//
// Hasil fungsi: kata terlarang yang ditemukan, atau "" kalau komentar aman.
//
// Contoh pemakaian saat menyimpan komentar (nanti di Ruang Diskusi):
//
//   require_once("../includes/filter.php");
//   $kata = cek_kata_terlarang($koneksi, $isi);
//   if ($kata != "") { $status = 'tersembunyi'; } else { $status = 'tampil'; }
//   INSERT INTO komentar(..., status, kata_terdeteksi) VALUES (..., '$status', '$kata')
//
// Komentar yang tersembunyi tidak ditampilkan di halaman diskusi.

function cek_kata_terlarang($koneksi, $teks) {
    $hasil = mysqli_query($koneksi, "SELECT kata FROM kata_terlarang");

    foreach ($hasil as $data) {
        // \b = batas kata, supaya "bego" tidak mengenai kata "begonia"
        $pola = "/\b" . preg_quote($data['kata'], '/') . "\b/iu";

        if (preg_match($pola, $teks)) {
            return $data['kata'];
        }
    }

    return "";
}
?>
