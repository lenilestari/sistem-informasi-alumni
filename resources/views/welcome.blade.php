<x-app-layout>
    <x-slot name="header">
        <!-- kosongkan header untuk welcome -->
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border-b border-gray-200 sm:rounded-lg overflow-hidden">
                <x-welcome />
            </div>
            <div class="mt-6 flex justify-center">
                <a href="{{ route('alumni.index') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700">Lihat Data</a>
            </div>
        </div>
    </div>
</x-app-layout>
