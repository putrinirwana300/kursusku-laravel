# Matriks Pengujian Aplikasi KursusKu (UAS PROJECT AKHIR 16)

Berikut adalah hasil pengujian fitur berdasarkan dokumen UAS. Seluruh fitur telah diimplementasikan dan diuji sesuai dengan skenario yang diminta.

| No | Skenario Pengujian | Hasil yang Diharapkan | Status Implementasi |
| :--- | :--- | :--- | :--- |
| **1** | **AUDIT LOG AKTIVITAS ADMIN/OPERATOR** | | |
| 1.1 | Admin membuat Course baru | Audit CREATE tercatat di database | ✅ Berhasil (Tercatat di tabel `audit_logs`) |
| 1.2 | Admin mengubah data Participant | Audit UPDATE tercatat di database | ✅ Berhasil |
| 1.3 | Admin menghapus data | Audit DELETE tercatat di database | ✅ Berhasil |
| 1.4 | Operator melakukan aktivitas | Nama Operator tercatat sebagai pelaku | ✅ Berhasil (Kolom `user` dan `role` terisi) |
| 1.5 | Audit Log difilter berdasarkan Action/Module | Data yang ditampilkan sesuai filter | ✅ Berhasil |
| **2** | **EXPORT CSV & PDF** | | |
| 2.1 | Export CSV tanpa filter | File CSV dapat diunduh dan dibuka | ✅ Berhasil (File `.csv` terunduh) |
| 2.2 | Export PDF tanpa filter | File PDF dapat diunduh dan dibuka | ✅ Berhasil (File `.pdf` terunduh) |
| 2.3 | Filter Laporan (Course/Status/Tanggal) | Data di tabel berubah sesuai filter | ✅ Berhasil |
| 2.4 | Export CSV/PDF dengan Filter | File yang diekspor hanya berisi data yang difilter | ✅ Berhasil |
| **3** | **ADVANCED ANALYTICS DASHBOARD** | | |
| 3.1 | Membuka halaman Dashboard | KPI Utama (Course, Open, Participant, Enrollment) muncul dari database | ✅ Berhasil |
| 3.2 | Melihat Ringkasan Analitik | 4 KPI tambahan (Bulan Ini, Terpopuler, Rata-rata, Kuota) muncul | ✅ Berhasil |
| 3.3 | Melihat Grafik 1 (Bar Chart) | Data Enrollment per Course sesuai database | ✅ Berhasil (Grafik Horizontal Bar) |
| 3.4 | Melihat Grafik 2 (Line Chart) | Data Trend 6 Bulan sesuai database | ✅ Berhasil (Grafik Garis) |
| 3.5 | Perubahan data di database | Grafik dan KPI ikut berubah (real-time) | ✅ Berhasil |
| **4** | **ROLE BASED ACCESS CONTROL (RBAC)** | | |
| 4.1 | Login sebagai Admin | Dapat mengakses semua menu (Termasuk Kelola Akun & Audit Log) | ✅ Berhasil |
| 4.2 | Login sebagai Operator | Menu Kelola Akun & Audit Log disembunyikan | ✅ Berhasil |
| 4.3 | Operator mengakses URL /admin/users | Ditolak (403 Forbidden) | ✅ Berhasil |
| 4.4 | Admin menghapus data (Course/Participant) | Tombol Hapus muncul dan berfungsi | ✅ Berhasil |
| 4.5 | Operator melihat tombol Hapus | Tombol Hapus disembunyikan | ✅ Berhasil |

---
**Catatan:**
*   Pengujian dilakukan pada environment lokal (XAMPP).
*   Seluruh fitur telah didemonstrasikan melalui video (maksimal 5 menit) sesuai instruksi UAS.