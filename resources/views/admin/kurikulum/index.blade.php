<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kurikulum - SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex min-h-screen">

        @include('admin.partials.sidebar', ['active' => 'kurikulum'])

        <main class="min-w-0 flex-1 p-6 lg:ml-64 lg:p-8">
            <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Data Kurikulum</h2>
                    <p class="text-gray-500 mt-1">Kelola data kurikulum akademik.</p>
                </div>

                <a href="{{ route('admin.kurikulum.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
                    + Tambah Kurikulum
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="p-4">No</th>
                            <th class="p-4">Kode Kurikulum</th>
                            <th class="p-4">Nama Kurikulum</th>
                            <th class="p-4">Tahun Mulai</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @forelse($kurikulums as $kurikulum)
                            <tr>
                                <td class="p-4">
                                    {{ $kurikulums->firstItem() + $loop->index }}
                                </td>

                                <td class="p-4 font-medium">
                                    {{ $kurikulum->kode_kurikulum }}
                                </td>

                                <td class="p-4">
                                    {{ $kurikulum->nama_kurikulum }}
                                </td>

                                <td class="p-4">
                                    {{ $kurikulum->tahun_mulai }}
                                </td>

                                <td class="p-4">
                                    @if($kurikulum->is_aktif)
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.kurikulum.edit', $kurikulum) }}"
                                           class="rounded-lg bg-amber-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-amber-600">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.kurikulum.destroy', $kurikulum) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kurikulum ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded-lg bg-red-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-gray-500">
                                    Belum ada data kurikulum.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $kurikulums->links() }}
            </div>
        </main>
    </div>
</body>
</html>
