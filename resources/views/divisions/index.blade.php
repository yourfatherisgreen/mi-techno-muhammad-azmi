<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Divisi') }}
            </h2>
            <a href="{{ route('divisions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Tambah Divisi Baru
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

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($divisions as $division)
                    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2">{{ $division->name }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit($division->description, 100) }}</p>
                            
                            <!-- Program Kerja Section -->
                            <div class="mb-4">
                                <h4 class="font-medium text-gray-700 mb-2">Program Kerja:</h4>
                                <ul class="list-disc pl-5 text-gray-600">
                                    @forelse($division->programs as $program)
                                        <li>{{ $program->name }}</li>
                                    @empty
                                        <li class="text-gray-400">Belum ada program kerja</li>
                                    @endforelse
                                </ul>
                            </div>

                            <!-- Gallery Preview -->
                            <div class="mb-4">
                                <h4 class="font-medium text-gray-700 mb-2">Galeri:</h4>
                                <div class="grid grid-cols-3 gap-2">
                                    @forelse($division->galleries->take(3) as $gallery)
                                        <img src="{{ asset('storage/' . $gallery->image_path) }}" 
                                             alt="Gallery" 
                                             class="w-full h-20 object-cover rounded">
                                    @empty
                                        <div class="col-span-3 text-gray-400 text-sm">
                                            Belum ada foto
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-2 mt-4">
                                <a href="{{ route('divisions.show', $division) }}" 
                                   class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                    Detail
                                </a>
                                <a href="{{ route('divisions.edit', $division) }}" 
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                                    Edit
                                </a>
                                <form action="{{ route('divisions.destroy', $division) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus divisi ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 bg-white overflow-hidden shadow-sm rounded-lg p-6 text-center text-gray-500">
                        Belum ada divisi. Klik "Tambah Divisi Baru" untuk membuat divisi pertama.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
