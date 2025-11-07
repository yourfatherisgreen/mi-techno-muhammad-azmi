<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Program Kerja') }}
            </h2>
            <a href="{{ route('programs.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Tambah Program
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6">
                    <div class="grid gap-6">
                        @forelse($programs->groupBy('division_id') as $divisionId => $divisionPrograms)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                                    {{ $divisionPrograms->first()->division->name }}
                                </h3>
                                <div class="space-y-3">
                                    @foreach($divisionPrograms as $program)
                                        <div class="flex justify-between items-center bg-white p-4 rounded shadow-sm">
                                            <span class="text-gray-700">{{ $program->name }}</span>
                                            <div class="flex space-x-2">
                                                <a href="{{ route('programs.edit', $program) }}" 
                                                   class="text-yellow-600 hover:text-yellow-700">
                                                    Edit
                                                </a>
                                                <form action="{{ route('programs.destroy', $program) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="text-red-600 hover:text-red-700"
                                                            onclick="return confirm('Hapus program ini?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500">
                                Belum ada program kerja. Klik "Tambah Program" untuk membuat program baru.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
