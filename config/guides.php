<?php

return [
    // Floating help button shown in the panel (standard §13), default on.
    'floating_button_enabled' => true,

    /*
     * Topic list for this project (standard §15 "Panduan pengguna"). `roles: null` means
     * visible to every signed-in user. Topics needing a feature that doesn't exist yet
     * (audit-log, maintenance, ekspor-data — all Phase 4) are deliberately left out rather
     * than documenting UI that isn't there (standard §9 anti-slop).
     */
    'topics' => [
        'memulai' => ['roles' => null],
        'jelajah-peluang' => ['roles' => null],
        'profil-minat' => ['roles' => null],
        'teman-belajar' => ['roles' => null],
        'usul-materi' => ['roles' => null],
        'posting-peluang' => ['roles' => ['organizer', 'superadmin']],
        'moderasi-peluang' => ['roles' => ['moderator', 'superadmin']],
        'impor-pengguna' => ['roles' => ['superadmin']],
        'akun-keamanan' => ['roles' => null],
        'pengguna' => ['roles' => ['superadmin']],
        'audit-log' => ['roles' => ['superadmin']],
        'maintenance' => ['roles' => ['superadmin']],
        'bantuan' => ['roles' => null],
    ],
];
