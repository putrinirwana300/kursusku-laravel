# Matriks Pengujian Aplikasi KursusKu

Berdasarkan dokumen UAS, berikut adalah tabel pengujian fitur beserta hasil yang diharapkan dan status implementasinya pada aplikasi.

| No | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :--- | :--- | :--- | :--- |
| 1 | Visitor membuka form pendaftaran | Berhasil tanpa login | ✅ Berhasil |
| 2 | Visitor mendaftar Course open | Berhasil | ✅ Berhasil |
| 3 | Visitor mencoba Course closed | Ditolak | ✅ Ditolak (Validasi server-side mencegah pendaftaran ke kursus closed) |
| 4 | Email baru | Participant baru dibuat | ✅ Berhasil (Menggunakan `firstOrCreate`) |
| 5 | Email lama | Participant lama digunakan | ✅ Berhasil (Menggunakan `firstOrCreate`) |
| 6 | Participant mencoba Course yang sama dua kali | Ditolak | ✅ Ditolak (Pengecekan duplikasi enrollment) |
| 7 | Upload JPG/PNG | Berhasil | ✅ Berhasil (Validasi mimes jpeg, png, jpg, webp) |
| 8 | Upload file bukan gambar | Ditolak | ✅ Ditolak (Validasi rule `image`) |
| 9 | Foto Participant diganti | Foto baru tampil | ✅ Berhasil (Method update menghapus foto lama & simpan baru) |
| 10 | Participant tidak mempunyai foto | Default avatar tampil | ✅ Berhasil (Menampilkan teks "Tidak ada" atau avatar default di tabel) |
| 11 | Admin membuka data Participant | Foto tampil | ✅ Berhasil (Kolom foto ditambahkan di tabel index participants) |

---

### Catatan Tambahan Pengujian RBAC (Role-Based Access Control)

| Skenario | Admin | Operator |
| :--- | :--- | :--- |
| Melihat Dashboard & Data Operasional | ✅ Ya | ✅ Ya |
| Tambah/Edit Course & Participant | ✅ Ya | ✅ Ya |
| Tambah Enrollment | ✅ Ya | ✅ Ya |
| Delete Course & Participant | ✅ Ya | ❌ Tidak (Tombol disembunyikan & diblokir route) |
| Kelola akun Admin/Operator | ✅ Ya | ❌ Tidak (Halaman 403 Forbidden) |
| Edit profil & password sendiri | ✅ Ya | ✅ Ya |
