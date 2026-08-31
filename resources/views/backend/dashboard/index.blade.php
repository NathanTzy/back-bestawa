<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Dashboard - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 min-h-screen text-slate-800">

    <!-- Header Navigation Bar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <div class="bg-indigo-600 text-white p-2 rounded-lg">
                        <i class="fa-solid fa-gauge-high text-xl"></i>
                    </div>
                    <div>
                        <h1 class="font-bold text-lg leading-tight text-slate-800">Admin Panel</h1>
                        <p class="text-xs text-slate-500">Kelola Konten Website</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 text-sm text-slate-600">
                    <span class="bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200 font-medium">
                        <i class="fa-solid fa-user-gear text-indigo-600 mr-1.5"></i> Admin
                    </span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-indigo-600 to-violet-600 rounded-2xl p-6 sm:p-8 text-white shadow-lg mb-8 relative overflow-hidden">
            <div class="relative z-10">
                <h2 class="text-2xl sm:text-3xl font-bold mb-2">Selamat Datang Kembali! 👋</h2>
                <p class="text-indigo-100 text-sm sm:text-base max-w-xl">
                    Pilih menu di bawah ini untuk mengelola konten testimoni, FAQ, dan link e-commerce website kamu.
                </p>
            </div>
            <i class="fa-solid fa-rocket absolute -right-4 -bottom-6 text-9xl text-white/10 rotate-12 pointer-events-none"></i>
        </div>

        <!-- Quick Navigation Cards / Quick Access -->
        <div class="mb-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-grid-2 text-indigo-600"></i> Menu Manajemen Konten
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Card 1: Testimoni -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden group flex flex-col justify-between">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center font-bold text-xl group-hover:bg-amber-600 group-hover:text-white transition-colors">
                                <i class="fa-solid fa-comments"></i>
                            </div>
                            <span class="text-2xl font-bold text-slate-800">{{ $totalTestimoni }}</span>
                        </div>
                        <h4 class="text-lg font-bold text-slate-800 mb-1 group-hover:text-indigo-600 transition-colors">Testimoni</h4>
                        <p class="text-slate-500 text-sm">Kelola ulasan, feedback pelanggan, foto, dan kategori testimoni.</p>
                    </div>
                    <div class="bg-slate-50 px-6 py-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-600 group-hover:bg-indigo-50 group-hover:text-indigo-700 transition-colors">
                        <span>Buka Manajemen Testimoni</span>
                        <a href="{{ route('dashboard.testimoni.index') }}" class="stretched-link flex items-center gap-1">
                            Kelola <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Card 2: FAQ -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden group flex flex-col justify-between">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold text-xl group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                <i class="fa-solid fa-circle-question"></i>
                            </div>
                            <span class="text-2xl font-bold text-slate-800">{{ $totalFaq }}</span>
                        </div>
                        <h4 class="text-lg font-bold text-slate-800 mb-1 group-hover:text-indigo-600 transition-colors">FAQ</h4>
                        <p class="text-slate-500 text-sm">Kelola daftar pertanyaan dan jawaban yang sering diajukan pelanggan.</p>
                    </div>
                    <div class="bg-slate-50 px-6 py-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-600 group-hover:bg-indigo-50 group-hover:text-indigo-700 transition-colors">
                        <span>Buka Manajemen FAQ</span>
                        <a href="{{ route('dashboard.faq.index') }}" class="stretched-link flex items-center gap-1">
                            Kelola <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Card 3: Link E-Commerce -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden group flex flex-col justify-between">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center font-bold text-xl group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                <i class="fa-solid fa-store"></i>
                            </div>
                            <span class="text-2xl font-bold text-slate-800">{{ $totalLinkEcom }}</span>
                        </div>
                        <h4 class="text-lg font-bold text-slate-800 mb-1 group-hover:text-indigo-600 transition-colors">Link E-Commerce</h4>
                        <p class="text-slate-500 text-sm">Kelola daftar tautan toko marketplace online seperti Shopee, Tokopedia, dll.</p>
                    </div>
                    <div class="bg-slate-50 px-6 py-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-600 group-hover:bg-indigo-50 group-hover:text-indigo-700 transition-colors">
                        <span>Buka Manajemen E-Commerce</span>
                        <a href="{{ route('dashboard.link-ecom.index') }}" class="stretched-link flex items-center gap-1">
                            Kelola <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </main>

</body>
</html>