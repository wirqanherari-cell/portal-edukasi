<?php

return [
    /*
     | Tampilkan feedback benar/salah untuk soal PG saat siswa menjawab.
     | Set `false` untuk ujian "tanpa reveal" sampai dikumpulkan.
     */
    'tampilkan_kunci_pg' => env('QUIZ_TAMPILKAN_KUNCI_PG', true),

    /* Toleransi jaringan: berapa detik autosave masih diterima setelah waktu habis. */
    'grace_detik' => env('QUIZ_GRACE_DETIK', 5),
];
