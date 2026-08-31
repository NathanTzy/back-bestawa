<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bestawa</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('frontend/asset/main.js') }}"></script>

    <!-- Favicon (Logo Tab Browser) -->
    <link rel="icon" type="image/png" href="{{ asset('frontend/asset/img/logo.png') }}">
</head>

<body class="overflow-hidden font-sans antialiased text-white bg-white">

    <!-- PROGRESS BAR OVERLAY -->
    <div class="fixed top-0 left-0 z-50 w-full h-1 bg-slate-800">
        <div id="progress-bar" class="w-0 h-full transition-all duration-500 ease-out bg-green-600"></div>
    </div>


    <!-- CONTAINER UTAMA (Tempat Scroll Snap) -->
    <main class="overflow-y-scroll h-dvh snap-y snap-mandatory scroll-smooth">

        <!-- SECTION 1 (jumbo) -->
        <section id="section1"
            class="h-dvh w-full snap-start flex flex-col justify-center px-8 sm:px-16 lg:px-24 relative border-b border-slate-800/50 bg-cover  bg-center bg-no-repeat bg-[url('{{ asset('frontend/asset/img/image.png') }}')]">

            <!-- DARK OVERLAY -->
            <div class="absolute inset-0 bg-gray-500/30 backdrop-blur-[2px]"></div>

            <!-- KONTEN UTAMA (RATA KIRI PENUH) -->
            <div class="relative z-10 max-w-3xl text-left">

                <!-- 0. PLACEHOLDER LOGO (Di atas Judul) -->
                <div class="mb-6 sm:mb-8">
                    <img src="{{ asset('frontend/asset/img/logo.png') }}" alt="Logo"
                        class="h-[120px] sm:h-[150px] w-auto object-contain rounded-xl">
                </div>

                <!-- 1. JUDUL GEDE -->
                <h1 class="mb-6 text-5xl font-extrabold leading-tight tracking-tight text-white sm:text-7xl">
                    Judul Utama Yang Gede Banget Di Sini
                </h1>

                <!-- 2. PENJELASAN -->
                <p class="max-w-2xl mb-10 text-base leading-relaxed text-white sm:text-lg">
                    Ini penjelasan dengan ukuran teks normal. Tempat buat nulis deskripsi singkat, tagline, atau pembuka
                    sebelum
                    user lanjut scroll ke section berikutnya.
                </p>

                <!-- 3. DUA TOMBOL -->
                <div class="flex flex-col items-stretch justify-start gap-4 sm:flex-row sm:items-center">
                    <!-- TOMBOL UTAMA (Buka Modal) -->
                    <button onclick="openCheckoutModal()"
                        class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white font-bold px-8 py-3.5 rounded-xl transition-all shadow-lg shadow-green-900/30 text-center flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                        Pesan sekarang <span class="text-xl">🛍️</span>
                    </button>

                    <!-- MODAL POP-UP E-COMMERCE -->
                    <div id="checkoutModal"
                        class="fixed inset-0 z-50 flex items-center justify-center p-4 transition-all duration-300 opacity-0 pointer-events-none bg-black/70 backdrop-blur-sm">

                        <!-- KOTAK MODAL -->
                        <div id="modalBox"
                            class="relative w-full max-w-md p-6 overflow-hidden transition-all duration-300 transform scale-95 border shadow-2xl bg-green-950 border-green-700/80 rounded-3xl">

                            <!-- PATTERN BATIK OVERLAY -->
                            <div
                                class="absolute inset-0 z-0 pointer-events-none opacity-15 bg-repeat bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2264%22%20height%3D%2264%22%20viewBox%3D%220%200%2064%2064%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20stroke%3D%22%23ffffff%22%20stroke-width%3D%221.5%22%3E%3Crect%20x%3D%2216%22%20y%3D%2216%22%20width%3D%2232%22%20height%3D%2232%22%20transform%3D%22rotate(45%2032%2032)%22%2F%3E%3Ccircle%20cx%3D%2232%22%20cy%3D%2232%22%20r%3D%228%22%2F%3E%3Cpath%20d%3D%22M32%200v16M32%2048v16M0%2032h16M48%2032h16%22%2F%3E%3C%2Fg%3E%3C%2Fsvg%3E')]">
                            </div>

                            <!-- TOMBOL CLOSE -->
                            <button onclick="closeCheckoutModal()"
                                class="absolute z-20 flex items-center justify-center w-8 h-8 text-green-200 transition-colors rounded-full top-4 right-4 bg-green-900/80 hover:text-white hover:bg-green-800">
                                ✕
                            </button>

                            <!-- HEADER MODAL -->
                            <div class="relative z-10 mb-6 text-center">
                                <h3 class="text-2xl font-bold text-white">Beli Produk Resmi 🛒</h3>
                                <p class="mt-1 text-xs text-green-200/70">Pilih platform e-commerce favorit Anda untuk
                                    pemesanan aman.
                                </p>
                            </div>

                            <!-- LIST E-COMMERCE -->
                            <div class="relative z-10 space-y-3">

                                @forelse($linkEcoms as $item)
                                    @php
                                        // Normalisasi nama platform ke huruf kecil
                                        $platform = strtolower($item->nama ?? '');

                                        // Logika Penentuan Warna berdasarkan Platform
                                        if (str_contains($platform, 'shopee')) {
                                            $hoverBg = 'hover:bg-orange-500 hover:border-orange-400';
                                            $iconColor = 'text-orange-500';
                                            $btnHover = 'group-hover:text-orange-600';
                                            $emoji = '🧡';
                                        } elseif (
                                            str_contains($platform, 'tokopedia') ||
                                            str_contains($platform, 'tokped')
                                        ) {
                                            $hoverBg = 'hover:bg-emerald-600 hover:border-emerald-400';
                                            $iconColor = 'text-emerald-600';
                                            $btnHover = 'group-hover:text-emerald-600';
                                            $emoji = '💚';
                                        } elseif (str_contains($platform, 'tiktok')) {
                                            $hoverBg = 'hover:bg-slate-900 hover:border-slate-500';
                                            $iconColor = 'text-slate-900';
                                            $btnHover = 'group-hover:text-slate-900';
                                            $emoji = '🖤';
                                        } elseif (
                                            str_contains($platform, 'whatsapp') ||
                                            str_contains($platform, 'wa')
                                        ) {
                                            $hoverBg = 'hover:bg-green-600 hover:border-green-400';
                                            $iconColor = 'text-green-600';
                                            $btnHover = 'group-hover:text-green-700';
                                            $emoji = '💬';
                                        } else {
                                            // Else: Warna Biru (Indigo)
                                            $hoverBg = 'hover:bg-indigo-600 hover:border-indigo-400';
                                            $iconColor = 'text-indigo-600';
                                            $btnHover = 'group-hover:text-indigo-600';
                                            $emoji = '💙';
                                        }
                                    @endphp

                                    <a href="{{ $item->url ?? $item->link }}" target="_blank" rel="noopener noreferrer"
                                        class="flex items-center justify-between p-3.5 bg-green-900/80 border border-green-700/60 rounded-2xl {{ $hoverBg }} text-white transition-all duration-300 group shadow-md">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="flex items-center justify-center w-10 h-10 text-lg font-bold bg-white shadow rounded-xl {{ $iconColor }}">
                                                {{ $emoji }}
                                            </div>
                                            <div class="text-left">
                                                <p class="text-sm font-bold">{{ $item->nama_platform ?? $item->nama }}
                                                </p>
                                                @if (!empty($item->keterangan ?? $item->deskripsi))
                                                    <p class="text-[10px] text-green-200/70 group-hover:text-white/80">
                                                        {{ $item->keterangan ?? $item->deskripsi }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                        <span
                                            class="text-xs font-semibold px-2.5 py-1 bg-white/10 rounded-lg group-hover:bg-white {{ $btnHover }} transition-colors">
                                            Beli ➔
                                        </span>
                                    </a>
                                @empty
                                    <!-- TAMPILAN JIKA BELUM ADA LINK -->
                                    <div
                                        class="p-4 text-center text-xs text-green-200/70 border border-green-700/50 rounded-2xl bg-green-950/40">
                                        Belum ada link e-commerce yang tersedia.
                                    </div>
                                @endforelse

                            </div>

                        </div>
                    </div>


                    <!-- TOMBOL DAFTAR DROPSHIPPER -->
                    <button onclick="openModal()"
                        class="w-full sm:w-auto border-2 border-green-600 text-white hover:bg-green-600 hover:text-white font-bold px-8 py-3.5 rounded-xl transition-all shadow-lg shadow-green-900/30 text-center flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                        Daftar Dropshipper <span class="text-xl">📦</span>
                    </button>


                    <!-- MODAL POP-UP INSTRUKSI (DENGAN ANIMASI SMOOTH TRANSITION) -->
                    <div id="dropshipModal"
                        class="fixed inset-0 z-50 flex items-center justify-center p-4 transition-all duration-300 opacity-0 pointer-events-none bg-black/70 backdrop-blur-sm">

                        <!-- KARTU POP-UP -->
                        <div id="dropshipModalBox"
                            class="relative w-full max-w-lg overflow-hidden transition-all duration-300 transform scale-95 bg-green-900 border border-green-800 shadow-2xl rounded-2xl">

                            <!-- TOMBOL CLOSE (X) -->
                            <button onclick="closeModal()"
                                class="absolute z-10 flex items-center justify-center w-8 h-8 text-white transition-colors rounded-full top-3 right-3 bg-black/50 hover:bg-red-600">
                                ✕
                            </button>

                            <!-- GAMBAR HEADING -->
                            <div class="relative w-full oveflow-hidden h-35">
                                <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80"
                                    alt="Dropship Header" class="object-cover w-full h-full">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-green-900 via-green-900/40 to-transparent">
                                </div>
                                <h3 class="absolute text-xl font-bold text-white left-6">Instruksi Pendaftaran
                                    Dropshipper</h3>
                            </div>

                            <!-- ISI INSTRUKSI -->
                            <div class="p-6 space-y-6 overflow-y-auto text-left">
                                <p class="pt-3 text-xs text-slate-300 sm:text-sm">
                                    Ikuti langkah-langkah sederhana di bawah ini untuk menjadi mitra dropshipper resmi
                                    kami:
                                </p>

                                <ol class="space-y-2 text-xs list-decimal list-inside sm:text-sm text-slate-300">
                                    <li>Isi formulir pendaftaran melalui tombol pendaftaran di bawah.</li>
                                    <li>Unggah identitas diri (KTP/SIM) untuk verifikasi akun mitra.</li>
                                    <li>Tunggu proses verifikasi tim kami (maksimal 1x24 jam).</li>
                                    <li>Setelah disetujui, Anda akan mendapatkan akses ke katalog harga khusus
                                        dropshipper.</li>
                                </ol>

                                <!-- TOMBOL AKSI -->
                                <div class="flex flex-col gap-3 pt-4 sm:flex-row">
                                    <a href="https://wa.me/" target="_blank"
                                        class="w-full py-3 text-sm font-bold text-center transition-all text-slate-950 bg-emerald-500 rounded-xl hover:bg-emerald-400 active:scale-95">
                                        Lanjut ke Formulir 🚀
                                    </a>
                                    <button onclick="closeModal()"
                                        class="w-full py-3 text-sm font-bold text-center transition-all bg-red-800 text-slate-300 rounded-xl hover:bg-red-700 active:scale-95">
                                        Tutup
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>



                </div>

            </div>

        </section>

        <!-- SECTION 2 (Medium-Large Balanced Responsive Layout) -->
        <section id="section2"
            class="relative flex flex-col items-center justify-center w-full h-auto px-4 py-12 overflow-hidden bg-green-800 border-b min-h-dvh snap-start sm:px-8 border-emerald-900/50">

            <!-- WAVY / FLUID LINES -->
            <div
                class="absolute inset-0 z-0 pointer-events-none opacity-10 bg-[repeating-radial-gradient(circle_at_0_0,transparent_0,#ffffff_1px,transparent_2px,transparent_20px)]">
            </div>
            <div
                class="absolute rounded-full pointer-events-none bottom-10 right-10 w-96 h-96 bg-emerald-500/20 blur-3xl">
            </div>

            <!-- HEADER SECTION -->
            <div class="relative z-10 max-w-2xl mb-8 text-center sm:mb-10">
                <span
                    class="inline-block px-3.5 py-1 mb-2 text-xs font-semibold tracking-wider text-emerald-300 uppercase bg-emerald-950/80 border border-emerald-500/30 rounded-full">
                    Keunggulan Alami
                </span>
                <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">
                    Manfaat Susu Kambing
                </h2>
                <p class="mt-2 text-xs leading-relaxed sm:text-sm text-green-100/80">
                    Kebaikan nutrisi murni alami yang diformulasikan untuk menjaga kesehatan keluarga Anda.
                </p>
            </div>

            <!-- MAIN CONTAINER (BALANCED MAX-W-6XL) -->
            <div class="relative z-10 grid items-stretch w-full max-w-6xl grid-cols-1 gap-5 lg:grid-cols-12 lg:gap-6">

                <!-- CONTAINER KIRI: GAMBAR SUSU (BORDER RADIUS KANAN ATAS & KIRI BAWAH) -->
                <div
                    class="lg:col-span-5 relative min-h-[350px] sm:min-h-[420px] lg:min-h-[500px] overflow-hidden border border-emerald-500/30 shadow-2xl rounded-tr-3xl rounded-bl-3xl sm:rounded-tr-[3.5rem] sm:rounded-bl-[3.5rem] rounded-tl-none rounded-br-none group">
                    <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=800&q=80"
                        alt="Susu Kambing Murni"
                        class="absolute inset-0 object-cover w-full h-full transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-green-950/95 via-green-950/30 to-transparent">
                    </div>

                    <div class="absolute bottom-0 left-0 right-0 p-6 text-left sm:p-8">
                        <span
                            class="inline-block px-3 py-0.5 mb-2.5 text-xs font-bold tracking-wider text-emerald-950 uppercase bg-emerald-400 rounded-md shadow-sm">
                            100% Murni
                        </span>
                        <h3 class="text-xl font-bold text-white sm:text-2xl">Nutrisi Kaya & Alami</h3>
                        <p class="text-xs sm:text-sm text-emerald-100/80 mt-1.5 leading-relaxed">
                            Diproses secara higienis untuk mempertahankan kebaikan nutrisi terbaik bagi tubuh.
                        </p>
                    </div>
                </div>

                <!-- CONTAINER KANAN: 4 KOTAK TEKS PAS -->
                <div class="grid grid-cols-1 gap-4 lg:col-span-7 sm:grid-cols-2 sm:gap-5">

                    <!-- KOTAK 1: PENCERNAAN -->
                    <div
                        class="relative flex flex-col justify-between p-5 text-left transition-all duration-300 border group bg-green-950/60 backdrop-blur-md border-white/15 rounded-2xl sm:p-6 hover:-translate-y-1 hover:border-emerald-400/60 hover:shadow-xl">
                        <div class="flex items-center justify-between mb-3">
                            <span
                                class="text-xs font-semibold tracking-wider uppercase text-emerald-400">Pencernaan</span>
                            <span class="text-2xl sm:text-3xl">🥛</span>
                        </div>
                        <div>
                            <h3
                                class="text-base sm:text-xl font-bold text-white mb-1.5 group-hover:text-emerald-300 transition-colors">
                                Mudah Dicerna
                            </h3>
                            <p class="text-xs leading-relaxed sm:text-sm text-green-100/80">
                                Molekul lemak lebih kecil sehingga tidak menyebabkan perut kembung atau alergi laktosa.
                            </p>
                        </div>
                    </div>

                    <!-- KOTAK 2: TULANG & GIGI -->
                    <div
                        class="relative flex flex-col justify-between p-5 text-left transition-all duration-300 border group bg-green-950/60 backdrop-blur-md border-white/15 rounded-2xl sm:p-6 hover:-translate-y-1 hover:border-emerald-400/60 hover:shadow-xl">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold tracking-wider uppercase text-emerald-400">Tulang &
                                Gigi</span>
                            <span class="text-2xl sm:text-3xl">🦴</span>
                        </div>
                        <div>
                            <h3
                                class="text-base sm:text-xl font-bold text-white mb-1.5 group-hover:text-emerald-300 transition-colors">
                                Kalsium & Tulang Kuat
                            </h3>
                            <p class="text-xs leading-relaxed sm:text-sm text-green-100/80">
                                Kandungan kalsium dan fosfor tinggi untuk cegah osteoporosis dan jaga kesehatan tulang.
                            </p>
                        </div>
                    </div>

                    <!-- KOTAK 3: IMMUN SYSTEM -->
                    <div
                        class="relative flex flex-col justify-between p-5 text-left transition-all duration-300 border group bg-green-950/60 backdrop-blur-md border-white/15 rounded-2xl sm:p-6 hover:-translate-y-1 hover:border-emerald-400/60 hover:shadow-xl">
                        <div class="flex items-center justify-between mb-3">
                            <span
                                class="text-xs font-semibold tracking-wider uppercase text-emerald-400">Imunitas</span>
                            <span class="text-2xl sm:text-3xl">🛡️</span>
                        </div>
                        <div>
                            <h3
                                class="text-base sm:text-xl font-bold text-white mb-1.5 group-hover:text-emerald-300 transition-colors">
                                Tingkatkan Imunitas
                            </h3>
                            <p class="text-xs leading-relaxed sm:text-sm text-green-100/80">
                                Kaya zat besi, selenium, dan nutrisi penting untuk tingkatkan daya tahan tubuh harian.
                            </p>
                        </div>
                    </div>

                    <!-- KOTAK 4: KESEHATAN PERNAPASAN -->
                    <div
                        class="relative flex flex-col justify-between p-5 text-left transition-all duration-300 border group bg-green-950/60 backdrop-blur-md border-white/15 rounded-2xl sm:p-6 hover:-translate-y-1 hover:border-emerald-400/60 hover:shadow-xl">
                        <div class="flex items-center justify-between mb-3">
                            <span
                                class="text-xs font-semibold tracking-wider uppercase text-emerald-400">Pernapasan</span>
                            <span class="text-2xl sm:text-3xl">🫁</span>
                        </div>
                        <div>
                            <h3
                                class="text-base sm:text-xl font-bold text-white mb-1.5 group-hover:text-emerald-300 transition-colors">
                                Baik untuk Pernapasan
                            </h3>
                            <p class="text-xs leading-relaxed sm:text-sm text-green-100/80">
                                Bantu redakan masalah paru-paru, asma, dan TBC secara alami secara bertahap.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <!-- SECTION 3 (Product Knowledge) -->
        <section id="section-product"
            class="relative flex flex-col items-center justify-center w-full h-auto px-4 py-12 overflow-hidden bg-green-900 border-t min-h-dvh md:h-auto md:min-h-dvh snap-start sm:px-8 border-green-800/50">

            <!-- TEXTURE BATIK OVERLAY (OPSI 3: MANDALA FLORAL) -->
            <div
                class="absolute inset-0 z-0 pointer-events-none opacity-20 bg-repeat bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2264%22%20height%3D%2264%22%20viewBox%3D%220%200%2064%2064%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20stroke%3D%22%23ffffff%22%20stroke-width%3D%221.5%22%3E%3Crect%20x%3D%2216%22%20y%3D%2216%22%20width%3D%2232%22%20height%3D%2232%22%20transform%3D%22rotate(45%2032%2032)%22%2F%3E%3Ccircle%20cx%3D%2232%22%20cy%3D%2232%22%20r%3D%228%22%2F%3E%3Cpath%20d%3D%22M32%200v16M32%2048v16M0%2032h16M48%2032h16%22%2F%3E%3C%2Fg%3E%3C%2Fsvg%3E')]">
            </div>

            <!-- HEADER SECTION -->
            <div class="relative z-10 max-w-2xl mb-6 text-center sm:mb-8">
                <h2 class="mt-2 text-3xl font-bold text-white sm:text-5xl">Detail & Nutrisi Produk</h2>
                <p class="mt-2 text-sm text-green-200/80 sm:text-base">Kenali kandungan berkualitas dan wujud produk
                    kami dari
                    berbagai sudut.</p>
            </div>

            <!-- CONTAINER UTAMA -->
            <div
                class="w-full max-w-6xl bg-green-900/60 border border-green-800/80 rounded-3xl p-6 sm:p-8 shadow-2xl shadow-green-950/50 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center max-h-[75vh] md:max-h-none overflow-y-auto md:overflow-visible backdrop-blur-sm">

                <!-- KANAN: 4-SLOT PHOTO GALLERY INTERAKTIF (5 KOLOM) -->
                <div class="flex flex-col items-center gap-4 lg:col-span-5">

                    <!-- FOTO UTAMA (BESAR) -->
                    <div
                        class="relative w-full h-64 overflow-hidden border-2 shadow-xl sm:h-72 bg-green-950 border-emerald-500/40 rounded-2xl group">
                        <img id="main-product-img"
                            src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80"
                            alt="Foto Produk Tampak Depan"
                            class="object-cover w-full h-full transition-all duration-300">

                        <!-- BADGE SUDUT PANDANG -->
                        <span id="angle-badge"
                            class="absolute px-3 py-1 font-mono text-xs border rounded-full bottom-3 left-3 bg-green-950/90 backdrop-blur-md border-green-700/80 text-emerald-400">
                            Tampak Depan
                        </span>
                    </div>

                    <!-- 4 SLOT THUMBNAIL (BISA DIPENCET) -->
                    <div class="grid w-full grid-cols-4 gap-2 sm:gap-3">

                        <!-- THUMBNAIL 1 -->
                        <button
                            onclick="changeProductImage('https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80', 'Tampak Depan', this)"
                            class="h-16 overflow-hidden transition-all scale-95 border-2 opacity-100 thumb-btn border-emerald-400 rounded-xl sm:h-20 bg-green-950 focus:outline-none">
                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=200&q=80"
                                alt="Tampak Depan" class="object-cover w-full h-full">
                        </button>

                        <!-- THUMBNAIL 2 -->
                        <button
                            onclick="changeProductImage('https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=800&q=80', 'Tampak Samping', this)"
                            class="h-16 overflow-hidden transition-all border-2 thumb-btn border-green-800/80 hover:border-green-600 rounded-xl sm:h-20 bg-green-950 opacity-60 hover:opacity-100 focus:outline-none">
                            <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=200&q=80"
                                alt="Tampak Samping" class="object-cover w-full h-full">
                        </button>

                        <!-- THUMBNAIL 3 -->
                        <button
                            onclick="changeProductImage('https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=800&q=80', 'Tampak Belakang', this)"
                            class="h-16 overflow-hidden transition-all border-2 thumb-btn border-green-800/80 hover:border-green-600 rounded-xl sm:h-20 bg-green-950 opacity-60 hover:opacity-100 focus:outline-none">
                            <img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=200&q=80"
                                alt="Tampak Belakang" class="object-cover w-full h-full">
                        </button>

                        <!-- THUMBNAIL 4 -->
                        <button
                            onclick="changeProductImage('https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80', 'Detail Bahan / Tekstur', this)"
                            class="h-16 overflow-hidden transition-all border-2 thumb-btn border-green-800/80 hover:border-green-600 rounded-xl sm:h-20 bg-green-950 opacity-60 hover:opacity-100 focus:outline-none">
                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=200&q=80"
                                alt="Detail Bahan" class="object-cover w-full h-full">
                        </button>

                    </div>

                </div>

                <!-- KIRI: INFORMASI NUTRISI & KOMPOSISI (7 KOLOM) -->
                <div class="space-y-6 text-left lg:col-span-7">

                    <!-- DESKRIPSI UTAMA -->
                    <div>
                        <h3 class="mb-2 text-2xl font-bold text-white">Nutrisi Seimbang & Alami</h3>
                        <p class="text-sm leading-relaxed text-green-100/70">Dibuat dari bahan-bahan pilihan
                            berkualitas tinggi
                            tanpa
                            bahan pengawet buatan, memberikan energi bersih untuk aktivitas harian Anda.</p>
                    </div>

                    <!-- FAKTA NUTRISI (GRID 4 KOTAK) -->
                    <div>
                        <h4 class="mb-3 font-mono text-xs tracking-wider uppercase text-emerald-400">Informasi Nilai
                            Gizi (Per
                            Sajian)</h4>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">

                            <div
                                class="p-3 text-center transition-colors border bg-green-950/80 border-green-800/80 rounded-2xl hover:border-emerald-400/60">
                                <span class="block text-2xl font-extrabold text-white">24g</span>
                                <span class="text-xs font-medium text-green-200/70">Protein</span>
                            </div>

                            <div
                                class="p-3 text-center transition-colors border bg-green-950/80 border-green-800/80 rounded-2xl hover:border-emerald-400/60">
                                <span class="block text-2xl font-extrabold text-white">2g</span>
                                <span class="text-xs font-medium text-green-200/70">Gula</span>
                            </div>

                            <div
                                class="p-3 text-center transition-colors border bg-green-950/80 border-green-800/80 rounded-2xl hover:border-emerald-400/60">
                                <span class="block text-2xl font-extrabold text-white">180</span>
                                <span class="text-xs font-medium text-green-200/70">Kalori</span>
                            </div>

                            <div
                                class="p-3 text-center transition-colors border bg-green-950/80 border-green-800/80 rounded-2xl hover:border-emerald-400/60">
                                <span class="block text-2xl font-extrabold text-white">5g</span>
                                <span class="text-xs font-medium text-green-200/70">Serat</span>
                            </div>

                        </div>
                    </div>

                    <!-- KOMPOSISI (LIST) -->
                    <div>
                        <h4 class="mb-2 font-mono text-xs tracking-wider uppercase text-emerald-400">Komposisi Utama
                        </h4>
                        <p
                            class="p-4 text-sm leading-relaxed border text-green-100/90 bg-green-950/60 border-green-800/80 rounded-2xl">
                            Ekstrak Isolat Protein Whey, Pemanis Alami Stevia, Serat Pangan Oat, Kacang Almond Panggang,
                            Kakao Bubuk
                            Organik, Vitamin B Complex, dan Mineral Seng.
                        </p>
                    </div>

                </div>

            </div>

        </section>

        <!-- SECTION 4 (Testimoni - Fix 1 Card Utuh di HP) -->
        <section id="section3"
            class="relative flex flex-col items-center justify-center w-full h-auto px-4 py-8 overflow-hidden bg-green-800 border-t min-h-dvh sm:h-dvh snap-start sm:px-8 sm:py-10 border-green-800/50">

            <!-- SUBTLE BIG GRID -->
            <div
                class="absolute inset-0 z-0 pointer-events-none opacity-20 bg-[linear-gradient(to_right,#ffffff_1px,transparent_1px),linear-gradient(to_bottom,#ffffff_1px,transparent_1px)] bg-[size:48px_48px]">
            </div>
            <div
                class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[300px] bg-emerald-400/20 rounded-full blur-[100px] pointer-events-none">
            </div>

            <!-- HEADER SECTION -->
            <div class="relative z-10 max-w-2xl mb-4 text-center sm:mb-8">
                <h2 class="mt-2 text-2xl font-bold text-white sm:text-5xl">Apa Kata Mereka?</h2>
                <p class="mt-1 text-xs text-green-200/80 sm:text-base">Testimoni langsung dari para pengguna yang telah
                    merasakan keunggulannya.</p>
            </div>

            <!-- CAROUSEL CONTAINER -->
            <div class="relative z-10 w-full max-w-6xl px-2 sm:px-4">

                <!-- TRACK WRAPPER -->
                <div class="py-2 overflow-hidden">
                    <div id="testimonial-track"
                        class="flex gap-4 transition-transform duration-500 ease-in-out sm:gap-6">

                        <!-- LOOP DATA TESTIMONI DARI DATABASE -->
                        @forelse($testimonis as $item)
                            <div
                                class="group relative w-full sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] shrink-0 h-[360px] sm:h-[420px] rounded-2xl overflow-hidden border border-green-700/50 shadow-xl transition-all duration-300 hover:-translate-y-2 hover:scale-[1.02] hover:shadow-2xl hover:shadow-black/50">

                                <!-- BADGE KATEGORI -->
                                @if ($item->kategori)
                                    <div
                                        class="absolute z-20 px-3 py-1 text-xs font-semibold text-white border rounded-full shadow-md top-4 left-4 bg-black/40 backdrop-blur-md border-white/20">
                                        🏷️ {{ $item->kategori }}
                                    </div>
                                @endif

                                <!-- FOTO TESTIMONI -->
                                <img src="{{ $item->foto ? asset('storage/' . $item->foto) : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80' }}"
                                    alt="Foto {{ $item->nama }}"
                                    class="absolute inset-0 object-cover w-full h-full transition-transform duration-500 group-hover:scale-110">

                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-green-950 via-green-950/80 via-50% to-transparent">
                                </div>

                                <!-- KONTEN TEKS & PROFIL -->
                                <div class="relative z-10 flex flex-col justify-end h-full p-6 text-left">
                                    <p
                                        class="mb-4 text-sm italic font-light leading-relaxed text-green-100 drop-shadow line-clamp-4">
                                        "{{ $item->isi }}"
                                    </p>
                                    <div>
                                        <h4 class="text-lg font-bold text-white drop-shadow-md">{{ $item->nama }}
                                        </h4>
                                        <p class="text-xs font-medium text-emerald-400">
                                            {{ $item->umur ? $item->umur . ' thn' : '' }}
                                            {{ $item->umur && $item->asal ? '•' : '' }} {{ $item->asal }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <!-- TAMPILAN JIKA BELUM ADA DATA -->
                            <div class="w-full py-12 text-center text-green-200/80">
                                <p>Belum ada testimoni yang ditambahkan.</p>
                            </div>
                        @endforelse

                    </div>
                </div>

                <!-- TOMBOL NAVIGASI -->
                <div class="flex items-center justify-center gap-5 mt-5 sm:mt-8">
                    <button id="prev-btn" aria-label="Previous Testimonial"
                        class="flex items-center justify-center w-12 h-12 text-xl font-bold text-white transition-all rounded-full shadow-lg shadow-emerald-500/20 sm:w-14 sm:h-14 sm:text-2xl bg-emerald-500 hover:bg-emerald-400 hover:scale-105 active:scale-95">
                        ‹
                    </button>
                    <button id="next-btn" aria-label="Next Testimonial"
                        class="flex items-center justify-center w-12 h-12 text-xl font-bold text-white transition-all rounded-full shadow-lg shadow-emerald-500/20 sm:w-14 sm:h-14 sm:text-2xl bg-emerald-500 hover:bg-emerald-400 hover:scale-105 active:scale-95">
                        ›
                    </button>
                </div>

            </div>

        </section>

        <!-- SECTION FAQ (Two-Column Split Screen dengan Frame Foto Kantor CS) -->
        <section id="section-faq"
            class="relative flex flex-col items-center justify-center w-full min-h-screen px-4 py-8 overflow-hidden bg-green-900 border-b snap-start sm:px-8 border-emerald-900/50">

            <!-- BACKGROUND DECORATION -->
            <div
                class="absolute inset-0 z-0 pointer-events-none opacity-20 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:12px_12px]">
            </div>
            <div
                class="absolute rounded-full pointer-events-none bottom-1/4 -right-20 w-80 h-80 bg-emerald-500/20 blur-3xl">
            </div>

            <!-- MAIN CONTAINER GRID (2 CONTAINER KIRI & KANAN) -->
            <div
                class="relative z-10 grid items-center w-full max-w-6xl grid-cols-1 gap-8 my-auto lg:grid-cols-12 lg:gap-12">

                <!-- KONTEN KIRI: HEADER + FOTO KANTOR CS + WHATSAPP CARD (5 Kolom Desktop) -->
                <div class="flex flex-col justify-between space-y-5 lg:col-span-5 sm:space-y-6">

                    <!-- HEADER SECTION -->
                    <div class="text-center lg:text-left">
                        <span
                            class="inline-block px-3.5 py-1 mb-2 text-xs font-semibold tracking-wider text-emerald-300 uppercase bg-emerald-950/80 border border-emerald-500/30 rounded-full">
                            Pertanyaan Umum
                        </span>
                        <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">
                            Sering Ditanyakan
                        </h2>
                        <p class="mt-2 text-xs leading-relaxed sm:text-sm text-green-100/80">
                            Temukan jawaban cepat terkait kualitas produk, nutrisi, dan pengiriman kami.
                        </p>
                    </div>

                    <!-- FRAME FOTO GEDE: SUASANA KANTOR CS / TIM SUPPORT -->
                    <div
                        class="relative overflow-hidden border shadow-xl group rounded-2xl border-emerald-500/30 bg-emerald-950/40">
                        <!-- Badges Floating 'Live Support' -->
                        <div
                            class="absolute z-10 flex items-center gap-2 px-3 py-1.5 rounded-full top-3 left-3 bg-emerald-950/80 border border-emerald-400/40 backdrop-blur-md">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span class="text-[11px] font-semibold text-emerald-200">Tim CS Siap Melayani</span>
                        </div>

                        <!-- Foto Kantor CS -->
                        <img src="https://images.unsplash.com/photo-1534536281715-e28d76689b4d?auto=format&fit=crop&w=800&q=80"
                            alt="Tim Customer Service sedang melayani pelanggan"
                            class="object-cover w-full transition-transform duration-500 h-44 sm:h-52 lg:h-96 group-hover:scale-105" />

                        <!-- Overlay Gradient halus di bagian bawah foto -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-emerald-950/80 via-transparent to-transparent">
                        </div>
                    </div>

                    <!-- WHATSAPP CTA CARD (DI BAWAH FOTO KANTOR CS) -->
                    <div
                        class="flex flex-col items-center p-5 text-center border sm:p-6 bg-emerald-950/50 border-emerald-500/30 rounded-2xl lg:items-start lg:text-left backdrop-blur-md">
                        <h3 class="text-base font-bold text-white sm:text-lg">Masih Butuh Bantuan?</h3>
                        <p class="mt-1 text-xs text-green-100/70">
                            Hubungi tim Customer Service kami langsung untuk konsultasi gratis via WhatsApp.
                        </p>
                        <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20mau%20tanya%20lebih%20lanjut%20tentang%20produk%20susu%20kambing"
                            target="_blank" rel="noopener noreferrer"
                            class="w-full inline-flex items-center justify-center gap-2.5 px-5 py-3 mt-4 text-xs sm:text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-500 rounded-xl shadow-lg shadow-emerald-600/30 transition-all duration-300 hover:scale-[1.02] active:scale-95">
                            <!-- WhatsApp Icon -->
                            <svg class="w-4 h-4 fill-current sm:w-5 sm:h-5" viewBox="0 0 24 24">
                                <path
                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                            </svg>
                            Tanya CS via WhatsApp
                        </a>
                    </div>

                </div>

                <!-- KONTEN KANAN: ACCORDION LIST (7 Kolom Desktop) -->
                <div class="flex flex-col justify-center w-full space-y-3 lg:col-span-7 sm:space-y-4">

                    <!-- LOOPING DATA FAQ DARI DATABASE -->
                    @forelse($faqs as $item)
                        <div
                            class="overflow-hidden transition-all duration-300 border faq-item border-white/15 bg-green-950/60 backdrop-blur-md rounded-2xl hover:border-emerald-400/50">
                            <button type="button"
                                class="flex items-center justify-between w-full gap-4 p-4 text-left cursor-pointer faq-toggle sm:p-5 focus:outline-none">
                                <span class="text-sm font-bold text-white sm:text-base">{{ $item->judul }}</span>
                                <span
                                    class="text-xl font-bold transition-transform duration-300 faq-icon text-emerald-400">+</span>
                            </button>
                            <div class="overflow-hidden transition-all duration-300 ease-in-out faq-content max-h-0">
                                <p
                                    class="px-4 pt-2 pb-4 text-xs leading-relaxed border-t sm:px-5 sm:pb-5 text-green-100/80 border-white/5">
                                    {{ $item->isi }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <!-- TAMPILAN JIKA DATA FAQ MASIH KOSONG -->
                        <div
                            class="p-6 text-center border border-white/10 rounded-2xl bg-green-950/40 text-green-100/70">
                            <p>Belum ada pertanyaan FAQ yang ditambahkan.</p>
                        </div>
                    @endforelse

                </div>

            </div>

        </section>

        <!-- SECTION 5 (Kontak - Green Palette) -->
        <section id="section5"
            class="relative flex flex-col items-center justify-center w-full h-auto px-4 py-12 overflow-hidden bg-green-800 border-t min-h-dvh md:h-auto md:min-h-dvh snap-start sm:px-8 border-green-800/50">

            <!-- texture -->
            <div
                class="absolute inset-0 z-0 pointer-events-none opacity-10 bg-[repeating-linear-gradient(45deg,#ffffff,#ffffff_1px,transparent_1px,transparent_16px)]">
            </div>

            <!-- HEADER SECTION -->
            <div class="max-w-2xl mb-6 text-center sm:mb-8">
                <h2 class="mt-2 text-3xl font-bold text-white sm:text-5xl">Hubungi Kami</h2>
                <p class="mt-2 text-sm text-green-200/80 sm:text-base">Kunjungi lokasi kami atau hubungi tim kami
                    langsung di
                    bawah ini.</p>
            </div>

            <!-- CONTAINER UTAMA KARTU KONTAK -->
            <div
                class="w-full max-w-5xl bg-green-900/60 border border-green-800/80 rounded-3xl p-6 sm:p-8 shadow-2xl shadow-green-950/50 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center max-h-[75vh] md:max-h-none overflow-y-auto md:overflow-visible">

                <!-- KIRI: INFORMASI KONTAK LANGSUNG (5 KOLOM) -->
                <div class="space-y-6 text-left lg:col-span-5">
                    <div>
                        <h3 class="mb-2 text-2xl font-bold text-white">Lokasi & Kontak</h3>
                        <p class="text-sm leading-relaxed text-green-100/70">Silakan datang ke lokasi kantor kami atau
                            hubungi via
                            kontak yang tersedia.</p>
                    </div>

                    <div class="space-y-4">
                        <!-- ITEM 1: EMAIL -->
                        <div class="flex items-center gap-4 group">
                            <div
                                class="flex items-center justify-center w-12 h-12 transition-all duration-300 border rounded-2xl bg-emerald-500/10 border-emerald-500/20 text-emerald-400 shrink-0 group-hover:bg-emerald-500 group-hover:text-slate-950">
                                <p class="text-xl">💌</p>
                            </div>
                            <div>

                                <p class="font-mono text-xs uppercase text-green-200/60">Email</p>
                                <p class="text-sm font-medium text-white sm:text-base"> bestawafamilyofficial@gmail.com
                                </p>
                            </div>
                        </div>

                        <!-- ITEM 2: TELEPON / WHATSAPP -->
                        <div class="flex items-center gap-4 group">
                            <div
                                class="flex items-center justify-center w-12 h-12 transition-all duration-300 border rounded-2xl bg-emerald-500/10 border-emerald-500/20 text-emerald-400 shrink-0 group-hover:bg-emerald-500 group-hover:text-slate-950">
                                <p class="text-xl">☎️</p>
                            </div>
                            <div>
                                <p class="font-mono text-xs uppercase text-green-200/60">WhatsApp / Telp</p>
                                <p class="text-sm font-medium text-white sm:text-base">+62 877-1543-0183</p>
                            </div>
                        </div>

                        <!-- ITEM 3: ALAMAT -->
                        <div class="flex items-center gap-4 group">
                            <div
                                class="flex items-center justify-center w-12 h-12 transition-all duration-300 border rounded-2xl bg-emerald-500/10 border-emerald-500/20 text-emerald-400 shrink-0 group-hover:bg-emerald-500 group-hover:text-slate-950">
                                <p class="text-xl">🗺️</p>
                            </div>
                            <div>
                                <p class="font-mono text-xs uppercase text-green-200/60">Alamat Kantor</p>
                                <p class="text-sm font-medium text-white sm:text-base">Komplek Pemda, Jl. Kolonel
                                    Sulaiman Amin No.24
                                    Blk H 1, Talang Klp., Kec. Alang-Alang Lebar, Kota Palembang, Sumatera Selatan 30153
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KANAN: EMBED GOOGLE MAPS (7 KOLOM) -->
                <div
                    class="lg:col-span-7 h-[280px] sm:h-[350px] w-full rounded-2xl overflow-hidden border-2 border-green-800/80 hover:border-emerald-400/60 shadow-lg relative group transition-all duration-300">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.539411992306!2d104.7014615!3d-2.9476847!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e3b753771f341ad%3A0x53953ae508b0070b!2sProEtawa%20Official!5e0!3m2!1sen!2sid!4v1787030080140!5m2!1sen!2sid"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        class="w-full h-full transition-all duration-500 border-0 grayscale invert opacity-80 group-hover:opacity-100 group-hover:grayscale-0"
                        referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>

            </div>

        </section>

    </main>



</body>

</html>
