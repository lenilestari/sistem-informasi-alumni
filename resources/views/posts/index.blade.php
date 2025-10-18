<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Posts
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 space-y-4">
                @can('posts.create')
                    <a href="{{ route('posts.create') }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded">Tambah Post</a>
                @endcan

                <div class="text-gray-600">Ini hanya daftar dummy untuk demo otorisasi.</div>

                @can('posts.delete')
                    <form id="deleteFormDemo" action="{{ route('posts.destroy', 1) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button data-confirm-delete="deleteFormDemo" class="px-3 py-2 bg-red-600 text-white rounded">Hapus Contoh</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</x-app-layout>

