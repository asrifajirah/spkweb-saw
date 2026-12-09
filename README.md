# FULL PROJECT PROMPT
# SISTEM PENDUKUNG KEPUTUSAN (SPK) METODE SIMPLE ADDITIVE WEIGHTING (SAW)

## 1. PERAN DAN TUJUAN

Bertindaklah sebagai Senior Full Stack Developer, Laravel Engineer, Vue.js Developer, Database Architect, Algorithm Specialist, dan Professional UI/UX Designer.

Bangun aplikasi web Sistem Pendukung Keputusan (SPK) menggunakan metode Simple Additive Weighting (SAW).

Aplikasi harus memungkinkan siapa saja untuk melakukan registrasi, login, dan menggunakan sistem secara mandiri. Setiap pengguna mempunyai akun, dashboard, dan data pribadi yang terpisah.

Aplikasi harus benar-benar berfungsi, terhubung dengan database MySQL, mempunyai sistem autentikasi yang aman, serta mampu melakukan perhitungan SAW secara otomatis dan akurat.

Jangan hanya membuat tampilan frontend atau data dummy. Implementasikan seluruh fungsi frontend, backend, database, algoritma, dan pengujian.

## 2. TECH STACK

Gunakan teknologi berikut:

**Backend:**
- Laravel 13.
- PHP sesuai persyaratan Laravel 13.
- Laravel Eloquent ORM.
- Laravel Middleware.
- Laravel Form Request Validation.

**Frontend:**
- Vue.js 3.
- Composition API.
- Single File Components (SFC).
- Inertia.js.
- JavaScript atau TypeScript sesuai struktur proyek yang tersedia.
- Tailwind CSS.
- Lucide Icons.

**Database:**
- MySQL.
- Laravel Migrations.
- Eloquent Relationships.

**Library tambahan:**
- Chart.js untuk grafik.
- SweetAlert2 atau dialog konfirmasi yang konsisten.
- Laravel DomPDF untuk export PDF.
- Maatwebsite Laravel Excel untuk export Excel.

Gunakan arsitektur Laravel 13 + Vue 3 + Inertia.js.

Jangan menggunakan Blade sebagai frontend utama. Blade hanya boleh digunakan untuk root template Inertia jika diperlukan oleh konfigurasi Laravel.

Jangan mengganti stack teknologi yang sudah digunakan proyek.

## 3. KONSEP MULTI-USER

Aplikasi bersifat publik.

Semua orang dapat:
- Mengunjungi landing page.
- Membuat akun sendiri.
- Login menggunakan akun terdaftar.
- Menggunakan fitur SPK setelah login.

Terapkan sistem multi-user dengan data privat.

Ketentuan:
- Setiap pengguna memiliki dashboard sendiri.
- Setiap pengguna memiliki data alternatif sendiri.
- Setiap pengguna memiliki kriteria dan bobot sendiri.
- Setiap pengguna memiliki data penilaian sendiri.
- Setiap pengguna memiliki hasil perhitungan sendiri.
- Data pengguna tidak boleh tercampur.
- Pengguna tidak boleh mengakses data milik pengguna lain.
- Registrasi tidak membutuhkan persetujuan administrator.

Semua data utama harus memiliki user_id dan pembatasan akses wajib dilakukan di backend.

## 4. LANDING PAGE

Buat halaman landing page yang dapat diakses tanpa login.

Komponen:
- Navbar.
- Logo dan nama aplikasi.
- Menu Beranda.
- Menu Tentang SAW.
- Menu Fitur.
- Tombol Login.
- Tombol Register.

Hero section:
- Judul: Sistem Pendukung Keputusan Metode SAW.
- Deskripsi aplikasi.
- Tombol Mulai Sekarang.
- Ilustrasi dashboard atau proses perhitungan.

Bagian fitur:
- Manajemen alternatif.
- Manajemen kriteria.
- Manajemen penilaian.
- Perhitungan otomatis.
- Hasil perangkingan.
- Laporan hasil.

Tambahkan bagian penjelasan metode SAW dan tahapan perhitungannya.

## 5. AUTENTIKASI LOGIN DAN REGISTER

Gunakan Laravel Authentication dengan integrasi Inertia.js dan Vue 3.

### A. Register

Buat halaman registrasi dengan:
- Nama lengkap.
- Username.
- Email.
- Password.
- Konfirmasi password.

Ketentuan:
- Semua orang dapat mendaftar.
- Email harus unik.
- Username harus unik.
- Password harus di-hash menggunakan mekanisme Laravel.
- Validasi dilakukan di frontend dan backend.
- Berikan notifikasi ketika registrasi berhasil atau gagal.
- Setelah berhasil, arahkan pengguna ke dashboard atau halaman login sesuai konfigurasi autentikasi.

### B. Login

Buat halaman login dengan:
- Email atau username.
- Password.
- Tombol tampil/sembunyikan password.
- Tombol Login.
- Link menuju Register.

Ketentuan:
- Pengguna dapat login menggunakan email atau username.
- Validasi kredensial dilakukan di backend.
- Terapkan session authentication Laravel.
- Terapkan rate limiting untuk mencegah percobaan login berlebihan.
- Regenerate session setelah login.
- Sediakan fitur logout.

### C. Profil Pengguna

Buat halaman profil:
- Nama lengkap.
- Username.
- Email.
- Ubah profil.
- Ubah password.
- Logout.

## 6. DASHBOARD

Buat dashboard pribadi setelah pengguna berhasil login.

Tampilkan informasi:
- Total alternatif.
- Total kriteria.
- Total penilaian.
- Jumlah proses perhitungan.
- Hasil perhitungan terakhir.
- Grafik perangkingan.
- Aktivitas terbaru.

Semua informasi harus berasal dari database pengguna yang sedang login.

Jangan gunakan angka statistik hardcode.

## 7. MANAJEMEN DATA ALTERNATIF

Buat halaman Data Alternatif.

Fitur:
- Tambah alternatif.
- Edit alternatif.
- Hapus alternatif.
- Pencarian alternatif.
- Pagination.
- Detail alternatif.

Kolom tabel:
- Nomor.
- Kode alternatif.
- Nama alternatif.
- Keterangan.
- Aksi.

Validasi:
- Kode alternatif wajib diisi.
- Nama alternatif wajib diisi.
- Kode alternatif tidak boleh duplikat dalam ruang lingkup pengguna yang sama.

## 8. MANAJEMEN DATA KRITERIA

Buat halaman Data Kriteria.

Fitur:
- Tambah kriteria.
- Edit kriteria.
- Hapus kriteria.
- Mengatur bobot.
- Menentukan jenis kriteria.

Kolom:
- Kode kriteria.
- Nama kriteria.
- Bobot awal.
- Bobot normalisasi.
- Jenis kriteria.
- Aksi.

Jenis kriteria:
- Benefit: semakin besar nilai semakin baik.
- Cost: semakin kecil nilai semakin baik.

Bobot awal dapat ditentukan pengguna.

Normalisasi bobot menggunakan rumus:

wj = Wj / ΣWj

Keterangan:
- wj = bobot normalisasi.
- Wj = bobot awal.
- ΣWj = total seluruh bobot awal.

Tampilkan total bobot awal dan bobot normalisasi.

Pastikan jumlah bobot normalisasi sama dengan 1, dengan toleransi pembulatan yang sesuai.

Jika total bobot nol, sistem tidak boleh melakukan perhitungan.

## 9. MANAJEMEN PENILAIAN

Buat halaman Penilaian Alternatif.

Fitur:
- Pilih alternatif.
- Input nilai berdasarkan setiap kriteria.
- Edit nilai.
- Hapus nilai.
- Simpan penilaian.
- Validasi kelengkapan nilai.

Buat tampilan matriks keputusan yang memperlihatkan seluruh alternatif dan kriteria.

Contoh:

| Alternatif | C1 | C2 | C3 | C4 |
| A1 | 80 | 90 | 75 | 85 |
| A2 | 70 | 85 | 90 | 80 |
| A3 | 90 | 75 | 80 | 95 |

Angka di atas hanya contoh data pengujian.

Pastikan setiap alternatif memiliki nilai pada seluruh kriteria sebelum diproses.

## 10. IMPLEMENTASI METODE SAW

Implementasikan metode Simple Additive Weighting dengan benar.

Tahapan perhitungan:

### A. Matriks Keputusan

Bentuk matriks keputusan berdasarkan nilai setiap alternatif terhadap seluruh kriteria.

X = [xij]

### B. Normalisasi Matriks

Untuk kriteria Benefit:

rij = xij / max(xij)

Untuk kriteria Cost:

rij = min(xij) / xij

Keterangan:
- rij = nilai normalisasi.
- xij = nilai alternatif.
- max(xij) = nilai maksimum pada kriteria.
- min(xij) = nilai minimum pada kriteria.

### C. Normalisasi Bobot

Gunakan rumus:

wj = Wj / ΣWj

Pastikan bobot yang digunakan dalam perhitungan sudah dinormalisasi.

### D. Perhitungan Nilai Preferensi

Gunakan rumus:

Vi = Σ(wj × rij)

Keterangan:
- Vi = nilai akhir alternatif.
- wj = bobot normalisasi.
- rij = nilai hasil normalisasi.

### E. Perangkingan

Urutkan nilai preferensi dari terbesar ke terkecil.

Alternatif dengan nilai tertinggi menempati peringkat pertama.

### F. Ketentuan Algoritma

- Seluruh perhitungan harus dilakukan di backend Laravel.
- Jangan menghitung hasil akhir hanya di frontend Vue.
- Pisahkan algoritma SAW ke dalam Service Class.
- Jangan hardcode nilai atau hasil perhitungan.
- Tangani pembagian dengan nol.
- Tangani nilai kosong.
- Tangani data penilaian tidak lengkap.
- Tangani kriteria dengan nilai maksimum atau minimum nol.
- Validasi bobot dan jenis kriteria.
- Jika seluruh alternatif memiliki nilai nol pada suatu kriteria, tangani sesuai aturan matematis yang aman dan jelaskan penanganannya.
- Simpan hasil perhitungan beserta rincian perhitungannya agar dapat ditinjau kembali.

## 11. HALAMAN PROSES PERHITUNGAN

Buat halaman khusus untuk proses perhitungan SAW.

Tampilkan tahapan secara berurutan:

1. Data bobot kriteria.
2. Hasil normalisasi bobot.
3. Matriks keputusan.
4. Nilai maksimum dan minimum.
5. Matriks normalisasi.
6. Perhitungan nilai preferensi.
7. Hasil akhir.

Berikan penjelasan rumus dan nilai yang digunakan.

Pastikan hasil dapat diperiksa dan dihitung ulang secara manual.

## 12. HALAMAN HASIL PERANGKINGAN

Tampilkan tabel hasil:

- Peringkat.
- Kode alternatif.
- Nama alternatif.
- Nilai preferensi.
- Keterangan.

Urutkan dari nilai tertinggi ke terendah.

Berikan penanda visual untuk:
- Peringkat pertama.
- Peringkat kedua.
- Peringkat ketiga.

Sediakan fitur:
- Pencarian.
- Filter.
- Detail hasil.
- Cetak.
- Export PDF.
- Export Excel.

Jika terdapat nilai akhir sama, gunakan aturan tie yang konsisten. Jangan mengklaim terdapat perbedaan peringkat jika nilainya sama.

## 13. DETAIL PERHITUNGAN

Buat halaman rincian yang memperlihatkan:

- Bobot awal.
- Bobot normalisasi.
- Matriks keputusan.
- Nilai maksimum.
- Nilai minimum.
- Matriks normalisasi.
- Perkalian bobot dengan nilai normalisasi.
- Total nilai preferensi.
- Hasil perangkingan.

Pengguna harus bisa memahami proses mendapatkan nilai akhir setiap alternatif.

## 14. LAPORAN

Buat fitur laporan yang dapat:
- Mencetak hasil perhitungan.
- Export PDF.
- Export Excel.

Isi laporan:
- Nama aplikasi.
- Tanggal perhitungan.
- Daftar alternatif.
- Daftar kriteria.
- Bobot kriteria.
- Matriks keputusan.
- Matriks normalisasi.
- Nilai preferensi.
- Hasil perangkingan.

Laporan harus rapi dan siap dicetak.

## 15. DATABASE MYSQL

Buat migration dan relasi tabel berikut:

### users
- id
- name
- username
- email
- password
- created_at
- updated_at

### alternatif
- id
- user_id
- kode_alternatif
- nama_alternatif
- keterangan
- created_at
- updated_at

### kriteria
- id
- user_id
- kode_kriteria
- nama_kriteria
- bobot
- atribut (benefit/cost)
- created_at
- updated_at

### penilaian
- id
- user_id
- alternatif_id
- kriteria_id
- nilai
- created_at
- updated_at

### hasil_perhitungan
- id
- user_id
- tanggal_perhitungan
- total_alternatif
- total_kriteria
- created_at
- updated_at

Buat tabel tambahan jika dibutuhkan untuk menyimpan detail hasil perhitungan dan riwayat secara konsisten.

Gunakan:
- Primary key.
- Foreign key.
- Unique constraint yang sesuai.
- Index untuk kolom pencarian.
- Cascade atau mekanisme penghapusan relasi yang aman.

Pastikan seluruh query data dibatasi berdasarkan user_id.

## 16. UI/UX DAN DESAIN ANTI-AI SLOP

Buat desain dengan kualitas seperti aplikasi SaaS profesional.

Gunakan prinsip:
- Clean interface.
- Modern dashboard.
- Professional typography.
- Strong visual hierarchy.
- Consistent spacing.
- Thoughtful color system.
- Responsive layout.
- Clear navigation.
- Accessible components.

Hindari:
- Desain generik khas AI.
- Gradient ungu atau biru berlebihan.
- Terlalu banyak card.
- Shadow yang berlebihan.
- Border radius yang sama pada seluruh elemen tanpa pertimbangan.
- Emoji sebagai ikon utama.
- Font yang terlalu dekoratif.
- Animasi berlebihan.
- Komponen dekoratif yang tidak memiliki fungsi.

Gunakan Lucide Icons untuk ikon.

Gunakan warna netral dan satu warna aksen yang konsisten.

Buat sidebar yang elegan dengan navigasi:
- Dashboard.
- Data Alternatif.
- Data Kriteria.
- Penilaian.
- Perhitungan SAW.
- Hasil Perangkingan.
- Laporan.
- Profil.
- Logout.

Gunakan Vue Components yang reusable.

Pastikan desain konsisten pada halaman login, register, dashboard, tabel, formulir, dan laporan.

## 17. KEAMANAN APLIKASI

Implementasikan:
- Laravel Authentication.
- Password hashing.
- CSRF protection.
- Session security.
- Login rate limiting.
- Backend validation.
- Authorization.
- Policy atau middleware.
- Proteksi SQL Injection melalui Eloquent atau parameter binding.
- Proteksi mass assignment.
- Pembatasan data berdasarkan user_id.
- Validasi kepemilikan resource sebelum update atau delete.

Jangan pernah mempercayai user_id yang dikirim langsung dari frontend. Ambil identitas pengguna dari session autentikasi Laravel.

## 18. STRUKTUR KODE

Gunakan struktur Laravel yang terorganisasi.

Backend:
- Controllers.
- Models.
- Services.
- Requests.
- Policies.
- Middleware.
- Migrations.

Frontend:
- resources/js/Pages.
- resources/js/Components.
- resources/js/Layouts.
- resources/js/Composables.

Buat SAWService khusus untuk menangani:
- Normalisasi bobot.
- Pembentukan matriks keputusan.
- Normalisasi matriks.
- Perhitungan preferensi.
- Perangkingan.
- Penyimpanan hasil perhitungan.

Jangan menumpuk seluruh logika dalam Controller.

## 19. PENGUJIAN SISTEM

Lakukan pengujian menggunakan Laravel PHPUnit atau Pest.

Uji:
- Registrasi.
- Login.
- Logout.
- Validasi form.
- CRUD alternatif.
- CRUD kriteria.
- Input penilaian.
- Perhitungan bobot.
- Normalisasi benefit.
- Normalisasi cost.
- Nilai preferensi.
- Perangkingan.
- Export laporan.
- Pembatasan akses antar pengguna.

Buat unit test untuk algoritma SAW dan feature test untuk autentikasi serta pembatasan data.

Gunakan contoh data yang sama untuk perhitungan manual dan perhitungan sistem.

Pastikan hasilnya sesuai.

## 20. TAHAPAN PENGERJAAN

Kerjakan secara sistematis:

1. Periksa struktur proyek Laravel 13 yang sudah tersedia.
2. Periksa versi PHP dan dependency.
3. Periksa konfigurasi Vue 3 dan Inertia.js.
4. Periksa konfigurasi database.
5. Rancang database dan relasi.
6. Buat migration dan model.
7. Implementasikan autentikasi publik.
8. Implementasikan sistem multi-user.
9. Buat landing page.
10. Buat dashboard.
11. Buat CRUD alternatif.
12. Buat CRUD kriteria.
13. Buat modul penilaian.
14. Buat SAWService.
15. Implementasikan perhitungan SAW.
16. Buat halaman detail perhitungan.
17. Buat halaman perangkingan.
18. Buat fitur laporan.
19. Implementasikan pengujian.
20. Perbaiki bug dan evaluasi UI/UX.

Jangan mengerjakan semuanya secara terburu-buru.

Selesaikan setiap modul secara fungsional sebelum melanjutkan ke modul berikutnya.

## 21. ATURAN PENTING

- Jangan membuat data dummy sebagai pengganti fungsi backend.
- Jangan menggunakan hasil perhitungan hardcode.
- Jangan mengubah stack Laravel 13 dan Vue.js.
- Jangan mengganti database tanpa persetujuan.
- Jangan menghapus file proyek yang sudah ada secara sembarangan.
- Jangan membuat tombol yang tidak memiliki fungsi.
- Jangan hanya membuat UI tanpa backend.
- Pastikan seluruh halaman terhubung dengan routing Laravel dan Inertia.
- Pastikan seluruh data tersimpan di MySQL.
- Pastikan data setiap pengguna terisolasi.
- Pastikan hasil perhitungan SAW benar secara matematis.
- Pastikan aplikasi dapat dijalankan secara lokal.

Mulai dengan menganalisis proyek yang sudah ada. Setelah itu, jelaskan rencana implementasi singkat dan kerjakan aplikasi secara bertahap.

Prioritas utama adalah fungsionalitas, keamanan multi-user, akurasi algoritma SAW, dan kualitas desain UI/UX profesional.