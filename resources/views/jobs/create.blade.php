<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Buat Loker
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <form action="{{ route('jobs.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <x-label value="Judul Loker" />
                        <x-input class="w-full" name="title" />
                    </div>
                    <div>
                        <x-label value="Deskripsi" />
                        <textarea name="description" class="w-full border rounded p-2"></textarea>
                    </div>
                    <x-button>Publish</x-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

