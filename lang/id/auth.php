<?php

return [

    // Deliberately generic: wrong password, unknown email, and deactivated accounts show this
    // exact same message under the email field — no enumeration (spec 8.1 N5).
    'failed' => 'Email atau password tidak sesuai.',
    'password' => 'Password yang dimasukkan salah.',
    'throttle' => 'Terlalu banyak percobaan masuk. Coba lagi dalam :seconds detik.',

];
