<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Link E-Commerce</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-slate-100 min-h-screen p-6">

    <div class="max-w-6xl mx-auto">

        <a href="{{ route('dashboard.index') }}"
            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-500 hover:bg-red-600 text-white text-xs font-semibold border border-slate-200 transition mb-4">
            <i class="fa-solid fa-house text-white"></i>
            <span>Dashboard Utama</span>
        </a>

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Daftar Link E-Commerce</h1>
                <p class="text-slate-500 text-sm">Kelola tautan toko online seperti Shopee, Tokopedia, dll.</p>
            </div>
            <a href="{{ route('dashboard.link-ecom.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-lg shadow font-medium text-sm flex items-center gap-2 transition">
                <i class="fa-solid fa-plus"></i> Tambah Link E-Com
            </a>
        </div>

        @if (session('success'))
            <div
                class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded mb-6 text-sm flex items-center justify-between shadow-sm">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700"><i
                        class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold w-12 text-center">No</th>
                            <th class="px-6 py-4 font-semibold w-1/4">Nama E-Commerce</th>
                            <th class="px-6 py-4 font-semibold w-1/3">Link / URL</th>
                            <th class="px-6 py-4 font-semibold">Deskripsi Singkat</th>
                            <th class="px-6 py-4 font-semibold text-center w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($linkEcoms as $index => $item)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-4 text-center font-medium text-slate-400">
                                    {{ $linkEcoms->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $item->nama }}
                                </td>
                                <td class="px-6 py-4 text-indigo-600 hover:underline break-all">
                                    <a href="{{ $item->link }}" target="_blank" class="flex items-center gap-1">
                                        {{ $item->link }} <i
                                            class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $item->deskripsi_singkat ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center items-center gap-2">
                                        <a href="{{ route('dashboard.link-ecom.edit', $item->id) }}"
                                            class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition"
                                            title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('dashboard.link-ecom.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus link ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition"
                                                title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                    <i class="fa-solid fa-store text-4xl mb-3 block"></i>
                                    Belum ada Link E-Commerce yang ditambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($linkEcoms->hasPages())
                <div class="p-4 border-t border-slate-200 bg-slate-50">
                    {{ $linkEcoms->links() }}
                </div>
            @endif
        </div>
    </div>
</body>

</html>
