<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Post #{{ $id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <form action="{{ route('posts.update', $id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <x-label value="Judul" />
                        <x-input class="w-full" name="title" value="Contoh" />
                    </div>
                    <div>
                        <x-label value="Konten" />
                        <textarea name="content" class="w-full border rounded p-2">Contoh konten</textarea>
                    </div>
                    <x-button>Update</x-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

