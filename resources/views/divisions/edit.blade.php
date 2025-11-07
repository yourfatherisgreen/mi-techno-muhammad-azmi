<!DOCTYPE html>
<html>
<head>
    <title>Edit Divisi (Debug)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-xl font-bold mb-4">Edit Divisi</h1>

        <form method="POST" action="{{ route('divisions.update', $division) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-2 font-semibold">Nama Divisi</label>
                <input type="text" name="name" value="{{ old('name', $division->name) }}" class="border rounded w-full p-2">
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">Deskripsi</label>
                <textarea name="description" class="border rounded w-full p-2">{{ old('description', $division->description) }}</textarea>
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('divisions.index') }}" class="ml-2 text-gray-600 hover:text-gray-800">Batal</a>
        </form>
    </div>
</body>
</html>
