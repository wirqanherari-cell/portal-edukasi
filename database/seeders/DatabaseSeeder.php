<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\Materi;
use App\Models\Pengajar;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::firstOrCreate(
            ['email' => 'admin@portal.test'],
            ['nama' => 'Super Admin', 'password' => Hash::make('password')],
        );

        $budi = Pengajar::firstOrCreate(
            ['email' => 'budi@portal.test'],
            ['nama' => 'Budi Santoso', 'password' => Hash::make('password')],
        );

        $siti = Pengajar::firstOrCreate(
            ['email' => 'siti@portal.test'],
            ['nama' => 'Siti Aminah', 'password' => Hash::make('password')],
        );

        $rangga = Pengajar::firstOrCreate(
            ['email' => 'rangga@portal.test'],
            ['nama' => 'Rangga Pratama', 'password' => Hash::make('password')],
        );

        Siswa::firstOrCreate(
            ['email' => 'andi@portal.test'],
            ['nama' => 'Andi Pratama', 'password' => Hash::make('password')],
        );

        Siswa::firstOrCreate(
            ['email' => 'rina@portal.test'],
            ['nama' => 'Rina Wulandari', 'password' => Hash::make('password')],
        );

        $this->seedMateri($budi, $siti, $rangga);
        $this->seedKuis($budi, $siti, $rangga);
        $this->seedPeringkat();

        unset($admin);
    }

    private function seedMateri(Pengajar $budi, Pengajar $siti, Pengajar $rangga): void
    {
        $materi = [
            [
                'id_pengajar' => $budi->id_pengajar,
                'judul' => 'Bilangan Bulat dan Operasinya',
                'kategori' => 'Matematika',
                'icon' => '🧮',
                'durasi_baca' => 6,
                'deskripsi' => 'Pahami bilangan positif, negatif, dan aturan operasinya dengan contoh sehari-hari.',
                'isi' => '
                    <h3>Apa itu bilangan bulat?</h3>
                    <p>Bilangan bulat adalah bilangan tanpa pecahan yang terdiri dari bilangan positif, nol, dan bilangan negatif: …, −3, −2, −1, 0, 1, 2, 3, …</p>
                    <h3>Aturan penjumlahan</h3>
                    <ul>
                        <li>Bilangan bertanda sama: jumlahkan nilai mutlaknya, lalu pertahankan tandanya. Contoh: −4 + (−3) = −7.</li>
                        <li>Bilangan bertanda beda: kurangkan nilai mutlak yang lebih kecil dari yang besar, lalu gunakan tanda bilangan yang lebih besar. Contoh: −9 + 5 = −4.</li>
                    </ul>
                    <h3>Perkalian dan pembagian</h3>
                    <p>Tanda yang sama menghasilkan hasil positif, sedangkan tanda yang berbeda menghasilkan hasil negatif. Misalnya (−6) × (−2) = 12, tetapi (−6) × 2 = −12.</p>
                    <blockquote>Tips cepat: bayangkan garis bilangan. Bergerak ke kanan untuk bilangan positif dan ke kiri untuk bilangan negatif.</blockquote>
                ',
            ],
            [
                'id_pengajar' => $budi->id_pengajar,
                'judul' => 'Mengenal Bangun Datar',
                'kategori' => 'Matematika',
                'icon' => '📐',
                'durasi_baca' => 8,
                'deskripsi' => 'Rumus luas dan keliling persegi, persegi panjang, segitiga, dan lingkaran.',
                'isi' => '
                    <h3>Persegi dan persegi panjang</h3>
                    <p>Luas persegi panjang = panjang × lebar, sedangkan kelilingnya = 2 × (panjang + lebar). Persegi adalah persegi panjang khusus dengan sisi yang sama panjang.</p>
                    <h3>Segitiga</h3>
                    <p>Luas segitiga = ½ × alas × tinggi. Jumlah sudut dalam segitiga selalu 180°.</p>
                    <h3>Lingkaran</h3>
                    <p>Keliling lingkaran = 2 × π × jari-jari, luasnya = π × jari-jari². Nilai π dapat dibulatkan menjadi 3,14 atau 22/7.</p>
                    <blockquote>Ingat: luas menggunakan satuan kuadrat (cm²), keliling menggunakan satuan panjang (cm).</blockquote>
                ',
            ],
            [
                'id_pengajar' => $siti->id_pengajar,
                'judul' => 'Sistem Peredaran Darah Manusia',
                'kategori' => 'IPA',
                'icon' => '🫀',
                'durasi_baca' => 7,
                'deskripsi' => 'Kenali jantung, pembuluh darah, dan komponen darah serta perannya bagi tubuh.',
                'isi' => '
                    <h3>Jantung: pompa tubuh</h3>
                    <p>Jantung manusia memiliki empat bilik: dua serambi (atrium) dan dua bilik (ventrikel). Jantung berdetak sekitar 70–100 kali per menit saat istirahat.</p>
                    <h3>Jenis pembuluh darah</h3>
                    <ul>
                        <li><strong>Arteri:</strong> membawa darah keluar dari jantung.</li>
                        <li><strong>Vena:</strong> membawa darah kembali ke jantung.</li>
                        <li><strong>Kapiler:</strong> tempat pertukaran oksigen, karbon dioksida, dan nutrisi.</li>
                    </ul>
                    <h3>Komponen darah</h3>
                    <p>Sel darah merah mengangkut oksigen, sel darah putih melawan patogen, trombosit membantu pembekuan, dan plasma menjadi cairannya.</p>
                    <blockquote>Menjaga kesehatan jantung: rutin olahraga, cukup tidur, dan kurangi makanan tinggi garam serta gula.</blockquote>
                ',
            ],
            [
                'id_pengajar' => $siti->id_pengajar,
                'judul' => 'Hukum Newton Tentang Gerak',
                'kategori' => 'IPA',
                'icon' => '⚡',
                'durasi_baca' => 9,
                'deskripsi' => 'Tiga hukum dasar yang menjelaskan bagaimana benda bergerak dan saling berinteraksi.',
                'isi' => '
                    <h3>Hukum I: Inersia</h3>
                    <p>Benda akan tetap diam atau bergerak lurus beraturan jika tidak ada gaya resultan yang bekerja padanya. Inilah sebabnya penumpang mobil terdorong ke depan saat mobil berhenti mendadak.</p>
                    <h3>Hukum II: F = m × a</h3>
                    <p>Percepatan benda sebanding dengan gaya dan berbanding terbalik dengan massa. Satuan gaya dalam Sistem Internasional adalah Newton (N).</p>
                    <h3>Hukum III: Aksi–reaksi</h3>
                    <p>Jika benda A memberi gaya pada benda B, maka B memberi gaya yang sama besar dan berlawanan arah pada A. Contoh: kaki mendorong lantai, lantai mendorong kaki sehingga kita bisa berjalan.</p>
                ',
            ],
            [
                'id_pengajar' => $rangga->id_pengajar,
                'judul' => 'Kalimat Efektif dan Kata Baku',
                'kategori' => 'Bahasa Indonesia',
                'icon' => '📚',
                'durasi_baca' => 6,
                'deskripsi' => 'Menulis kalimat yang jelas, hemat, dan sesuai kaidah bahasa Indonesia.',
                'isi' => '
                    <h3>Ciri kalimat efektif</h3>
                    <ul>
                        <li>Kesepadanan antara gagasan pokok dan informasi penjelas.</li>
                        <li>Kekompakkan: tidak ada kata atau frasa yang berlebihan.</li>
                        <li>Kejelasan subjek dan predikat.</li>
                        <li>Keseragalan bentuk kata.</li>
                    </ul>
                    <h3>Kesalahan umum</h3>
                    <p>Hindari pengulangan makna seperti “para siswa-siswa” atau “untuk dapat bisa”. Gunakan satu kata saja: “para siswa”, “untuk dapat”.</p>
                    <h3>Kata baku</h3>
                    <p>Gunakan kata sesuai Kamus Besar Bahasa Indonesia, misalnya <em>informasi</em>, <em>kualitas</em>, <em>praktik</em>, dan <em>resiko</em> bukan <em>risiko</em> dalam ejaan lama.</p>
                ',
            ],
            [
                'id_pengajar' => $rangga->id_pengajar,
                'judul' => 'Proklamasi Kemerdekaan RI',
                'kategori' => 'Sejarah',
                'icon' => '🇮🇩',
                'durasi_baca' => 8,
                'deskripsi' => 'Peristiwa menjelang dan sesudah pembacaan naskah proklamasi 17 Agustus 1945.',
                'isi' => '
                    <h3>Peristiwa Rengasdengklok</h3>
                    <p>Pada 16 Agustus 1945, golongan muda menculik Soekarno dan Hatta ke Rengasdengklok untuk mendesak proklamasi segera dilaksanakan tanpa pengaruh Jepang.</p>
                    <h3>Penyusunan naskah</h3>
                    <p>Rumusan naskah disusun di rumah Laksamana Maeda dan dimfinalisasi di rumah Hideki Yamamoto pada malam 16 Agustus 1945.</p>
                    <h3>Detik proklamasi</h3>
                    <p>Pada pukul 10.00 WIB, 17 Agustus 1945, Soekarno membacakan naskah proklamasi di Pegangsaan Timur 56, Jakarta, diiringi pengibaran bendera Merah Putih.</p>
                    <blockquote>Kemerdekaan bukan titik akhir perjuangan, melainkan awal dari upaya membangun bangsa.</blockquote>
                ',
            ],
            [
                'id_pengajar' => $rangga->id_pengajar,
                'judul' => 'Berpikir Komputasional dan Algoritma',
                'kategori' => 'Informatika',
                'icon' => '💻',
                'durasi_baca' => 7,
                'deskripsi' => 'Dekomposisi, pola, abstraksi, dan algoritma sebagai dasar pemrograman.',
                'isi' => '
                    <h3>Empat pilar berpikir komputasional</h3>
                    <ul>
                        <li><strong>Dekomposisi:</strong> memecah masalah besar menjadi bagian kecil.</li>
                        <li><strong>Pengenalan pola:</strong> mencari kesamaan pada data atau proses.</li>
                        <li><strong>Abstraksi:</strong> membuang detail yang tidak perlu.</li>
                        <li><strong>Algoritma:</strong> menyusun langkah logis secara berurutan.</li>
                    </ul>
                    <h3>Ciri algoritma yang baik</h3>
                    <p>Algoritma harus memiliki input yang jelas, langkah yang pasti, berhenti dalam waktu terbatas, serta menghasilkan output.</p>
                    <h3>Variabel dan percabangan</h3>
                    <p>Variabel menyimpan nilai yang dapat berubah. Percabangan <code>if</code> memungkinkan program mengambil keputusan berdasarkan kondisi tertentu.</p>
                ',
            ],
        ];

        foreach ($materi as $data) {
            Materi::firstOrCreate(['judul' => $data['judul']], $data);
        }
    }

    private function seedKuis(Pengajar $budi, Pengajar $siti, Pengajar $rangga): void
    {
        $daftarKuis = [
            [
                'judul_kuis' => 'Operasi Bilangan Bulat',
                'deskripsi' => 'Uji kemampuanmu menjumlah, mengurangi, mengalikan, dan membagi bilangan bulat.',
                'kategori' => 'Matematika', 'tingkat' => 'Dasar', 'durasi_menit' => 10, 'icon' => '🧮',
                'id_pengajar' => $budi->id_pengajar,
                'soal' => [
                    ['Hasil dari −12 + 18 adalah …', 'Karena tandanya berbeda, kurangkan 12 dari 18 sehingga hasilnya 6.', [
                        ['6', true], ['−6', false], ['30', false], ['−30', false],
                    ]],
                    ['Nilai dari 25 × 4 − 10 adalah …', '25 × 4 = 100, lalu 100 − 10 = 90.', [
                        ['90', true], ['100', false], ['110', false], ['80', false],
                    ]],
                    ['FPB dari 24 dan 36 adalah …', 'Faktor persekutuan terbesar dari 24 dan 36 adalah 12.', [
                        ['12', true], ['6', false], ['8', false], ['18', false],
                    ]],
                    ['Hasil dari ¾ + ½ adalah …', 'Samakan penyebut menjadi 3/4 + 2/4 = 5/4.', [
                        ['5/4', true], ['4/6', false], ['1', false], ['2/3', false],
                    ]],
                    ['Jika x + 7 = 15, maka nilai x adalah …', 'Pindahkan 7 ke ruas kanan: x = 15 − 7 = 8.', [
                        ['8', true], ['22', false], ['−8', false], ['7', false],
                    ]],
                ],
            ],
            [
                'judul_kuis' => 'Geometri dan Pengukuran',
                'deskripsi' => 'Luas, keliling, volume, dan sudut: semua yang perlu kamu kuasai dari geometri dasar.',
                'kategori' => 'Matematika', 'tingkat' => 'Menengah', 'durasi_menit' => 15, 'icon' => '📐',
                'id_pengajar' => $budi->id_pengajar,
                'soal' => [
                    ['Luas persegi panjang dengan panjang 12 cm dan lebar 8 cm adalah …', 'Luas = panjang × lebar = 12 × 8 = 96 cm².', [
                        ['96 cm²', true], ['40 cm²', false], ['20 cm²', false], ['192 cm²', false],
                    ]],
                    ['Keliling lingkaran berjari-jari 7 cm (π = 22/7) adalah …', 'Keliling = 2πr = 2 × 22/7 × 7 = 44 cm.', [
                        ['44 cm', true], ['22 cm', false], ['154 cm', false], ['88 cm', false],
                    ]],
                    ['Besar setiap sudut dalam segitiga sama sisi adalah …', 'Jumlah sudut segitiga 180°, dibagi tiga sama besinya menjadi 60°.', [
                        ['60°', true], ['45°', false], ['90°', false], ['120°', false],
                    ]],
                    ['Volume kubus dengan panjang sisi 5 cm adalah …', 'Volume kubus = sisi³ = 5 × 5 × 5 = 125 cm³.', [
                        ['125 cm³', true], ['25 cm³', false], ['75 cm³', false], ['150 cm³', false],
                    ]],
                    ['Jarak antara titik (2, 3) dan (2, 8) adalah …', 'Koordinat x sama, sehingga jaraknya Selisih nilai y = 8 − 3 = 5 satuan.', [
                        ['5 satuan', true], ['6 satuan', false], ['10 satuan', false], ['11 satuan', false],
                    ]],
                ],
            ],
            [
                'judul_kuis' => 'Sistem Peredaran Darah',
                'deskripsi' => 'Kenali jantung, pembuluh darah, dan komponen darah lewat pertanyaan yang menyenangkan.',
                'kategori' => 'IPA', 'tingkat' => 'Dasar', 'durasi_menit' => 10, 'icon' => '🫀',
                'id_pengajar' => $siti->id_pengajar,
                'soal' => [
                    ['Organ yang berfungsi sebagai pompa darah adalah …', 'Jantung memompa darah ke seluruh tubuh secara terus-menerus.', [
                        ['Jantung', true], ['Paru-paru', false], ['Hati', false], ['Ginjal', false],
                    ]],
                    ['Darah dari jantung menuju paru-paru mengalir melalui …', 'Arteri pulmonalis membawa darah dari ventrikel kanan ke paru-paru.', [
                        ['Arteri pulmonalis', true], ['Vena pulmonalis', false], ['Aorta', false], ['Arteri koroner', false],
                    ]],
                    ['Sel darah yang bertugas mengangkut oksigen adalah …', 'Sel darah merah mengandung hemoglobin yang mengikat oksigen.', [
                        ['Sel darah merah', true], ['Sel darah putih', false], ['Trombosit', false], ['Plasma', false],
                    ]],
                    ['Berapa jumlah bilik jantung manusia?', 'Jantung manusia memiliki dua serambi dan dua bilik, jadi totalnya empat.', [
                        ['4', true], ['2', false], ['3', false], ['5', false],
                    ]],
                    ['Fungsi utama trombosit adalah …', 'Trombosit membantu proses pembekuan darah saat luka.', [
                        ['Pembekuan darah', true], ['Mengangkut oksigen', false], ['Melawan patogen', false], ['Menyimpan nutrisi', false],
                    ]],
                ],
            ],
            [
                'judul_kuis' => 'Hukum Newton dan Gerak',
                'deskripsi' => 'Pahami inersia, gaya, dan aksi-reaksi lewat contoh-contoh kehidupan sehari-hari.',
                'kategori' => 'IPA', 'tingkat' => 'Menengah', 'durasi_menit' => 15, 'icon' => '⚡',
                'id_pengajar' => $siti->id_pengajar,
                'soal' => [
                    ['Hukum I Newton dikenal juga sebagai hukum …', 'Hukum I Newton menyatakan bahwa benda cenderung mempertahankan keadaannya (inersia).', [
                        ['Inersia', true], ['Gravitasi', false], ['Aksi-reaksi', false], ['Kekekalan energi', false],
                    ]],
                    ['Benda bermassa 2 kg diberi gaya sehingga percepatannya 3 m/s². Besar gayanya adalah …', 'F = m × a = 2 × 3 = 6 Newton.', [
                        ['6 N', true], ['5 N', false], ['1,5 N', false], ['9 N', false],
                    ]],
                    ['Satuan gaya dalam Sistem Internasional (SI) adalah …', 'Satuan gaya adalah Newton (N), diambil dari nama Isaac Newton.', [
                        ['Newton', true], ['Joule', false], ['Watt', false], ['Pascal', false],
                    ]],
                    ['Gaya yang menyebabkan benda jatuh bebas ke bawah adalah …', 'Gaya gravitasi bumi menarik benda ke arah pusat bumi.', [
                        ['Gravitasi', true], ['Gaya gesek', false], ['Gaya magnet', false], ['Gaya apung', false],
                    ]],
                    ['Pernyataan yang sesuai Hukum III Newton adalah …', 'Setiap gaya aksi selalu pasangan dengan gaya reaksi yang sama besar dan berlawanan arah.', [
                        ['Gaya aksi dan reaksi sama besar serta berlawanan arah', true], ['Gaya selalu searah dengan gerak', false], ['Massa tidak memengaruhi percepatan', false], ['Benda diam tidak memiliki gaya', false],
                    ]],
                ],
            ],
            [
                'judul_kuis' => 'Literasi dan Tata Bahasa',
                'deskripsi' => 'Asah ketajaman membacamu melalui soal kalimat efektif, kata baku, dan majas.',
                'kategori' => 'Bahasa Indonesia', 'tingkat' => 'Dasar', 'durasi_menit' => 10, 'icon' => '📚',
                'id_pengajar' => $rangga->id_pengajar,
                'soal' => [
                    ['Kalimat berikut yang paling efektif adalah …', '“Siswa sedang belajar” sudah jelas dan tidak mengulang makna jamak.', [
                        ['Siswa sedang belajar.', true], ['Para siswa-siswa sedang belajar.', false], ['Semua para siswa sedang belajar.', false], ['Siswa-siswa semua sedang belajar.', false],
                    ]],
                    ['Penulisan kata baku yang benar adalah …', 'Kata baku yang benar adalah informasi, bukan infomasi.', [
                        ['informasi', true], ['infomasi', false], ['informassi', false], ['inphormasi', false],
                    ]],
                    ['Kalimat yang menggunakan majas personifikasi adalah …', 'Personifikasi memberikan sifat manusia pada benda mati, yaitu angin “berbisik”.', [
                        ['Angin berbisik di telingaku.', true], ['Dia lari secepat angin.', false], ['Hujan turun dengan deras.', false], ['Buku itu tebal sekali.', false],
                    ]],
                    ['Kalimat majemuk ditandai dengan …', 'Kalimat majemuk tersusun dari dua klausa atau lebih, misalnya dihubungkan dengan “lalu”.', [
                        ['Aku belajar, lalu aku beristirahat.', true], ['Aku belajar di rumah.', false], ['Belajar itu penting.', false], ['Rumahku dekat sekolah.', false],
                    ]],
                    ['Sinonim kata “gigih” adalah …', 'Gigih berarti ulet, tekun, dan tidak mudah menyerah.', [
                        ['Ulet', true], ['Malas', false], ['Ragu', false], ['Tergesa', false],
                    ]],
                ],
            ],
            [
                'judul_kuis' => 'Kemerdekaan Indonesia',
                'deskripsi' => 'Uji ingatan sejarahmu tentang peristiwa dan tokoh di sekitar Proklamasi 1945.',
                'kategori' => 'Sejarah', 'tingkat' => 'Dasar', 'durasi_menit' => 10, 'icon' => '🇮🇩',
                'id_pengajar' => $rangga->id_pengajar,
                'soal' => [
                    ['Tanggal Proklamasi Kemerdekaan Indonesia adalah …', 'Proklamasi dibacakan pada 17 Agustus 1945 pukul 10.00 WIB.', [
                        ['17 Agustus 1945', true], ['17 Agustus 1944', false], ['1 Juni 1945', false], ['18 Agustus 1945', false],
                    ]],
                    ['Tokoh yang membacakan naskah proklamasi adalah …', 'Soekarno membacakan naskah proklamasi di Pegangsaan Timur 56.', [
                        ['Soekarno', true], ['Mohammad Hatta', false], ['Sutan Sjahrir', false], ['Jenderal Sudirman', false],
                    ]],
                    ['Tujuan utama Peristiwa Rengasdengklok adalah …', 'Golongan muda mendesak proklamasi segera dilaksanakan terlepas dari pengaruh Jepang.', [
                        ['Mendesak proklamasi segera dilaksanakan', true], ['Menyiapkan serangan militer', false], ['Mengundurkan Soekarno', false], ['Menemui sekutu', false],
                    ]],
                    ['Badan yang bertugas menyusun Undang-Undang Dasar 1945 adalah …', 'BPUPKI (Badan Penyelidik Usaha-Usaha Persiapan Kemerdekaan Indonesia).', [
                        ['BPUPKI', true], ['PPKI', false], ['KNIP', false], ['Dewan Pertahanan', false],
                    ]],
                    ['Warna bendera Negara Kesatuan Republik Indonesia adalah …', 'Bendera Indonesia terdiri dari dua warna, merah di atas dan putih di bawah.', [
                        ['Merah dan putih', true], ['Merah dan kuning', false], ['Hijau dan putih', false], ['Biru dan putih', false],
                    ]],
                ],
            ],
            [
                'judul_kuis' => 'Dasar Algoritma dan Pemrograman',
                'deskripsi' => 'Mulai dari konsep algoritma hingga percabangan dan perulangan dalam pemrograman.',
                'kategori' => 'Informatika', 'tingkat' => 'Menengah', 'durasi_menit' => 15, 'icon' => '💻',
                'id_pengajar' => $budi->id_pengajar,
                'soal' => [
                    ['Algoritma adalah …', 'Algoritma merupakan urutan langkah logis dan sistematis untuk menyelesaikan masalah.', [
                        ['Urutan langkah sistematis untuk menyelesaikan masalah', true], ['Bahasa mesin yang hanya bisa dibaca komputer', false], ['Jenis perangkat keras komputer', false], ['Tabel penyimpanan data', false],
                    ]],
                    ['Fungsi variabel dalam pemrograman adalah …', 'Variabel digunakan untuk menyimpan nilai yang bisa diubah selama program berjalan.', [
                        ['Menyimpan data sementara', true], ['Menampilkan gambar', false], ['Menghubungkan komputer ke internet', false], ['Menghapus semua data', false],
                    ]],
                    ['Pernyataan untuk percabangan dalam PHP adalah …', 'Percabangan dasar dalam PHP menggunakan kata kunci if.', [
                        ['if', true], ['foreach', false], ['echo', false], ['function', false],
                    ]],
                    ['Perulangan yang paling tepat jika jumlah iterasi sudah diketahui adalah …', 'Loop for digunakan ketika jumlah perulangan sudah ditentukan di awal.', [
                        ['for', true], ['while', false], ['do-while', false], ['break', false],
                    ]],
                    ['Hasil dari operasi 2 + 3 × 4 adalah …', 'Perkalian didahulukan: 3 × 4 = 12, lalu 2 + 12 = 14.', [
                        ['14', true], ['20', false], ['10', false], ['24', false],
                    ]],
                ],
            ],
            [
                'judul_kuis' => 'Kenali Indonesia',
                'deskripsi' => 'Trivia geografi Nusantara: gunung, sungai, pulau, dan iklimnya.',
                'kategori' => 'Geografi', 'tingkat' => 'Dasar', 'durasi_menit' => 10, 'icon' => '🌍',
                'id_pengajar' => $siti->id_pengajar,
                'soal' => [
                    ['Gunung tertinggi di Indonesia adalah …', 'Puncak Jaya (Carstensz Pyramid) di Papua memiliki ketinggian sekitar 4.884 mdpl.', [
                        ['Puncak Jaya', true], ['Gunung Merapi', false], ['Gunung Semeru', false], ['Gunung Rinjani', false],
                    ]],
                    ['Sungai terpanjang di Pulau Jawa adalah …', 'Bengawan Solo mengalir dari Jawa Tengah hingga ke Jawa Timur.', [
                        ['Bengawan Solo', true], ['Sungai Brantas', false], ['Sungai Ciliwung', false], ['Sungai Musi', false],
                    ]],
                    ['Pulau yang terkenal sebagai habitat komodo adalah …', 'Komodo, Rinca, dan beberapa pulau kecil di Nusa Tenggara Timur menjadi habitat komodo.', [
                        ['Pulau Komodo', true], ['Pulau Bali', false], ['Pulau Sulawesi', false], ['Pulau Sumatera', false],
                    ]],
                    ['Iklim yang dominan di Indonesia adalah …', 'Indonesia berada di daerah tropis sehingga memiliki musim hujan dan kemarau.', [
                        ['Tropis', true], ['Subtropis', false], ['Tundra', false], ['Gurun', false],
                    ]],
                    ['Pulau terbesar di Indonesia adalah …', 'Sumatera adalah pulau terbesar yang sepenuhnya berada di wilayah Indonesia.', [
                        ['Sumatera', true], ['Jawa', false], ['Kalimantan', false], ['Papua', false],
                    ]],
                ],
            ],
        ];

        foreach ($daftarKuis as $data) {
            $soalData = $data['soal'];
            unset($data['soal']);

            $kuis = Kuis::firstOrCreate(['judul_kuis' => $data['judul_kuis']], $data);

            if ($kuis->soal()->exists()) {
                continue;
            }

            foreach ($soalData as $urutan => $soalDataItem) {
                [$pertanyaan, $penjelasan, $opsiData] = $soalDataItem;

                $soal = $kuis->soal()->create([
                    'pertanyaan' => $pertanyaan,
                    'penjelasan' => $penjelasan,
                    'jenis_soal' => 'PG',
                    'bobot_nilai' => 20,
                    'urutan' => $urutan + 1,
                ]);

                foreach ($opsiData as [$teks, $benar]) {
                    $soal->opsiJawaban()->create([
                        'teks_opsi' => $teks,
                        'is_benar' => $benar,
                    ]);
                }
            }
        }
    }

    private function seedPeringkat(): void
    {
        $peringkat = [
            ['Nadia Putri', 'Operasi Bilangan Bulat', 100, 5, 0],
            ['Farhan Aditya', 'Dasar Algoritma dan Pemrograman', 100, 5, 0],
            ['Alya Ramadhani', 'Sistem Peredaran Darah', 80, 4, 1],
            ['Dimas Prakoso', 'Kemerdekaan Indonesia', 80, 4, 1],
            ['Putri Maharani', 'Literasi dan Tata Bahasa', 60, 3, 2],
            ['Bagas Firmansyah', 'Geometri dan Pengukuran', 60, 3, 2],
        ];

        foreach ($peringkat as [$nama, $judulKuis, $nilai, $benar, $salah]) {
            $kuis = Kuis::where('judul_kuis', $judulKuis)->first();

            if (! $kuis) {
                continue;
            }

            HasilKuis::firstOrCreate(
                ['nama_peserta' => $nama, 'id_kuis' => $kuis->id_kuis],
                [
                    'total_nilai' => $nilai,
                    'benar_count' => $benar,
                    'salah_count' => $salah,
                    'status' => HasilKuis::STATUS_SELESAI,
                    'selesai_at' => now()->subDays(rand(1, 12)),
                ],
            );
        }
    }
}
