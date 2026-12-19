<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Kurasi typo konservatif
    |--------------------------------------------------------------------------
    |
    | Hanya kata yang koreksinya sangat yakin dan lazim dipakai di CV.
    | Kunci selalu lowercase; pola kapitalisasi asli dipertahankan.
    |
    */
    'typos' => [
        'yg' => 'yang',
        'dgn' => 'dengan',
        'utk' => 'untuk',
        'krn' => 'karena',
        'karna' => 'karena',
        'sdh' => 'sudah',
        'blm' => 'belum',
        'tlh' => 'telah',
        'diatas' => 'di atas',
        'dibawah' => 'di bawah',
        'dimana' => 'di mana',
        'disaat' => 'saat',
        'terimakasih' => 'terima kasih',
        'resiko' => 'risiko',
        'analisa' => 'analisis',
        'kwalitas' => 'kualitas',
        'efektifitas' => 'efektivitas',
        'aktifitas' => 'aktivitas',
        'produktifitas' => 'produktivitas',
        'kreatifitas' => 'kreativitas',
        'metoda' => 'metode',
        'hipotesa' => 'hipotesis',
        'sistim' => 'sistem',
        'tehnik' => 'teknik',
        'tehnologi' => 'teknologi',
        'jaman' => 'zaman',
        'ijasah' => 'ijazah',
        'survai' => 'survei',
        'obyek' => 'objek',
        'subyek' => 'subjek',
        'nasehat' => 'nasihat',
        'praktek' => 'praktik',
    ],

    /*
    |--------------------------------------------------------------------------
    | Kata yang dipertahankan huruf kecil pada awal kalimat
    |--------------------------------------------------------------------------
    |
    | Mencegah kapitalisasi otomatis pada nama teknologi/merek yang memang
    | ditulis dengan huruf pertama kecil.
    |
    */
    'preserve_words' => [
        'ios',
        'iphone',
        'ipad',
        'macos',
        'github',
        'linkedin',
        'javascript',
        'typescript',
        'mysql',
        'phpmyadmin',
        'wordpress',
        'whatsapp',
        'php',
        'html',
        'css',
        'phpunit',
        'laravel',
    ],
];
