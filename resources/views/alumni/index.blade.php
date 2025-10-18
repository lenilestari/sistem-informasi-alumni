<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Profile Alumni</h2>
            @auth
                @role('user')
                    <a href="{{ route('alumni.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 me-2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
                        Add Alumni
                    </a>
                @endrole
            @endauth
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <?php $showActions = auth()->check() && (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('user')); ?>
                    <table id="alumniTable" class="min-w-full">
                        <thead>
                            <tr class="text-left">
                                <th class="py-2 px-2">NIS</th>
                                <th class="py-2 px-2">Nama Siswa</th>
                                <th class="py-2 px-2">Nama Orang Tua</th>
                                <th class="py-2 px-2">Tempat Tanggal Lahir</th>
                                <th class="py-2 px-2">STTP Nomor Tahun</th>
                                <th class="py-2 px-2">Sekolah Asal</th>
                                <th class="py-2 px-2">Pekerjaan/Kuliah</th>
                                @if ($showActions)
                                    <th class="py-2 px-2">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script>
            const AUTH = {{ auth()->check() ? 'true' : 'false' }};
            const USER_ID = {{ auth()->id() ?? 'null' }};
            const ROLES = @json(auth()->check() ? auth()->user()->getRoleNames() : []);
            const SHOW_ACTIONS = {{ $showActions ? 'true' : 'false' }};
            $(function () {
                const columns = [
                    { data: 'nis', name: 'nis' },
                    { data: 'nama_siswa', name: 'nama_siswa' },
                    { data: 'nama_orang_tua', name: 'nama_orang_tua' },
                    { data: 'tempat_tanggal_lahir', name: 'tempat_tanggal_lahir' },
                    { data: 'sttp_nomor_tahun', name: 'sttp_nomor_tahun' },
                    { data: 'sekolah_asal', name: 'sekolah_asal' },
                    { data: 'pekerjaan_kuliah', name: 'pekerjaan_kuliah' }
                ];

                if (SHOW_ACTIONS) {
                    columns.push({
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            if (!AUTH) return '';
                            if (ROLES.includes('waka') || ROLES.includes('mitra')) return '';
                            if (ROLES.includes('super_admin')) {
                                return `
                                    <div class="flex items-center gap-2">
                                        <a href="/alumni/${row.id}/edit" class="text-emerald-700 hover:underline">Edit</a>
                                        <form id="del-form-${row.id}" method="POST" action="/alumni/${row.id}">
                                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button data-confirm-delete="del-form-${row.id}" class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </div>`;
                            }
                            if (ROLES.includes('user') && Number(row.user_id) === Number(USER_ID)) {
                                return `
                                    <div class="flex items-center gap-2">
                                        <a href="/alumni/${row.id}/edit" class="text-emerald-700 hover:underline">Edit</a>
                                        <form id="del-form-${row.id}" method="POST" action="/alumni/${row.id}">
                                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button data-confirm-delete="del-form-${row.id}" class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </div>`;
                            }
                            return '';
                        }
                    });
                }

                $('#alumniTable').DataTable({
                        ajax: {
                            url: '{{ route('alumni.data') }}',
                            type: 'GET'
                        },
                        processing: true,
                        serverSide: true,
                    columns,
                    order: [[0, 'asc']]
                });
            });
        </script>
    @endpush
</x-app-layout>
