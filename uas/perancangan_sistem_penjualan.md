NURAYUNI : 24010220014 ARYA MAULANA MUHAMMAD :24010220011 FARID MAULANA
:24010220003

PERANCANGAN SISTEM PENJUALAN DI RUMAH MAKAN

Perancangan sistem toko makanan dapat dibagi menjadi analisis kebutuhan,
perancangan konseptual, dan perancangan detail.
Pertama, analisis mendata kebutuhan informasi (seperti penjualan, stok,
dan omset) serta mengidentifikasi alur kerja yang ada.
Kedua, perancangan konseptual melibatkan pembuatan diagram alur proses
(seperti Use Case Diagram) dan rancangan database logis untuk
menggambarkan struktur data. Ketiga, perancangan detail mengubah
rancangan konseptual menjadi rancangan fisik, termasuk desain antarmuka
pengguna (tampilan layar) dan spesifikasi teknis sistem yang akan
dibangun.  1. Analisis Sistem yang Ada Identifikasi masalah: Analisis
alur kerja saat ini, seperti alur pemesanan, pembayaran, dan pencatatan
yang masih manual dan rawan kesalahan. Kebutuhan informasi: Tentukan
data apa yang perlu dihasilkan sistem, seperti laporan penjualan per
periode, stok minimum, laporan omset, dan kartu stok.  2. Perancangan
Konseptual (Logis) Diagram Alur Proses (Use Case Diagram): Gambarkan
interaksi antara pengguna (kasir, pelayan, pelanggan) dengan sistem
untuk berbagai fungsi, seperti "memesan makanan", "membayar pesanan",
dan "mencatat penjualan". Rancangan Database: Buat rancangan tabel untuk
menyimpan data seperti: Tabel Produk: Menyimpan detail barang, harga,
dan stok. Tabel Transaksi: Menyimpan data setiap pesanan dan pembayaran.
Tabel Pengguna: Menyimpan data kasir atau pelayan. Hubungkan tabel-tabel
tersebut menggunakan foreign key untuk menciptakan relasi data yang
terstruktur.  3. Perancangan Detail (Fisik) Rancangan Antarmuka (Desain
Layar): Buat desain visual dari setiap halaman yang akan digunakan
pengguna. Tampilan Halaman Utama: Halaman awal yang bisa menampilkan
produk atau menu. Tampilan Halaman Kasir: Desain untuk mencatat pesanan
dan melakukan pembayaran. Tampilan Halaman Laporan: Desain untuk
menampilkan berbagai laporan yang dibutuhkan.

Diagram use cash Untuk menjelaskan interaksi antar pengguna sistem
dengan fungsi-fungsi sistem, di gunakan diagram use case. Diagram ini
memberikan gambar aktor seperti, pelayan,koki, kasir, dan admin. Serta
fungsi yang mereka akses.

Diagram ini menggambarkan interaksi antara empat aktor utama
(Kasir,Pelayan, Koki, dan Admin) dengan sistem penjualan berbasis web di
Rumah Makan Setiap aktor memiliki peran dan tanggung jawab spesifik
dalam alur operasional restoran, yang dijelaskan sebagai berikut:

Aktor: 1) Pelayan a) Mencatat Pesanan Pelayan bertugas mencatat pesanan
makanan dan minuman yang disampaikan oleh pelanggan. Proses ini
dilakukan melalui antarmuka system agar data pesanan langsung
terdistribusi ke bagian dapur dan kasir.

     b) Konfirmasi Pengantaran Makanan

Setelah makanan disiapkan oleh koki, pelayan akan mengantar makanan
kepelanggan. Setelah pengantaran, pelayan mengonfirmasi di sistem bahwa
makanan telah sampai. 2) Koki a) Konfirmasi Masakan Setelah menerima
daftar pesanan dari sistem, koki menyiapkan makanan.Setelah selesai,
koki menandai bahwa masakan sudah siap, sehingga pelayan tahu makanan
bisa diantar. 3) Kasir a) Konfirmasi Pembayaran Setelah pelanggan
selesai makan, kasir menerima pembayaran danmencatatnya di sistem.
Sistem menghitung total dan kembalian secara otomatis, lalu mencetak
struk. b) Distribusi ke Koki dan Kasir (berbagi dengan Pelayan dan Koki)
Ini adalah proses sistematis yang terjadi secara otomatis setelah
pelayan mencatat pesanan. Data pesanan didistribusikan secara real-time
ke koki(untuk dimasak) dan kasir (untuk disiapkan tagihannya). 4) Admin
a) Menambah Barang Admin bertugas mengelola data master, seperti
menambahkan menumakanan/minuman baru ke dalam sistem. Ini mencakup
pengisian nama danharga. b) Memantau Dashboard Admin dapat melihat semua
aktivitas transaksi, status pesanan, dan performa harian melalui
dashboard monitoring. Fitur ini penting untuk evaluasi dan pengambilan
keputusan.

🔹 1. User & Subclass-nya User adalah kelas induk yang punya data dasar:
ID, nama, username, password, role. Ada 4 kelas turunan: Pelayan →
mencatat pesanan & konfirmasi pengantaran Kasir → memverifikasi
pembayaran Koki → konfirmasi makanan selesai Admin → menambah menu &
melihat dashboard Semua warisi atribut dan fungsi dari User.

🔹 2. Menu Berisi data makanan: nama, harga, stok. Digunakan saat
pelanggan memesan makanan.

🔹 3. DetailPesanan Mewakili satu item pesanan. Contoh: 2 × Ayam Bakar.
Setiap DetailPesanan terhubung ke satu Menu.

🔹 4. Pesanan Berisi seluruh pesanan pelanggan (gabungan dari banyak
DetailPesanan). Pesanan memiliki: tanggal, status, total harga.

🔹 5. Pembayaran Menyimpan info pembayaran: metode, jumlah bayar,
status. Dikelola oleh kasir.

🔹 6. Relasi Antar Kelas User → Pelayan/Koki/Kasir/Admin: hubungan
pewarisan. Pesanan o-- DetailPesanan: satu pesanan punya banyak detail.
DetailPesanan → Menu: setiap detail memakai satu menu. Kasir →
Pembayaran: kasir memverifikasi pembayaran. Bottom of Form

 1. Perubahan Status / Siklus Hidup (State) dalam Sistem Pada sistem
rumah makan, ada tiga data utama yang mengalami perubahan status
(state):

 A. Siklus Hidup Pesanan (Order Lifecycle) State utama: Dibuat (Created)
→ Pesanan dicatat oleh Pelayan.

Diproses Koki (Processing) → Pesanan dikirim ke dapur.

Selesai Dimasak (Ready) → Koki mengonfirmasi masakan selesai.

Diantar ke Pelanggan (Delivered) → Pelayan membawa makanan ke pelanggan.

Menunggu Pembayaran (Awaiting Payment) → Kasir menunggu konfirmasi
pembayaran.

Selesai (Completed) → Pembayaran berhasil.

Dibatalkan (Cancelled) → Jika ada kesalahan input atau pelanggan batal.

 B. Siklus Hidup Pembayaran Belum Dibayar (Unpaid)

Diproses Kasir (Processing)

Lunas (Paid)

Gagal / Ditolak (Failed) → Contoh: uang tidak cukup, metode tidak valid.

 C. Siklus Hidup Menu (Opsional) Aktif → Bisa dipesan

Habis / Stok Kosong

Non-aktif → Disembunyikan admin

Diperbarui → Harga/stock berubah

2.  Evaluasi Desain (Mudah Dirawat, Digunakan Ulang, dan Dikembangkan?)
     A. Mudah Dirawat (Maintainable) Sistem memakai SRP → setiap kelas
    punya satu tanggung jawab

Tidak ada duplikasi logic

Kode mudah diperbaiki tanpa merusak bagian lain

 B. Mudah Digunakan Ulang (Reusable) Kelas Menu, User, Pembayaran,
Pesanan bisa digunakan ulang di modul lain

Pola Factory Method memungkinkan menambah tipe user baru

Builder Pattern memungkinkan membuat pesanan kompleks dengan mudah

 C. Mudah Dikembangkan (Extendable) Karena memakai: inheritance (User →
Subclass)

agregasi (Pesanan--DetailPesanan)

desain modular

Sistem mudah diberi fitur baru seperti: laporan keuangan

sistem antrian koki

notifikasi otomatis

 3. Usulan Satu Fitur Baru: Sistem Notifikasi Otomatis  Fitur:
Notifikasi Otomatis Ke Pelayan dan Koki  Cara kerja: Saat Koki selesai
memasak, sistem otomatis memberi notifikasi ke Pelayan.

Saat Pesanan ditambah, sistem memberi notifikasi ke Koki.

Saat Pembayaran masuk, sistem memberi notifikasi ke Admin.

 Value / Manfaat: Menghindari miskomunikasi antara dapur & pelayan

Pesanan lebih cepat diantar

Mengurangi antrean dan menambah kepuasan pelanggan
