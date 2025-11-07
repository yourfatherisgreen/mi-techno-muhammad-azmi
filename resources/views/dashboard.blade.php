<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Card Divisi -->
            <div class="bg-white shadow rounded-lg p-4">
                <h2 class="text-xl font-semibold mb-2">Kelola Divisi</h2>
                <p class="text-gray-600 mb-3">Tambah, edit, atau hapus data divisi.</p>
                <a href="{{ route('divisions.index') }}" 
                   class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Buka
                </a>
            </div>

            <!-- Card Program -->
            <div class="bg-white shadow rounded-lg p-4">
                <h2 class="text-xl font-semibold mb-2">Kelola Program Kerja</h2>
                <p class="text-gray-600 mb-3">Atur program kerja berdasarkan divisi.</p>
                <a href="{{ route('programs.index') }}" 
                   class="inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Buka
                </a>
            </div>

            <!-- Card Galeri -->
            <div class="bg-white shadow rounded-lg p-4">
                <h2 class="text-xl font-semibold mb-2">Kelola Galeri</h2>
                <p class="text-gray-600 mb-3">Kelola foto kegiatan & dokumentasi.</p>
                <a href="{{ route('galleries.index') }}" 
                   class="inline-block bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                    Buka
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
