# Mindora

Platform belajar harian: rangkuman materi + kuis singkat + ruang diskusi (PHP & MySQL).

## Cara memasang (XAMPP)
1. Start **Apache** dan **MySQL** di XAMPP.
2. Buka phpMyAdmin, lalu **Import** file `database/mindora.sql` (otomatis membuat database `mindora`).
3. Taruh folder `mindora` di `C:\xampp\htdocs\`.
4. Buka `http://localhost/mindora/`.
5. Upload dokumen materi (PDF/PPTX, maks. 5 MB): di `php.ini` pastikan
   `upload_max_filesize = 5M` dan `post_max_size = 8M`, lalu restart Apache.

## Akun contoh (password semuanya: `mindora123`)
| Role  | Email               | Catatan                    |
|-------|---------------------|----------------------------|
| Admin | admin@mindora.id    |                            |
| Guru  | rina@mindora.id     | NIP 198001012005           |
| Guru  | dedi@mindora.id     |                            |
| Siswa | budi@mindora.id     | NIS 2024001, kelas 8A      |

## Aturan akun
- **Siswa** mendaftar sendiri lewat halaman Daftar.
- **Guru dan admin** dibuat oleh admin (menu Pengguna > + Tambah).
- Lupa kata sandi (siswa/guru): halaman masuk > "Lupa kata sandi?" (email + NIS/NIP),
  atau admin mengisi kata sandi baru di Pengguna > Ubah.

## Admin lupa kata sandi
- Ada admin lain: minta ia mengubahnya lewat Pengguna > Ubah.
- Hanya satu admin dan tidak bisa masuk: jalankan ini di phpMyAdmin (tab SQL),
  lalu masuk dengan `mindora123` dan segera ganti kata sandi di menu Profil.

```sql
UPDATE akun
SET password = '$2b$10$9wWt8U2oIk03iCy78tddrullb5b3F3Pk0fbHkjSDrixwbNgkOZ6gC'
WHERE email = 'admin@mindora.id';
```

## Struktur folder
```
login.php, register.php, lupa-password.php, logout.php
includes/   koneksi.php, fungsi.php, filter.php (saring kata terlarang), footer.php, form-profil.php
admin/      dashboard, profil, pengguna (CRUD), kelas-mapel, moderasi, kata-terlarang
guru/       beranda (materi), profil, tambah/ubah materi, soal & kuis, buat kuis, hasil, diskusi
murid/      beranda (materi), profil (+riwayat nilai), kuis, kerjakan/pembahasan, diskusi
uploads/    dokumen materi (PDF/PPTX)
database/   mindora.sql
```

## Alur komentar
Komentar siswa yang memuat kata di tabel `kata_terlarang` otomatis berstatus `tersembunyi`
(tidak tampil). Admin mengelola daftar kata, dan bisa menampilkan kembali atau menghapus komentar
lewat Moderasi konten. Guru bisa menyembunyikan komentar secara manual.
