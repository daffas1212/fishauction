# FishAuction

FishAuction adalah aplikasi berbasis web yang dirancang sebagai platform pelelangan ikan hias

Aplikasi ini menerapkan mekanisme lelang terbuka naik  untuk menghubungkan penyelenggara lelang (Admin) dengan para penghobi maupun kolektor (Pembeli). Melalui FishAuction, seluruh proses lelang, mulai dari katalog ikan, pengajuan penawaran harga (bidding), penetapan pemenang otomatis, hingga konfirmasi pembayaran dan pengiriman.

# Fitur 

### admin: 
- Manajemen Katalog Ikan: Mengelola data ikan hias yang akan dilelang.
- Pengelolaan Sesi Lelang: Membuka lelang baru dengan mengatur harga awal (open bid), kelipatan penawaran, jadwal mulai dan selesai, serta batas waktu pembayaran.

- Pemantauan Lelang: Melihat daftar penawaran yang masuk dan hasil akhir pemenang lelang.

- Verifikasi Pembayaran & Pengiriman: Memeriksa dan mengofirmasi bukti transfer dari pemenang lelang serta menginput nomor resi pengiriman.

- Laporan Transaksi: Melihat riwayat aktivitas lelang.

### Pembeli:
- Akun Peserta Lelang: Melakukan pendaftaran akun dan masuk ke dalam sistem untuk mengikuti lelang.

- Katalog Lelang: Melihat daftar ikan hias yang sedang dilelang beserta detail spesifikasi, harga tertinggi saat ini, kelipatan bid, dan sisa waktu lelang.

- Pengajuan Penawaran: Mengajukan nominal penawaran harga pada lelang yang sedang berlangsung.

- Riwayat & Status Kemenangan: Memantau riwayat penawaran yang pernah dilakukan serta melihat status hasil lelang.

- Pembayaran & Konfirmasi Pesanan: Mengunggah bukti pembayaran setelah memenangkan lelang, melihat nomor resi pengiriman, dan mengonfirmasi apabila ikan telah diterima.

### Alur FishAuction:

- Admin menginput data ikan hias dan membuat jadwal lelang beserta ketentuan harga awal, kelipatan penawaran, dan durasi lelang.


- Pembeli masuk ke aplikasi, memilih ikan yang diminati, lalu mengajukan penawaran harga yang lebih tinggi sesuai kelipatan yang ditentukan selama waktu lelang masih berjalan.

- Ketika waktu lelang berakhir, sesi lelang otomatis ditutup dan peserta dengan penawaran tertinggi ditetapkan sebagai pemenang.

- Pemenang lelang melakukan transfer pembayaran dan mengunggah bukti transfer sebelum tenggat waktu habis, lalu Admin memverifikasi pembayaran tersebut.

- Admin memasukkan nomor resi pengiriman. 

- Setelah ikan sampai, Pembeli melakukan konfirmasi penerimaan barang sehingga transaksi dinyatakan selesai.

