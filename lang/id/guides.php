<?php

return [
    'open_button' => 'Buka panduan',
    'index_title' => 'Panduan Pengguna',

    'topics' => [
        'memulai' => [
            'title' => 'Memulai di Harborline',
            'body' => [
                'Harborline membantu Anda menemukan beasiswa, lomba, dan acara kampus, lengkap dengan materi belajarnya, dalam satu tempat.',
                'Setelah menerima undangan dan mengatur password, lengkapi profil Anda di menu Profil agar rekomendasi peluang lebih tepat.',
                'Menu utama ada di sisi kiri: Jelajah Peluang, Peluang Tersimpan, Teman Belajar, dan Profil.',
            ],
        ],
        'jelajah-peluang' => [
            'title' => 'Menyaring dan Mencari Peluang',
            'body' => [
                'Di halaman Jelajah Peluang, gunakan filter kategori, jurusan, minat, dan rentang batas waktu untuk mempersempit daftar.',
                'Kotak kata kunci mencari di judul dan deskripsi, tanpa peka huruf besar-kecil.',
                'Aktifkan "Tampilkan yang kedaluwarsa" untuk melihat peluang yang sudah lewat batas waktu.',
                'Klik ikon Simpan pada kartu peluang untuk menambahkannya ke Peluang Tersimpan.',
            ],
        ],
        'profil-minat' => [
            'title' => 'Mengisi Jurusan dan Minat',
            'body' => [
                'Buka menu Profil untuk mengisi jurusan, angkatan, jalur program, dan hingga 10 minat.',
                'Profil yang lebih lengkap membuat urutan peluang di halaman Jelajah lebih sesuai dengan Anda — setiap kartu menunjukkan alasan rekomendasinya.',
                'Profil kosong tetap valid; peluang akan diurutkan berdasarkan batas waktu terdekat.',
            ],
        ],
        'teman-belajar' => [
            'title' => 'Mengaktifkan Visibilitas Teman Belajar',
            'body' => [
                'Fitur Teman Belajar bersifat opt-in. Aktifkan "Tampilkan saya ke mahasiswa lain" di halaman Profil untuk mulai muncul ke mahasiswa dengan jurusan atau minat yang sama.',
                'Kontak Anda hanya ditampilkan jika Anda juga menyetujui secara terpisah di kolom konsen kontak.',
                'Anda bisa menonaktifkan visibilitas kapan saja — perubahan berlaku langsung, Anda langsung hilang dari daftar orang lain.',
            ],
        ],
        'usul-materi' => [
            'title' => 'Mengusulkan Materi Belajar',
            'body' => [
                'Di halaman detail peluang, buka "Usulkan materi belajar" untuk mengirim tautan atau catatan.',
                'Usulan Anda menunggu persetujuan moderator sebelum tampil ke mahasiswa lain.',
                'URL yang sama tidak bisa diusulkan dua kali untuk peluang yang sama.',
            ],
        ],
        'posting-peluang' => [
            'title' => 'Membuat dan Memperbarui Peluang (Organizer)',
            'body' => [
                'Buka menu Peluang Saya lalu "Buat Peluang" untuk mengirim peluang baru. Status awal selalu "Menunggu Moderasi".',
                'Beasiswa dan lomba wajib memiliki batas waktu; acara boleh tanpa batas waktu pendaftaran.',
                'Mengubah judul, batas waktu, atau tautan sumber pada peluang yang sudah terbit akan mengirimkannya kembali ke moderasi.',
                'Peluang dengan judul dan batas waktu yang sama dengan peluang Anda yang sudah ada akan ditolak sebagai duplikat.',
            ],
        ],
        'moderasi-peluang' => [
            'title' => 'Menyetujui atau Menolak Peluang (Moderator)',
            'body' => [
                'Buka menu Moderasi untuk melihat peluang dan materi yang menunggu persetujuan.',
                'Menyetujui peluang yang sudah terbit tidak melakukan apa-apa (aman diklik berulang).',
                'Menolak memerlukan alasan singkat yang akan dilihat oleh organizer.',
                'Peluang yang sudah ditolak harus diubah dulu oleh organizer sebelum bisa disetujui lagi.',
            ],
        ],
        'impor-pengguna' => [
            'title' => 'Mengundang dan Mengimpor Pengguna (Superadmin)',
            'body' => [
                'Buka menu Pengguna & Impor untuk mengundang satu pengguna atau mengunggah CSV untuk impor massal.',
                'Kolom CSV: name, email, major, year, program_track. Baris yang salah dilaporkan per nomor baris tanpa menggagalkan baris lain.',
                'Impor besar diproses lewat antrean (queue) dan laporannya mungkin tertunda beberapa menit.',
                'Mengirim ulang undangan membuat tautan sebelumnya tidak berlaku lagi.',
            ],
        ],
        'akun-keamanan' => [
            'title' => 'Akun dan Keamanan',
            'body' => [
                'Gunakan tautan "Lupa password?" di halaman masuk untuk mengatur ulang password lewat email.',
                'Keluar dari sesi Anda lewat tombol Keluar di panel kapan saja.',
                'Hubungi superadmin jika Anda perlu mengubah email atau akun Anda dinonaktifkan secara tidak sengaja.',
            ],
        ],
        'pengguna' => [
            'title' => 'Mengelola Pengguna (Superadmin)',
            'body' => [
                'Daftar pengguna di menu Pengguna & Impor menunjukkan status aktif, nonaktif, atau terhapus.',
                'Superadmin terakhir tidak bisa dinonaktifkan — sistem akan menolaknya secara otomatis.',
                'Menonaktifkan pengguna menghentikan akses panel mereka tanpa menghapus data historis mereka.',
            ],
        ],
        'audit-log' => [
            'title' => 'Membaca Log Aktivitas (Superadmin)',
            'body' => [
                'Buka menu Log Aktivitas untuk melihat persetujuan dan penolakan peluang atau materi, perubahan role, impor CSV, perubahan settings, dan ekspor data.',
                'Daftar diurutkan dari yang terbaru dan menunjukkan waktu, aksi, pelaku, dan objek yang diubah.',
                'Gunakan halaman ini untuk menelusuri siapa yang mengubah apa saat ada laporan masalah dari pengguna.',
            ],
        ],
        'maintenance' => [
            'title' => 'Mode Maintenance (Superadmin)',
            'body' => [
                'Buka menu Pengaturan lalu bagian Maintenance untuk mengaktifkan mode maintenance sebelum deploy atau perbaikan data.',
                'Saat aktif, pengguna biasa melihat halaman maintenance 503; superadmin tetap bisa masuk untuk mematikan kembali.',
                'Halaman masuk, keluar, dan halaman legal tetap bisa dibuka semua orang agar superadmin tidak terkunci.',
            ],
        ],
        'bantuan' => [
            'title' => 'Bantuan Lainnya',
            'body' => [
                'Jika Anda menemukan masalah teknis, hubungi tim penyelenggara pilot lewat kanal internal kampus Anda.',
                'Harborline masih dalam tahap pilot — beberapa fitur mungkin berubah mengikuti masukan pengguna.',
            ],
        ],
    ],
];
