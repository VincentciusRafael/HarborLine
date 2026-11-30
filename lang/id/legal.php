<?php

return [
    'draft_notice' => 'Dokumen ini masih berupa rancangan dan belum ditinjau oleh pihak legal berwenang. Harborline belum dapat dipublikasikan sampai tinjauan ini selesai (lihat docs/DECISIONS.md).',

    'terms_title' => 'Syarat & Ketentuan',
    'terms_intro' => [
        'Harborline adalah layanan internal untuk mahasiswa yang diundang oleh pengelola kampus atau tim penyelenggara. Tidak ada pendaftaran mandiri.',
        'Dengan menggunakan Harborline, Anda setuju untuk memberikan informasi profil (jurusan, angkatan, minat) secara akurat sejauh Anda memilih untuk mengisinya — profil kosong tetap diperbolehkan.',
        'Konten yang diposting organizer (peluang) dan mahasiswa (usulan materi) melalui moderasi sebelum tampil ke publik aplikasi. Harborline berhak menolak konten yang tidak sesuai atau tidak akurat.',
        'Akun yang dinonaktifkan oleh superadmin kehilangan akses ke panel, tetapi tetap bisa membaca halaman legal ini dan keluar dari sesi yang aktif.',
    ],

    'privacy_title' => 'Kebijakan Privasi',
    'privacy_intro' => [
        'Harborline menyimpan data pribadi terbatas: nama, email kampus, jurusan, angkatan, jalur program, minat, dan — jika Anda mengaktifkannya sendiri — metode kontak untuk ditemukan teman belajar.',
        'Fitur "Teman Belajar" bersifat opt-in (peer_visible). Nama, jurusan, angkatan, dan minat yang sama ditampilkan ke mahasiswa lain hanya jika Anda mengaktifkan visibilitas ini. Kontak Anda hanya ditampilkan jika Anda secara terpisah menyetujui (contact_consent).',
        'Pemrosesan data pada fitur Teman Belajar mengikuti prinsip Undang-Undang Pelindungan Data Pribadi (UU PDP): persetujuan eksplisit (opt-in), tujuan yang jelas (membantu mahasiswa menemukan teman belajar sejurusan/seminat), dan Anda dapat menonaktifkannya kapan saja — perubahan berlaku langsung.',
        'Data Anda tidak dijual atau dibagikan ke pihak ketiga di luar kebutuhan operasional platform (misalnya layanan email untuk mengirim undangan).',
        'Menghapus akun Anda (oleh superadmin) menandai data sebagai terhapus lunak (soft delete); Anda tidak lagi muncul di daftar teman belajar atau peluang yang Anda kelola tetap tampil dengan status "Penyelenggara tidak tersedia".',
    ],

    'sla_title' => 'Service Level Agreement (SLA)',
    'sla_intro' => [
        'Harborline dioperasikan dengan upaya terbaik (best effort) oleh Tim Dukun Debug tanpa target waktu aktif (uptime) yang dijamin secara kontraktual untuk versi pilot ini.',
        'Tidak ada kompensasi atau kredit layanan yang diberikan atas gangguan, sesuai konfigurasi SLA_CREDIT_ENABLED=false pada versi ini.',
        'Dukungan teknis tersedia melalui kanal internal tim penyelenggara pilot, bukan lewat saluran dukungan publik 24/7.',
    ],
];
