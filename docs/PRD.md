# PRD Portal Institut Teknologi Banjarmasin

## 1. Latar belakang dan tujuan 
Portal resmi sebagai pusat informasi institut sekaligus etalase publikasi dan riset dosen. Konten dikelola admin dan editor.
 
## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, mitra, peneliti
- Editor: mengelola berita, pengumuman, publikasi
- Admin: mengelola seluruh konten dan pengguna 

## 3. Fitur publik
- Beranda: hero slider, sambutan pimpinan, berita, pengumuman, publikasi terbaru, footer tautan sistem informasi 
- Visi-misi, program studi, fasilitas 
- Daftar, detail, dan pencarian berita 
- Modul khusus: daftar publikasi dan riset, pencarian kata kunci (judul, abstrak, nama dosen), filter jenis, tahun, program studi; detail publikasi; daftar dan profil dosen beserta publikasinya 

## 4. Fitur admin 
Login, dashboard, CRUD: hero slider, sambutan, visi-misi, berita, pengumuman, program studi, fasilitas, tautan, pengguna, dosen, publikasi.

## 5. Hak akses 
Admin: semua modul. Editor: hanya berita, pengumuman, publikasi.

## 6. Data 
users, posts (berita dan pengumuman), pages (sambutan, visi-misi), study_programs, facilities, hero_slides, site_links, researchers, publications, publication_researcher 

## 7. Non-fungsional 
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik, batas percobaan login, unggahan maksimal 2 MB. 

## 8. Teknologi 
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL (Supabase), Vercel. Pakai Eloquent, hindari SQL khusus MySQL. 

## 9. Di luar lingkup 
PMB online, SIAKAD, pembayaran, registrasi publik. 

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Mencari sebagian judul atau nama dosen menampilkan publikasi yang sesuai, tanpa membedakan huruf besar kecil 
- Filter jenis, tahun, prodi bisa digabung dan bertahan saat pindah halaman 
- Publikasi berstatus draf tidak terlihat publik 
- Editor ditolak (403) saat membuka manajemen pengguna 
- Tampilan rapi pada lebar 360 px dan 1366 p