<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Testimoni</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-slate-100 text-slate-800 font-sans antialiased min-h-screen p-6 md:p-10">

    <div class="max-w-2xl mx-auto space-y-6">

        <!-- Header -->
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard.testimoni.index') }}"
                class="p-2.5 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 rounded-xl transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Tambah Testimoni Baru</h1>
                <p class="text-sm text-slate-500">Isi formulir di bawah ini untuk menambahkan ulasan baru.</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200/80">
            <form action="{{ route('dashboard.testimoni.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf

                <!-- Row 1: Nama & Umur -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div class="sm:col-span-2 space-y-2">
                        <label class="block text-sm font-semibold text-slate-700">Nama Lengkap <span
                                class="text-rose-500">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama') }}" required
                            placeholder="Contoh: Budi Santoso"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-sm">
                        @error('nama')
                            <span class="text-xs text-rose-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-700">Umur (Tahun) <span
                                class="text-rose-500">*</span></label>
                        <input type="number" name="umur" value="{{ old('umur') }}" required placeholder="25"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-sm">
                        @error('umur')
                            <span class="text-xs text-rose-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Row 2: Asal -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Asal / Kota <span
                            class="text-rose-500">*</span></label>
                    <input type="text" name="asal" value="{{ old('asal') }}" required
                        placeholder="Contoh: Jakarta South / PT ABC"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-sm">
                    @error('asal')
                        <span class="text-xs text-rose-500">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Row 3: Isi Testimoni -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Isi Testimoni <span
                            class="text-rose-500">*</span></label>
                    <textarea name="isi" rows="4" required placeholder="Tuliskan ulasan atau pengalaman konsumen di sini..."
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-sm resize-y">{{ old('isi') }}</textarea>
                    @error('isi')
                        <span class="text-xs text-rose-500">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Field Kategori -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Isi Testimoni <span
                            class="text-rose-500">*</span></label>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori') }}"
                        placeholder="Contoh: Layanan / Produk A" required
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm">
                </div>

                <!-- Row 4: Upload Foto -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Foto Profil (Opsional)</label>
                    <input type="file" name="foto" accept="image/*"
                        class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-all border border-slate-200 rounded-xl cursor-pointer">
                    <p class="text-xs text-slate-400">Format: JPG, PNG, WEBP (Maksimal 2MB)</p>
                    @error('foto')
                        <span class="text-xs text-rose-500">{{ $message }}</span>
                    @enderror
                </div>



                <!-- Buttons -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('dashboard.testimoni.index') }}"
                        class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-medium text-sm transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-medium text-sm transition-all shadow-md shadow-indigo-200">
                        Simpan Testimoni
                    </button>
                </div>

            </form>
        </div>

    </div>

</body>

</html>
