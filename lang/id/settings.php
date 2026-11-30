<?php

return [
    'title' => 'Pengaturan Platform',
    'updated' => 'Pengaturan berhasil disimpan.',

    'section_branding' => 'Branding Platform',
    'field_platform_name' => 'Nama Platform',
    'field_platform_name_help' => 'Kosongkan untuk memakai nama default dari konfigurasi aplikasi.',

    'section_guides' => 'Panduan & Bantuan',
    'field_guides_enabled' => 'Tampilkan tombol panduan mengambang',

    'section_language' => 'Bahasa dan Zona Waktu',
    'field_default_locale' => 'Bahasa default untuk pengunjung baru',
    'field_default_timezone' => 'Zona waktu tampil default',

    'section_security' => 'Keamanan Platform',
    'field_password_min_length' => 'Panjang minimum password',

    'section_maintenance' => 'Mode Pemeliharaan',
    'field_maintenance_mode' => 'Aktifkan mode pemeliharaan',
    'field_maintenance_mode_help' => 'Saat aktif, hanya superadmin yang bisa mengakses panel. Pengguna lain melihat halaman pemeliharaan.',
    'field_maintenance_message' => 'Pesan Pemeliharaan (opsional)',

    'save' => 'Simpan Pengaturan',

    'section_llm' => 'Integrasi LLM',
    'llm_notice' => 'Kapabilitas platform baku. Tidak ada fitur di Harborline yang memakai integrasi ini saat ini.',
    'llm_updated' => 'Pengaturan LLM berhasil disimpan.',
    'field_llm_provider' => 'Provider',
    'field_llm_mode' => 'Mode',
    'llm_mode_cloud' => 'Cloud (API key)',
    'llm_mode_local' => 'Local (self-hosted)',
    'field_llm_api_key' => 'API Key',
    'field_llm_api_key_current' => 'Tersimpan: :masked',
    'field_llm_api_key_help' => 'Kosongkan untuk tidak mengubah key yang sudah tersimpan.',
    'field_llm_base_url' => 'Base URL',
    'field_llm_model_name' => 'Nama Model',
    'field_llm_is_active' => 'Aktifkan integrasi ini',
    'save_llm' => 'Simpan Pengaturan LLM',
    'test_connection' => 'Test Koneksi',
    'llm_test_ok' => 'Base URL dapat dijangkau.',
    'llm_test_unreachable' => 'Base URL tidak dapat dijangkau.',
    'llm_test_missing_base_url' => 'Isi Base URL terlebih dahulu.',
    'llm_test_missing_fields' => 'Isi API Key dan Nama Model terlebih dahulu.',
    'llm_test_fields_present' => 'API Key dan Nama Model sudah terisi.',
];
