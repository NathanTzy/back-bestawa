<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Daftar Testimoni</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-slate-100 text-slate-800 font-sans antialiased min-h-screen p-6 md:p-10">



    <div class="max-w-6xl mx-auto space-y-6">

        <a href="{{ route('dashboard.index') }}"
            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-500 hover:bg-red-600 text-white text-xs font-semibold border border-slate-200 transition mb-4">
            <i class="fa-solid fa-house text-white"></i>
            <span>Dashboard Utama</span>
        </a>

        <!-- Header & Action -->
        <div
            class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Manajemen Testimoni</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola masukan dan tanggapan dari pengguna atau pelanggan.</p>
            </div>
            <a href="{{ route('dashboard.testimoni.create') }}"
                class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-medium text-sm px-5 py-2.5 rounded-xl transition-all shadow-md shadow-indigo-200">
                <i class="fa-solid fa-plus text-xs"></i>
                Tambah Testimoni
            </a>
        </div>

        <!-- Alert Success -->
        @if (session('success'))
            <div
                class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl text-sm font-medium">
                <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Table Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-50 border-b border-slate-200/80 text-xs uppercase tracking-wider font-semibold text-slate-500">
                            <th class="py-4 px-6">Foto</th>
                            <th class="py-4 px-6">Nama & Umur</th>
                            <th class="py-4 px-6">Asal</th>
                            <th class="py-4 px-6">Isi Testimoni</th>
                            <th class="px-6 py-4 font-semibold">Kategori</th>
                            <th class="py-4 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($testimonis as $item)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto {{ $item->nama }}"
                                            class="w-12 h-12 rounded-full object-cover border-2 border-slate-200 shadow-sm">
                                    @else
                                        <div
                                            class="w-12 h-12 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400">
                                            <i class="fa-solid fa-user text-lg"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="font-semibold text-slate-900">{{ $item->nama }}</div>
                                    <div class="text-xs text-slate-500 font-normal mt-0.5">{{ $item->umur }} Tahun
                                    </div>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                        <i class="fa-solid fa-location-dot text-slate-400 text-[10px]"></i>
                                        {{ $item->asal }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <p class="text-slate-600 line-clamp-2 max-w-md leading-relaxed">
                                        "{{ $item->isi }}"
                                    </p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-700 font-medium">
                                    {{ $item->kategori }}
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap text-center">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('dashboard.testimoni.edit', $item->id) }}"
                                            class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors"
                                            title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('dashboard.testimoni.destroy', $item->id) }}"
                                            method="POST" class="inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus testimoni ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors"
                                                title="Hapus">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 px-6 text-center text-slate-400">
                                    <i class="fa-regular fa-folder-open text-4xl mb-3 block"></i>
                                    <span class="text-base font-medium">Belum ada data testimoni.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($testimonis->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $testimonis->links() }}
                </div>
            @endif
        </div>

    </div>

</body>

</html>
