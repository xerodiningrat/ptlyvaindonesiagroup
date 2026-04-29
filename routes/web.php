<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/legalitas', function () {
    return view('legalitas');
})->name('legalitas');

Route::get('/kemitraan', function () {
    return view('kemitraan');
})->name('kemitraan');

Route::get('/artikel/{slug}', function (string $slug) {
    $articles = [
        'apa-itu-pt-lyva-indonesia-group' => [
            'slug' => 'apa-itu-pt-lyva-indonesia-group',
            'title' => 'Apa Itu PT LYVA INDONESIA GROUP?',
            'description' => 'Profil singkat PT LYVA INDONESIA GROUP sebagai perusahaan induk digital yang mengembangkan layanan transaksi, reseller, merchant API, komunitas, dan perdagangan produk digital.',
            'content' => '
                <h2>Profil Perusahaan</h2>
                <p>PT LYVA INDONESIA GROUP adalah perusahaan induk berbasis digital yang menaungi pengembangan brand LYVA Indonesia. Fokus utama perusahaan berada pada ekosistem transaksi produk digital, jaringan reseller, integrasi merchant, dan perdagangan digital.</p>
                <h2>Legalitas dan Identitas</h2>
                <p>PT LYVA INDONESIA GROUP resmi berdiri pada 28 April 2026 dengan nomor AHU-A0849697.AH.01.30.TAHUN 2026. Identitas ini menjadi fondasi legal untuk mengembangkan layanan dan unit usaha LYVA secara lebih profesional.</p>
                <h2>Lini Usaha</h2>
                <ul>
                    <li>LYVA Indonesia sebagai platform dan operasional layanan digital.</li>
                    <li>LYVA Community sebagai jaringan komunitas, reseller, dan mitra.</li>
                    <li>LYVA Store sebagai unit commerce dan distribusi produk digital.</li>
                </ul>
                <h2>Fokus Pengembangan</h2>
                <p>LYVA mengembangkan layanan top up game, voucher digital, saldo layanan, API merchant, monitoring transaksi, dan program reseller. Setiap layanan dikembangkan dengan perhatian pada kemudahan penggunaan, pencatatan transaksi, dan keberlanjutan margin bisnis.</p>
            ',
        ],
        'ekosistem-bisnis-digital-lyva-indonesia' => [
            'slug' => 'ekosistem-bisnis-digital-lyva-indonesia',
            'title' => 'Ekosistem Bisnis Digital LYVA Indonesia',
            'description' => 'Penjelasan ekosistem LYVA Indonesia yang menghubungkan pengguna, reseller, merchant, produk digital, dan komunitas dalam satu rantai nilai.',
            'content' => '
                <h2>Ekosistem yang Saling Terhubung</h2>
                <p>LYVA Indonesia membangun ekosistem bisnis digital yang menghubungkan pengguna akhir, reseller, merchant, komunitas, dan penyedia produk digital. Model ini membantu setiap pihak mendapatkan peran yang jelas dalam proses distribusi dan transaksi.</p>
                <h2>Peran Reseller dan Merchant</h2>
                <p>Reseller dapat memanfaatkan katalog layanan digital untuk menjual produk ke pelanggan, sementara merchant dapat menggunakan integrasi API dan dashboard untuk mengelola order secara lebih terstruktur.</p>
                <h2>Produk Digital</h2>
                <ul>
                    <li>Top up game dan voucher digital.</li>
                    <li>Saldo layanan dan program cashback.</li>
                    <li>Monitoring status pesanan dan bantuan transaksi.</li>
                    <li>Dokumentasi API untuk integrasi merchant.</li>
                </ul>
                <h2>Tujuan Bisnis</h2>
                <p>Tujuan utama LYVA adalah menghadirkan layanan digital yang mudah dipakai, kompetitif, dan memiliki proses operasional yang transparan bagi pengguna maupun mitra.</p>
            ',
        ],
        'cara-menjadi-reseller-produk-digital-lyva' => [
            'slug' => 'cara-menjadi-reseller-produk-digital-lyva',
            'title' => 'Cara Menjadi Reseller Produk Digital Bersama LYVA',
            'description' => 'Panduan awal untuk memahami peluang reseller produk digital bersama LYVA Indonesia, termasuk produk, saldo, API, dan dukungan komunitas.',
            'content' => '
                <h2>Peluang Reseller Digital</h2>
                <p>Reseller produk digital dapat menjual layanan seperti top up game, voucher digital, dan produk digital lain kepada pelanggan. LYVA mengembangkan sistem yang memudahkan reseller memahami katalog, harga, status transaksi, dan saldo operasional.</p>
                <h2>Yang Dibutuhkan Reseller</h2>
                <ul>
                    <li>Akun LYVA yang aktif.</li>
                    <li>Saldo operasional untuk melakukan transaksi.</li>
                    <li>Pemahaman produk dan target pelanggan.</li>
                    <li>Akses komunitas atau dukungan pelanggan jika terjadi kendala transaksi.</li>
                </ul>
                <h2>Dukungan LYVA</h2>
                <p>LYVA menyediakan dashboard, dokumentasi API, monitoring pesanan, dan informasi produk untuk membantu reseller bekerja lebih rapi. Pengembangan reseller dilakukan bertahap agar kualitas layanan tetap terjaga.</p>
            ',
        ],
        'api-produk-digital-untuk-reseller' => [
            'slug' => 'api-produk-digital-untuk-reseller',
            'title' => 'API Produk Digital untuk Reseller dan Merchant',
            'description' => 'Panduan konsep API produk digital LYVA Indonesia untuk reseller, merchant, dan platform yang ingin mengelola transaksi top up, voucher, saldo, dan status pesanan secara terstruktur.',
            'content' => '
                <h2>Mengapa API Penting untuk Produk Digital?</h2>
                <p>API produk digital membantu reseller dan merchant menghubungkan sistem internal mereka dengan katalog layanan digital. Dengan integrasi yang rapi, transaksi dapat dicatat, dipantau, dan diproses dengan alur yang lebih konsisten.</p>
                <h2>Fungsi Utama API LYVA</h2>
                <ul>
                    <li>Mengambil daftar produk digital dan harga yang tersedia.</li>
                    <li>Membuat pesanan top up game, voucher digital, dan layanan terkait.</li>
                    <li>Memantau status transaksi secara real-time atau berkala.</li>
                    <li>Mengelola saldo operasional merchant dan reseller.</li>
                    <li>Menghubungkan notifikasi status melalui callback atau webhook.</li>
                </ul>
                <h2>Siapa yang Cocok Menggunakan API?</h2>
                <p>API cocok untuk pemilik website top up, aplikasi komunitas, panel reseller, toko digital, dan merchant yang ingin menjalankan transaksi dengan proses yang lebih otomatis. LYVA mengembangkan integrasi secara bertahap agar kualitas layanan dan kontrol risiko tetap terjaga.</p>
                <h2>Prinsip Operasional</h2>
                <p>Dalam pengembangan API, LYVA menekankan validasi data, pencatatan transaksi, stabilitas layanan, dan perlindungan margin bisnis. Setiap integrasi idealnya diuji sebelum digunakan dalam volume transaksi yang lebih besar.</p>
            ',
        ],
        'bisnis-top-up-game-dan-voucher-digital' => [
            'slug' => 'bisnis-top-up-game-dan-voucher-digital',
            'title' => 'Bisnis Top Up Game dan Voucher Digital di Indonesia',
            'description' => 'Gambaran peluang bisnis top up game dan voucher digital di Indonesia, termasuk peran reseller, platform transaksi, katalog produk, cashback, saldo, dan layanan pelanggan.',
            'content' => '
                <h2>Pasar Produk Digital yang Terus Tumbuh</h2>
                <p>Top up game, voucher digital, dan saldo layanan menjadi kebutuhan harian banyak pengguna digital di Indonesia. Pertumbuhan komunitas game, konten kreator, dan transaksi online membuka peluang bagi platform yang mampu menyediakan layanan cepat, jelas, dan mudah dipakai.</p>
                <h2>Komponen Utama Bisnis Top Up</h2>
                <ul>
                    <li>Katalog produk yang relevan dengan kebutuhan pengguna.</li>
                    <li>Harga yang kompetitif tanpa mengorbankan margin operasional.</li>
                    <li>Sistem pembayaran dan saldo yang mudah dipantau.</li>
                    <li>Riwayat pesanan, status transaksi, dan bantuan pelanggan.</li>
                    <li>Program loyalitas seperti cashback koin yang tetap dihitung secara sehat.</li>
                </ul>
                <h2>Peran LYVA Indonesia</h2>
                <p>LYVA Indonesia mengembangkan ekosistem yang menggabungkan transaksi produk digital, monitoring pesanan, saldo, cashback koin, reseller, dan dokumentasi API. Tujuannya bukan hanya menjual produk, tetapi membangun sistem transaksi yang bisa dipercaya oleh pengguna dan mitra.</p>
                <h2>Strategi Berkelanjutan</h2>
                <p>Model bisnis produk digital perlu menjaga keseimbangan antara promo, diskon, cashback, biaya pembayaran, dan margin usaha. Karena itu, setiap program insentif harus dihitung agar tetap menarik bagi pengguna tanpa membuat perusahaan rugi.</p>
            ',
        ],
        'apa-itu-holding-digital' => [
            'slug' => 'apa-itu-holding-digital',
            'title' => 'Apa Itu Holding Digital dan Mengapa Penting?',
            'description' => 'Penjelasan sederhana tentang holding digital, perannya dalam mengelola beberapa lini bisnis, dan bagaimana PT LYVA INDONESIA GROUP membangun struktur brand LYVA Indonesia.',
            'content' => '
                <h2>Pengertian Holding Digital</h2>
                <p>Holding digital adalah perusahaan induk yang mengelola beberapa lini usaha berbasis teknologi, produk digital, komunitas, atau perdagangan online. Struktur ini membantu perusahaan mengatur strategi, identitas brand, operasional, dan pengembangan bisnis dalam satu arah yang sama.</p>
                <h2>Manfaat Struktur Holding</h2>
                <ul>
                    <li>Memisahkan fungsi bisnis agar lebih mudah dikelola.</li>
                    <li>Membuat arah brand lebih jelas untuk pengguna dan mitra.</li>
                    <li>Membantu pengembangan produk, komunitas, dan commerce secara terukur.</li>
                    <li>Memudahkan komunikasi legal, kemitraan, dan tata kelola perusahaan.</li>
                </ul>
                <h2>Contoh Struktur di LYVA</h2>
                <p>PT LYVA INDONESIA GROUP menaungi brand dan unit bisnis seperti LYVA Indonesia, LYVA Community, dan LYVA Store. Masing-masing memiliki fokus yang berbeda, tetapi tetap berada dalam ekosistem digital yang sama.</p>
                <h2>Arah Pengembangan</h2>
                <p>Dengan struktur holding, LYVA dapat membangun fondasi legal, sistem transaksi, jaringan reseller, katalog produk digital, dan kemitraan secara lebih rapi. Pendekatan ini membantu perusahaan berkembang bertahap tanpa kehilangan fokus operasional.</p>
            ',
        ],
    ];

    abort_unless(isset($articles[$slug]), 404);

    return view('article', [
        'article' => $articles[$slug],
    ]);
});
