Tahap 1. Berdasarkan docs/PRD.md, buat migration, model, relasi, factory, dan seeder. publications dan researchers berelasi many-to-many lewat publication_researcher (author_order). Isi 5 program studi, 6 dosen fiktif, dan 12 publikasi fiktif. Akun admin awal dari ADMIN_EMAIL dan ADMIN_PASSWORD. 
Kode harus berjalan di MySQL dan PostgreSQL.

Tahap 2. Buat login, logout, role admin dan editor dengan middleware dan Policy. 
Tanpa registrasi publik. Batasi percobaan login. Editor hanya boleh mengelola berita, pengumuman, dan publikasi.

Tahap 3. Buat CRUD admin semua modul di PRD dengan Form Request, paginasi, 
slug unik, unggah gambar atau PDF maksimal 2 MB lewat Storage dengan disk dari konfigurasi. Buat pencarian publikasi dengan whereLike pada judul, abstrak, dan nama dosen (kelompokkan orWhere dalam satu closure), filter jenis, tahun, prodi, paginate(10)->withQueryString(). Draf tidak tampil di publik. Ganti data contoh dengan data database. 
Buat feature test: 
1. editor mendapat 403 pada manajemen pengguna 
2. tamu diarahkan ke login saat membuka admin 
3. admin dapat menambah publikasi beserta penulisnya 
4. pencarian nama dosen menampilkan publikasinya 
5. publikasi draf tidak terlihat publik 
6. judul sama menghasilkan slug berbeda 
7. form publikasi kosong ditolak validasi