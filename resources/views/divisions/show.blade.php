<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $division->name }}
            </h2>
            <a href="{{ route('divisions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6">
                    <!-- Description -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Deskripsi</h3>
                        <p class="text-gray-600">{{ $division->description ?: 'Belum ada deskripsi' }}</p>
                    </div>

                    <!-- Programs Section -->
                    <div class="mb-8">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Program Kerja</h3>
                            <button onclick="toggleModal('addProgramModal')" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                Tambah Program
                            </button>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            @if($division->programs->count() > 0)
                                <ul class="space-y-2">
                                    @foreach($division->programs as $program)
                                        <li class="bg-white p-3 rounded shadow-sm">
                                            <div class="flex justify-between items-start mb-2">
                                                <h4 class="font-medium text-gray-900">{{ $program->name }}</h4>
                                                <form action="{{ route('programs.destroy', $program) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Hapus program ini?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                            @if($program->description)
                                                <p class="text-gray-600 text-sm">{{ $program->description }}</p>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-gray-500 text-center py-4">Belum ada program kerja</p>
                            @endif
                        </div>
                    </div>

                    <!-- Gallery Section -->
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Galeri</h3>
                            <button onclick="toggleModal('addGalleryModal')" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                Tambah Foto
                            </button>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @forelse($division->galleries as $gallery)
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $gallery->image_path) }}" 
                                         alt="Gallery Image" 
                                         class="w-full h-48 object-cover rounded">
                                    <form action="{{ route('galleries.destroy', $gallery) }}" method="POST" class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm" onclick="return confirm('Hapus foto ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <div class="col-span-full text-center py-8 text-gray-500">
                                    Belum ada foto
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Program Modal -->
    <div id="addProgramModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Tambah Program Kerja</h3>
                <form action="{{ route('divisions.programs.store', $division) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Program</label>
                        <input type="text" name="name" id="name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="toggleModal('addProgramModal')" class="bg-gray-500 text-white px-4 py-2 rounded text-sm">Batal</button>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded text-sm">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Gallery Modal -->
    <div id="addGalleryModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Tambah Foto</h3>
                <form action="{{ route('divisions.galleries.store', $division) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Pilih Foto</label>
                        <input type="file" name="images[]" multiple accept="image/*" required class="mt-1 block w-full">
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="toggleModal('addGalleryModal')" class="bg-gray-500 text-white px-4 py-2 rounded text-sm">Batal</button>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded text-sm">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
            } else {
                modal.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>
