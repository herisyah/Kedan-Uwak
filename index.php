<?php
// --- KONFIGURASI DATA WEBSITE ---

// Nomor WhatsApp Admin
$phoneNumber = "6281234567890";

// --- LOAD DATA PRODUK DARI JSON ---
$jsonFile = 'products.json';
$products = [];

// Data Default
$defaultProducts = [
    [
        "id" => 1,
        "name" => "Kaos Medan - Horas Bah",
        "price" => "Rp 85.000",
        "category" => "T-Shirt",
        "image" => "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&q=80&w=500",
        "desc" => "Bahan Combed 30s dingin, sablon plastisol tahan lama. Desain tipografi khas Medan."
    ],
    [
        "id" => 2,
        "name" => "Kaos Ulos Modern",
        "price" => "Rp 120.000",
        "category" => "Premium",
        "image" => "https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?auto=format&fit=crop&q=80&w=500",
        "desc" => "Perpaduan motif Gorga Batak dengan style streetwear modern. Cocok untuk anak muda."
    ],
    [
        "id" => 3,
        "name" => "Kopi Sidikalang Arabica",
        "price" => "Rp 65.000",
        "category" => "Oleh-oleh",
        "image" => "https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&q=80&w=500",
        "desc" => "Kopi asli Sumatera Utara. Aroma kuat, rasa mantap. Kemasan 250gr."
    ]
];

// Cek & Load JSON
if (file_exists($jsonFile)) {
    $jsonContent = file_get_contents($jsonFile);
    $products = json_decode($jsonContent, true);
    if (empty($products)) {
        $products = $defaultProducts;
        file_put_contents($jsonFile, json_encode($defaultProducts, JSON_PRETTY_PRINT));
    }
} else {
    $products = $defaultProducts;
    file_put_contents($jsonFile, json_encode($defaultProducts, JSON_PRETTY_PRINT));
}

// Data Testimoni
$testimonials = [
    ["name" => "Budi Santoso", "role" => "Anak Johor", "text" => "Mantap kali bah barangnya! Kain adem, sablon nggak pecah. Admin pun ramah kali.", "rating" => 5],
    ["name" => "Siti Aminah", "role" => "Perantau di Jakarta", "text" => "Rindu kali sama Medan, beli kopi Sidikalang di sini rasanya pas kali. Pengiriman cepat sampai Jaksel.", "rating" => 5],
    ["name" => "Anto Surbakti", "role" => "Mahasiswa USU", "text" => "Hoodie-nya paten! Dipakai kuliah kece badai. Harga mahasiswa kualitas pejabat.", "rating" => 4],
];

// Data FAQ
$faqs = [
    ["q" => "Bisa COD gak wak?", "a" => "Bisa banget! Kita melayani COD khusus area Medan kota. Luar kota transfer dulu ya, amanah kok."],
    ["q" => "Berapa lama pengiriman?", "a" => "Untuk area Medan - Sumut 1-2 hari sampai. Luar pulau biasanya 3-4 hari tergantung ekspedisi (JNE/J&T)."],
    ["q" => "Ada toko offline-nya?", "a" => "Ada wak, mainlah ke Komplek Istana Maimun, Sukaraja, Medan Maimun, Medan City, North Sumatra 20212"],
    ["q" => "Ukuran baju standar apa?", "a" => "Kita pakai standar ukuran lokal (Asian Fit). Cek panduan ukuran di atas ya biar gak salah pilih."],
];

// Gambar Slider
$heroImages = [
    "https://images.unsplash.com/photo-1540206253676-e91d62483d73?auto=format&fit=crop&q=80&w=1920",
    "https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&q=80&w=1920",
    "https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?auto=format&fit=crop&q=80&w=1920",
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO & Open Graph -->
    <title>Kedan Uwak - Oleh-oleh & Baju Khas Medan</title>
    <meta name="description"
        content="Pusat oleh-oleh dan kaos khas Medan dengan desain paten. Kualitas premium, harga kawan sendiri. Horas!">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="logo.png">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://kedanuwak.com/">
    <meta property="og:title" content="Kedan Uwak - Gaya Paten Kebanggaan Medan">
    <meta property="og:description"
        content="Cari oleh-oleh atau kaos Medan keren? Di Kedan Uwak aja! Kualitas mall harga kawan. Klik untuk lihat katalog.">
    <meta property="og:image"
        content="https://images.unsplash.com/photo-1540206253676-e91d62483d73?auto=format&fit=crop&q=80&w=1200">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://kedanuwak.com/">
    <meta property="twitter:title" content="Kedan Uwak - Gaya Paten Kebanggaan Medan">
    <meta property="twitter:description"
        content="Cari oleh-oleh atau kaos Medan keren? Di Kedan Uwak aja! Kualitas mall harga kawan.">
    <meta property="twitter:image"
        content="https://images.unsplash.com/photo-1540206253676-e91d62483d73?auto=format&fit=crop&q=80&w=1200">

    <!-- 1. Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- 2. Custom CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- 3. Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Konfigurasi Tailwind untuk Warna Custom -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand': '#FFDB02', // Kuning Emas
                        'brand-black': '#000000',
                    },
                    animation: {
                        'bounce-slow': 'bounce 3s infinite',
                    },
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                        // Anda bisa menambahkan font serif untuk kesan klasik jika mau
                    }
                }
            }
        }
    </script>

    <style>
        /* --- MOTIF KHAS MEDAN / MELAYU --- */

        /* 1. Background Motif Songket (Gelap) */
        /* Menggunakan pola geometris CSS untuk meniru tekstur tenun */
        .bg-songket {
            background-color: #050505;
            background-image: linear-gradient(30deg, #111 12%, transparent 12.5%, transparent 87%, #111 87.5%, #111),
                linear-gradient(150deg, #111 12%, transparent 12.5%, transparent 87%, #111 87.5%, #111),
                linear-gradient(30deg, #111 12%, transparent 12.5%, transparent 87%, #111 87.5%, #111),
                linear-gradient(150deg, #111 12%, transparent 12.5%, transparent 87%, #111 87.5%, #111),
                linear-gradient(60deg, #1a1a1a 25%, transparent 25.5%, transparent 75%, #1a1a1a 75%, #1a1a1a),
                linear-gradient(60deg, #1a1a1a 25%, transparent 25.5%, transparent 75%, #1a1a1a 75%, #1a1a1a);
            background-size: 20px 35px;
            background-position: 0 0, 0 0, 10px 18px, 10px 18px, 0 0, 10px 18px;
        }

        /* 2. Motif Pucuk Rebung (Zig-Zag / Segitiga) */
        /* Digunakan sebagai border atau divider */
        .border-pucuk-rebung {
            position: relative;
        }

        .border-pucuk-rebung::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -10px;
            width: 100%;
            height: 10px;
            background-image: linear-gradient(45deg, #FFDB02 25%, transparent 25%),
                linear-gradient(-45deg, #FFDB02 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #FFDB02 75%),
                linear-gradient(-45deg, transparent 75%, #FFDB02 75%);
            background-size: 20px 20px;
            background-repeat: repeat-x;
            z-index: 10;
        }

        /* 3. Ornamen Judul (Wajik/Diamond) */
        .ornament-wajik::before,
        .ornament-wajik::after {
            content: "❖";
            color: #FFDB02;
            margin: 0 10px;
            font-size: 1.2rem;
            vertical-align: middle;
        }

        /* Teks "Bismillah" atau Greeting halus */
        .salam-melayu {
            font-family: 'Georgia', serif;
            font-style: italic;
        }
    </style>
</head>

<body class="bg-white font-sans text-black relative">

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/<?= $phoneNumber ?>" target="_blank" rel="noopener noreferrer"
        class="fixed bottom-6 right-6 z-50 bg-[#25D366] text-white p-4 rounded-full shadow-2xl hover:bg-green-600 transition transform hover:scale-110 flex items-center justify-center animate-bounce-slow"
        aria-label="Chat WhatsApp">
        <i data-lucide="message-circle" class="w-8 h-8"></i>
    </a>

    <!-- Navbar dengan Background Songket & Border Pucuk Rebung -->
    <nav class="fixed w-full z-40 bg-songket text-white shadow-lg border-b-4 border-brand">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center relative">
            <div class="flex items-center space-x-2">
                <!-- Logo -->
                <img src="./uploads/logo.png" alt="Kedan Uwak Logo" class="h-12 w-auto object-contain cursor-pointer">
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8 font-medium">
                <a href="#home"
                    class="hover:text-brand transition border-b-2 border-transparent hover:border-brand pb-1">Beranda</a>
                <a href="#about"
                    class="hover:text-brand transition border-b-2 border-transparent hover:border-brand pb-1">Tentang
                    Kami</a>
                <a href="#products"
                    class="hover:text-brand transition border-b-2 border-transparent hover:border-brand pb-1">Produk</a>
                <a href="#sizechart"
                    class="hover:text-brand transition border-b-2 border-transparent hover:border-brand pb-1">Panduan
                    Ukuran</a>
                <a href="#faq"
                    class="hover:text-brand transition border-b-2 border-transparent hover:border-brand pb-1">FAQ</a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="menuBtn" class="md:hidden text-white focus:outline-none hover:text-brand">
                <i data-lucide="menu" id="menuIcon" class="w-6 h-6"></i>
            </button>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobileMenu" class="hidden md:hidden bg-black pb-4 px-4 pt-2 space-y-3 border-t border-[#333]">
            <a href="#home" class="mobile-link block text-gray-300 hover:text-brand">Beranda</a>
            <a href="#about" class="mobile-link block text-gray-300 hover:text-brand">Tentang Kami</a>
            <a href="#products" class="mobile-link block text-gray-300 hover:text-brand">Produk</a>
            <a href="#sizechart" class="mobile-link block text-gray-300 hover:text-brand">Panduan Ukuran</a>
            <a href="#faq" class="mobile-link block text-gray-300 hover:text-brand">FAQ</a>
        </div>

        <!-- Hiasan Pucuk Rebung di bawah Navbar -->
        <div class="w-full h-2 bg-brand"
            style="clip-path: polygon(0 0, 5% 100%, 10% 0, 15% 100%, 20% 0, 25% 100%, 30% 0, 35% 100%, 40% 0, 45% 100%, 50% 0, 55% 100%, 60% 0, 65% 100%, 70% 0, 75% 100%, 80% 0, 85% 100%, 90% 0, 95% 100%, 100% 0);">
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative h-screen flex items-center justify-center pt-16 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <?php foreach ($heroImages as $index => $img): ?>
                <div class="hero-slide absolute inset-0 <?= $index === 0 ? 'active' : '' ?>">
                    <img src="<?= $img ?>" alt="Slide" class="w-full h-full object-cover filter brightness-50 grayscale">
                </div>
            <?php endforeach; ?>
            <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-black opacity-80 z-10"></div>
            <!-- Overlay Pattern Songket Halus -->
            <div
                class="absolute inset-0 z-10 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/black-scales.png')]">
            </div>
        </div>

        <div class="max-w-6xl mx-auto px-4 z-20 text-center relative w-full">
            <!-- Badge: Kuning teks Hitam -->
            <span
                class="inline-block py-1 px-4 rounded-full bg-brand text-black text-sm font-bold tracking-wide mb-4 animate-bounce border-2 border-white shadow-lg">
                HORAS! ASLI ANAK MEDAN
            </span>
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold text-white leading-tight mb-6 drop-shadow-lg">
                Gaya <span class="text-brand ornament-wajik">Paten</span><br />
                Kebanggaan Indonesia
            </h1>
            <p class="text-gray-300 text-lg md:text-xl mb-8 max-w-2xl mx-auto drop-shadow-md salam-melayu">
                "Biar kecil asal berhasil, biar sedikit asal menggigit. Temukan oleh-oleh khas Medan di sini wak!"
            </p>

            <!-- Indicators -->
            <div class="flex justify-center gap-2 mb-8">
                <?php foreach ($heroImages as $index => $img): ?>
                    <button
                        class="hero-dot w-3 h-3 rounded-full transition-all duration-300 <?= $index === 0 ? 'bg-brand w-8' : 'bg-gray-400 hover:bg-white' ?>"
                        onclick="manualSlide(<?= $index ?>)"></button>
                <?php endforeach; ?>
            </div>

            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <!-- Tombol Utama -->
                <a href="#products"
                    class="px-8 py-4 bg-brand hover:bg-[#e6c200] text-black font-bold rounded-full transition transform hover:scale-105 shadow-lg flex items-center justify-center gap-2 border-2 border-black">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    Lihat Koleksi
                </a>
                <a href="https://wa.me/<?= $phoneNumber ?>"
                    class="px-8 py-4 bg-transparent border-2 border-white hover:bg-white hover:text-black text-white font-bold rounded-full transition flex items-center justify-center gap-2">
                    <i data-lucide="message-circle" class="w-5 h-5"></i>
                    Chat Uwak
                </a>
            </div>
        </div>
    </section>

    <!-- Features / About Section -->
    <section id="about" class="py-20 bg-white relative">
        <!-- Dekorasi Sudut Khas -->
        <div class="absolute top-0 left-0 w-24 h-24 border-t-4 border-l-4 border-brand opacity-50 m-4"></div>
        <div class="absolute bottom-0 right-0 w-24 h-24 border-b-4 border-r-4 border-brand opacity-50 m-4"></div>

        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-16">
                <span class="text-gray-500 uppercase tracking-widest text-xs font-bold">Tak Kenal Maka Tak Sayang</span>
                <h2 class="text-3xl font-bold text-black mt-2 ornament-wajik">Kenapa <span class="text-brand">Kedan
                        Uwak?</span></h2>
                <div class="w-32 h-1 bg-brand mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-8 text-center">
                <!-- Feature 1 -->
                <div
                    class="p-6 bg-white rounded-xl hover:shadow-xl transition duration-300 border-2 border-gray-100 hover:border-brand group">
                    <div
                        class="w-16 h-16 bg-black text-brand rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-brand group-hover:text-black transition">
                        <i data-lucide="award" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Kualitas Paten</h3>
                    <p class="text-gray-600">Bahan kaos Cotton Combed premium dan oleh-oleh yang terjamin kualitas
                        rasanya. "Rasanya Ah.. Mantap!"</p>
                </div>
                <!-- Feature 2 -->
                <div
                    class="p-6 bg-white rounded-xl hover:shadow-xl transition duration-300 border-2 border-gray-100 hover:border-brand group">
                    <div
                        class="w-16 h-16 bg-black text-brand rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-brand group-hover:text-black transition">
                        <i data-lucide="shield-check" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Terpercaya</h3>
                    <p class="text-gray-600">PT Badjoe Indonesia Pride menjamin transaksi aman. Kami niat jualan wak,
                        bukan tipu-tipu.</p>
                </div>
                <!-- Feature 3 -->
                <div
                    class="p-6 bg-white rounded-xl hover:shadow-xl transition duration-300 border-2 border-gray-100 hover:border-brand group">
                    <div
                        class="w-16 h-16 bg-black text-brand rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-brand group-hover:text-black transition">
                        <i data-lucide="truck" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Pengiriman Cepat</h3>
                    <p class="text-gray-600">Siap kirim ke seluruh Indonesia. Dari Medan untuk Nusantara, sampai depan
                        pintu rumah kelen.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Section -->
    <section id="products" class="py-20 bg-gray-50 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 border-b-2 border-brand pb-4">
                <div class="mb-4 md:mb-0">
                    <span class="text-brand font-bold uppercase tracking-widest text-sm drop-shadow-sm"
                        style="text-shadow: 0px 0px 1px black;">Katalog Terbaru</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-black mt-2">Pilihan <span class="text-brand"
                            style="text-shadow: 1px 1px 0px black;">Terbaik</span></h2>
                </div>
                <button
                    class="text-black font-bold border-b-2 border-brand hover:text-brand transition flex items-center gap-2">
                    Lihat Semua Produk <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>

            <?php if (empty($products)): ?>
                <div class="text-center py-10">
                    <p class="text-gray-500 text-lg">Belum ada produk wak. Cek lagi nanti ya!</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php foreach ($products as $product): ?>
                        <div
                            class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition duration-300 group border border-gray-100 relative">
                            <!-- Ornamen Sudut Kecil -->
                            <div class="absolute top-0 right-0 w-8 h-8 bg-brand z-10"
                                style="clip-path: polygon(100% 0, 0 0, 100% 100%);"></div>

                            <div class="relative h-64 overflow-hidden bg-gray-200">
                                <img src="<?= htmlspecialchars($product['image']) ?>"
                                    alt="<?= htmlspecialchars($product['name']) ?>"
                                    class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                <!-- Kategori Label: Kuning teks Hitam -->
                                <div
                                    class="absolute top-4 left-4 bg-brand text-black text-xs font-bold px-3 py-1 rounded shadow">
                                    <?= htmlspecialchars($product['category']) ?>
                                </div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold mb-2 text-black"><?= htmlspecialchars($product['name']) ?></h3>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2"><?= htmlspecialchars($product['desc']) ?></p>
                                <div class="flex items-center justify-between mt-4">
                                    <span
                                        class="text-2xl font-bold text-black"><?= htmlspecialchars($product['price']) ?></span>
                                </div>
                                <?php
                                $msg = "Halo Admin Kedan Uwak! Saya mau pesan *" . $product['name'] . "*. Apakah barang ready?";
                                $waLink = "https://wa.me/" . $phoneNumber . "?text=" . urlencode($msg);
                                ?>
                                <a href="<?= $waLink ?>" target="_blank"
                                    class="w-full mt-4 bg-black text-white py-3 rounded-lg font-bold hover:bg-brand hover:text-black transition flex items-center justify-center gap-2 group-hover:shadow-lg border border-black">
                                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                                    Pesan via WhatsApp
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Size Chart Section -->
    <section id="sizechart" class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-12">
                <div class="flex items-center justify-center gap-2 mb-2">
                    <i data-lucide="ruler" class="text-brand w-6 h-6"></i>
                    <span class="text-brand font-bold uppercase tracking-widest text-sm"
                        style="text-shadow: 0px 0px 1px black;">Size Chart</span>
                </div>
                <h2 class="text-3xl font-bold text-black ornament-wajik">Panduan <span class="text-brand"
                        style="text-shadow: 1px 1px 0px black;">Ukuran</span></h2>
                <p class="text-gray-500 mt-2">Jangan sampai salah ukuran ya wak, ukur dulu biar pas di badan.</p>
            </div>

            <div class="max-w-4xl mx-auto overflow-x-auto shadow-lg rounded-xl border border-gray-200">
                <table class="w-full text-left border-collapse bg-white">
                    <thead>
                        <!-- Header Tabel Hitam dengan aksen kuning -->
                        <tr class="bg-black text-white">
                            <th class="p-4 border-b-4 border-brand">Ukuran</th>
                            <th class="p-4 border-b-4 border-brand">Lebar Dada (cm)</th>
                            <th class="p-4 border-b-4 border-brand">Panjang Badan (cm)</th>
                            <th class="p-4 border-b-4 border-brand">Estimasi BB (kg)</th>
                        </tr>
                    </thead>
                    <tbody class="text-black">
                        <tr class="hover:bg-yellow-50">
                            <td class="p-4 border-b font-bold">S</td>
                            <td class="p-4 border-b">48</td>
                            <td class="p-4 border-b">68</td>
                            <td class="p-4 border-b">45 - 55</td>
                        </tr>
                        <tr class="hover:bg-yellow-50">
                            <td class="p-4 border-b font-bold">M</td>
                            <td class="p-4 border-b">50</td>
                            <td class="p-4 border-b">70</td>
                            <td class="p-4 border-b">55 - 65</td>
                        </tr>
                        <tr class="hover:bg-yellow-50">
                            <td class="p-4 border-b font-bold">L</td>
                            <td class="p-4 border-b">52</td>
                            <td class="p-4 border-b">72</td>
                            <td class="p-4 border-b">65 - 75</td>
                        </tr>
                        <tr class="hover:bg-yellow-50">
                            <td class="p-4 border-b font-bold">XL</td>
                            <td class="p-4 border-b">54</td>
                            <td class="p-4 border-b">74</td>
                            <td class="p-4 border-b">75 - 85</td>
                        </tr>
                        <tr class="hover:bg-yellow-50">
                            <td class="p-4 border-b font-bold">XXL</td>
                            <td class="p-4 border-b">56</td>
                            <td class="p-4 border-b">76</td>
                            <td class="p-4 border-b">85 - 95</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="text-center text-sm text-gray-500 mt-4 italic">"Lebih baik kebesaran sikit daripada sesak nafas
                wak."</p>
        </div>
    </section>

    <!-- Testimonials Section: Full Black dengan Motif -->
    <section class="py-20 bg-songket text-white relative">
        <!-- Hiasan Pucuk Rebung Atas -->
        <div class="absolute top-0 left-0 w-full h-4 bg-repeat-x"
            style="background-image: linear-gradient(135deg, #FFDB02 25%, transparent 25%), linear-gradient(225deg, #FFDB02 25%, transparent 25%); background-size: 20px 20px;">
        </div>

        <div class="max-w-6xl mx-auto px-4 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-4 ornament-wajik">Apa Kata <span class="text-brand">Kedan?</span></h2>
                <div class="w-20 h-1 bg-brand mx-auto"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <?php foreach ($testimonials as $testi): ?>
                    <div
                        class="bg-[#111] border border-[#333] p-8 rounded-xl relative hover:border-brand transition group shadow-lg">
                        <div class="flex gap-1 mb-4 text-brand">
                            <?php for ($i = 0; $i < $testi['rating']; $i++): ?>
                                <i data-lucide="star" fill="currentColor" class="w-4 h-4"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="text-gray-300 mb-6 italic">"<?= $testi['text'] ?>"</p>
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 bg-brand text-black rounded-full flex items-center justify-center font-bold text-xl group-hover:scale-110 transition border-2 border-white">
                                <?= substr($testi['name'], 0, 1) ?>
                            </div>
                            <div>
                                <h4 class="font-bold text-white"><?= $testi['name'] ?></h4>
                                <span class="text-sm text-gray-400"><?= $testi['role'] ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-12">
                <div class="flex items-center justify-center gap-2 mb-2">
                    <i data-lucide="help-circle" class="text-brand w-6 h-6"></i>
                    <span class="text-brand font-bold uppercase tracking-widest text-sm"
                        style="text-shadow: 0px 0px 1px black;">FAQ</span>
                </div>
                <h2 class="text-3xl font-bold text-black ornament-wajik">Pertanyaan <span class="text-brand"
                        style="text-shadow: 1px 1px 0px black;">Umum</span></h2>
            </div>

            <div class="max-w-3xl mx-auto space-y-4">
                <?php foreach ($faqs as $index => $faq): ?>
                    <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200">
                        <button
                            class="w-full flex justify-between items-center p-6 text-left focus:outline-none hover:bg-gray-50 transition"
                            onclick="toggleFaq(<?= $index ?>)">
                            <span class="font-bold text-lg text-black"><?= $faq['q'] ?></span>
                            <i data-lucide="chevron-down" id="faq-icon-<?= $index ?>"
                                class="faq-icon text-gray-400 w-5 h-5"></i>
                        </button>
                        <div id="faq-answer-<?= $index ?>" class="faq-answer px-6 bg-gray-50 text-gray-700">
                            <?= $faq['a'] ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Promo Banner: Background Pucuk Rebung Style -->
    <section class="py-16 bg-brand relative overflow-hidden">
        <!-- Pattern Overlay -->
        <div class="absolute inset-0 opacity-10"
            style="background-image: repeating-linear-gradient(45deg, #000 0, #000 1px, transparent 0, transparent 50%); background-size: 20px 20px;">
        </div>

        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-white opacity-20 rounded-full"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-black opacity-10 rounded-full"></div>

        <div class="max-w-6xl mx-auto px-4 relative z-10 text-center text-black">
            <h2 class="text-3xl md:text-5xl font-extrabold mb-6">Mau Bikin Kaos Komunitas?</h2>
            <p class="text-xl font-medium mb-8 max-w-2xl mx-auto">
                Kedan Uwak juga melayani pembuatan kaos custom untuk komunitas, kantor, atau event.
                Desain bebas, harga damai!
            </p>
            <?php
            $msgCustom = "Halo Admin, saya mau konsultasi pembuatan kaos custom komunitas.";
            $waLinkCustom = "https://wa.me/" . $phoneNumber . "?text=" . urlencode($msgCustom);
            ?>
            <!-- Tombol Hitam Teks Putih -->
            <a href="<?= $waLinkCustom ?>" target="_blank"
                class="px-8 py-4 bg-black text-white font-bold rounded-full hover:bg-white hover:text-black hover:border-black border-2 border-transparent transition shadow-lg inline-block">
                Konsultasi Gratis
            </a>
        </div>
    </section>

    <!-- Footer dengan Motif Songket -->
    <footer id="contact" class="bg-songket text-white pt-16 pb-8 border-t-4 border-brand">
        <div class="max-w-6xl mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-2 mb-6">
                        <img src="./uploads/logo.png" alt="Kedan Uwak Logo" class="h-10 w-auto object-contain">
                        <span class="text-2xl font-bold">KEDAN<span class="text-brand">UWAK</span></span>
                    </div>
                    <p class="text-gray-400 mb-6 max-w-sm">
                        PT Badjoe Indonesia Pride. Platform belanja oleh-oleh dan fashion khas Medan yang mengutamakan
                        kualitas dan kearifan lokal. <br><br>
                        <em>"Jangan lupa singgah wak!"</em>
                    </p>
                    <div class="flex space-x-4 mb-6">
                        <a href="https://web.facebook.com/moe.alfarisi?locale=id_ID" aria-label="Facebook"
                            class="w-10 h-10 rounded-full bg-[#111] border border-[#333] flex items-center justify-center hover:bg-brand hover:text-black transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="https://www.tiktok.com/@kedan.uwak" aria-label="TikTok"
                            class="w-10 h-10 rounded-full bg-[#111] border border-[#333] flex items-center justify-center hover:bg-brand hover:text-black transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z" />
                            </svg>
                        </a>
                        <a href="https://www.instagram.com/kedan.uwak/" aria-label="Instagram"
                            class="w-10 h-10 rounded-full bg-[#111] border border-[#333] flex items-center justify-center hover:bg-brand hover:text-black transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>

                    <!-- Google Maps Embed & Tambahan Gambar -->
                    <div class="flex flex-col sm:flex-row gap-4 items-start">
                        <div class="rounded-lg overflow-hidden h-48 w-full max-w-sm border-2 border-brand shrink-0">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.0535600916014!2d98.67964824350663!3d3.575160587142471!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x303130498120d459%3A0xc80f094654f157e4!2sIstana%20Maimun%2C%20A%20U%20R%2C%20Kec.%20Medan%20Maimun%2C%20Kota%20Medan%2C%20Sumatera%20Utara%2020212!5e0!3m2!1sen!2sid!4v1777262987906!5m2!1sen!2sid"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                            </iframe>
                        </div>

                        <!-- 3 Gambar PNG Tambahan -->
                        <div
                            class="flex flex-row sm:flex-col gap-4 justify-center sm:justify-between h-full sm:h-48 mt-4 sm:mt-0">
                            <img src="./uploads/wonderfulindonesia.png" alt="Wonderful Indonesia"
                                class="h-12 sm:h-14 w-auto max-w-[140px] object-contain hover:scale-110 transition-transform duration-300 cursor-pointer">
                            <img src="./uploads/becakap.png" alt="Becakap"
                                class="h-12 sm:h-14 w-auto max-w-[140px] object-contain hover:scale-110 transition-transform duration-300 cursor-pointer">
                            <img src="./uploads/buktimedan.png" alt="Bukti Medan"
                                class="h-12 sm:h-14 w-auto max-w-[140px] object-contain hover:scale-110 transition-transform duration-300 cursor-pointer">
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="text-lg font-bold mb-6 border-b-2 border-brand inline-block pb-2">Navigasi</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="#home" class="hover:text-brand transition flex items-center gap-2"><i
                                    data-lucide="chevron-right" class="w-3 h-3 text-brand"></i> Beranda</a></li>
                        <li><a href="#products" class="hover:text-brand transition flex items-center gap-2"><i
                                    data-lucide="chevron-right" class="w-3 h-3 text-brand"></i> Katalog Produk</a></li>
                        <li><a href="#sizechart" class="hover:text-brand transition flex items-center gap-2"><i
                                    data-lucide="chevron-right" class="w-3 h-3 text-brand"></i> Panduan Ukuran</a></li>
                        <li><a href="#about" class="hover:text-brand transition flex items-center gap-2"><i
                                    data-lucide="chevron-right" class="w-3 h-3 text-brand"></i> Tentang Kami</a></li>
                        <li><a href="#faq" class="hover:text-brand transition flex items-center gap-2"><i
                                    data-lucide="chevron-right" class="w-3 h-3 text-brand"></i> FAQ</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-bold mb-6 border-b-2 border-brand inline-block pb-2">Hubungi Kami</h4>
                    <ul class="space-y-4 text-gray-400">
                        <li class="flex items-start space-x-3">
                            <i data-lucide="map-pin" class="text-brand mt-1 shrink-0 w-5 h-5"></i>
                            <span>Komplek Istana Maimun, Sukaraja, Medan Maimun, Medan City, North Sumatra 20212</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i data-lucide="message-circle" class="text-brand shrink-0 w-5 h-5"></i>
                            <span>+62 822 9999 8683</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-[#333] pt-8 text-center text-gray-500 text-sm">
                <p>&copy; <?= date("Y") ?> PT Badjoe Indonesia Pride. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        // Initialize Icons
        lucide.createIcons();

        // --- Mobile Menu Logic ---
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileLinks = document.querySelectorAll('.mobile-link');
        let isMenuOpen = false;

        menuBtn.addEventListener('click', () => {
            isMenuOpen = !isMenuOpen;
            if (isMenuOpen) {
                mobileMenu.classList.remove('hidden');
                menuBtn.innerHTML = '<i data-lucide="x" class="w-6 h-6"></i>';
            } else {
                mobileMenu.classList.add('hidden');
                menuBtn.innerHTML = '<i data-lucide="menu" class="w-6 h-6"></i>';
            }
            lucide.createIcons();
        });

        // Close menu when link clicked
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                isMenuOpen = false;
                mobileMenu.classList.add('hidden');
                menuBtn.innerHTML = '<i data-lucide="menu" class="w-6 h-6"></i>';
                lucide.createIcons();
            });
        });


        // --- Slider Logic ---
        let currentSlide = 0;
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');
        const totalSlides = slides.length;

        function showSlide(index) {
            // Update Slides
            slides.forEach(slide => slide.classList.remove('active'));
            slides[index].classList.add('active');

            // Update Dots
            dots.forEach(dot => {
                dot.classList.remove('bg-brand', 'w-8');
                dot.classList.add('bg-gray-400', 'hover:bg-white');
            });
            dots[index].classList.remove('bg-gray-400', 'hover:bg-white');
            dots[index].classList.add('bg-brand', 'w-8');
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }

        function manualSlide(index) {
            currentSlide = index;
            showSlide(currentSlide);
            // Reset interval to avoid jump
            clearInterval(slideInterval);
            slideInterval = setInterval(nextSlide, 5000);
        }

        // Auto play
        let slideInterval = setInterval(nextSlide, 5000);


        // --- FAQ Logic ---
        function toggleFaq(index) {
            const answer = document.getElementById(`faq-answer-${index}`);
            const icon = document.getElementById(`faq-icon-${index}`);

            // Check if currently open
            const isOpen = answer.classList.contains('open');

            // Close all first (Accordion style)
            document.querySelectorAll('.faq-answer').forEach(el => el.classList.remove('open'));
            document.querySelectorAll('.faq-icon').forEach(el => {
                el.classList.remove('rotate');
                el.classList.remove('text-red-600'); // Jika icon masih merah di CSS, bisa diupdate di CSS atau di sini. 
                // Di sini kita biarkan, CSS sudah menghandle rotasi. Warna merah di CSS harus diganti jika ada.
                // Tapi kita pakai icon lucide, warna bisa diatur via class.
                el.classList.remove('text-brand');
            });

            // If it wasn't open, open it now
            if (!isOpen) {
                answer.classList.add('open');
                icon.classList.add('rotate');
                icon.classList.add('text-brand');
            }
        }
    </script>
</body>

</html>