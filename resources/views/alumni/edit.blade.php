<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Alumni</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('alumni.update', $alumni->id) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <x-label for="nis" value="NIS" />
                        <x-input id="nis" name="nis" type="text" class="mt-1 block w-full" required value="{{ old('nis', $alumni->nis) }}" />
                        <x-input-error for="nis" class="mt-2" />
                    </div>
                    <div>
                        <x-label for="nama_siswa" value="Nama Siswa" />
                        <x-input id="nama_siswa" name="nama_siswa" type="text" class="mt-1 block w-full" required value="{{ old('nama_siswa', $alumni->nama_siswa) }}" />
                        <x-input-error for="nama_siswa" class="mt-2" />
                    </div>
                    <div>
                        <x-label for="nama_orang_tua" value="Nama Orang Tua" />
                        <x-input id="nama_orang_tua" name="nama_orang_tua" type="text" class="mt-1 block w-full" required value="{{ old('nama_orang_tua', $alumni->nama_orang_tua) }}" />
                        <x-input-error for="nama_orang_tua" class="mt-2" />
                    </div>
                    <div>
                        <x-label for="tempat_tanggal_lahir" value="Tempat Tanggal Lahir" />
                        <x-input id="tempat_tanggal_lahir" name="tempat_tanggal_lahir" type="text" class="mt-1 block w-full" required value="{{ old('tempat_tanggal_lahir', $alumni->tempat_tanggal_lahir) }}" />
                        <x-input-error for="tempat_tanggal_lahir" class="mt-2" />
                    </div>
                    <div>
                        <x-label for="sttp_nomor_tahun" value="STTP Nomor Tahun" />
                        <x-input id="sttp_nomor_tahun" name="sttp_nomor_tahun" type="text" class="mt-1 block w-full" required value="{{ old('sttp_nomor_tahun', $alumni->sttp_nomor_tahun) }}" />
                        <x-input-error for="sttp_nomor_tahun" class="mt-2" />
                    </div>
                    <div>
                        <x-label for="sekolah_asal" value="Sekolah Asal" />
                        <x-input id="sekolah_asal" name="sekolah_asal" type="text" class="mt-1 block w-full" required value="{{ old('sekolah_asal', $alumni->sekolah_asal) }}" />
                        <x-input-error for="sekolah_asal" class="mt-2" />
                    </div>
                    <div>
                        <x-label for="pekerjaan_kuliah" value="Pekerjaan / Kuliah" />
                        <x-input id="pekerjaan_kuliah" name="pekerjaan_kuliah" type="text" class="mt-1 block w-full" required value="{{ old('pekerjaan_kuliah', $alumni->pekerjaan_kuliah) }}" />
                        <x-input-error for="pekerjaan_kuliah" class="mt-2" />
                    </div>
                    <div class="pt-4">
                        <x-button>Update</x-button>
                        <a href="{{ route('alumni.index') }}" class="ms-2 inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md text-xs font-semibold text-gray-700">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

