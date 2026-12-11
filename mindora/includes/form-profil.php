<?php
// Dua form di halaman profil: ubah nama & ubah kata sandi.
// Butuh variabel $akun (data akun yang sedang login).

// petunjuk kalau lupa kata sandi lama, berbeda tiap role
if ($_SESSION['role'] == 'admin') {
    $petunjuk_lupa = "Lupa kata sandi lama? Minta admin lain mengubahnya lewat menu Pengguna &rarr; Ubah.";
} else {
    $petunjuk_lupa = "Lupa kata sandi lama? Keluar dulu, lalu pakai &ldquo;Lupa kata sandi?&rdquo; di halaman masuk.";
}
?>
<form method="POST" class="card card-body vstack gap-3">
  <h3 class="h5 fw-bold m-0">Ubah nama</h3>
  <div>
    <label class="form-label" for="p-nama">Nama lengkap</label>
    <input class="form-control" id="p-nama" name="nama" required maxlength="100" value="<?php echo h($akun['nama']); ?>">
  </div>
  <div><button class="btn btn-primary" type="submit" name="btnNama">Simpan nama</button></div>
</form>

<form method="POST" class="card card-body vstack gap-3">
  <h3 class="h5 fw-bold m-0">Ubah kata sandi</h3>
  <div>
    <label class="form-label" for="p-lama">Kata sandi lama</label>
    <input class="form-control" id="p-lama" name="password_lama" type="password" required autocomplete="current-password">
    <div class="form-text"><?php echo $petunjuk_lupa; ?></div>
  </div>
  <div>
    <label class="form-label" for="p-baru">Kata sandi baru</label>
    <input class="form-control" id="p-baru" name="password_baru" type="password" required minlength="6" autocomplete="new-password">
  </div>
  <div>
    <label class="form-label" for="p-konf">Ulangi kata sandi baru</label>
    <input class="form-control" id="p-konf" name="konfirmasi" type="password" required minlength="6" autocomplete="new-password">
  </div>
  <div><button class="btn btn-primary" type="submit" name="btnPassword">Simpan kata sandi</button></div>
</form>
