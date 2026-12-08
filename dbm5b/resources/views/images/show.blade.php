<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Gambar - CBIR</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-blue-600 text-white px-8 py-4 shadow">
        <a href="{{ route('images.index') }}" class="text-xl font-bold">CBIR Gambar</a>
    </nav>

    <div class="max-w-3xl mx-auto py-8 px-4">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}" class="w-full max-h-96 object-cover">
            <div class="p-6 space-y-3">
                <h1 class="text-2xl font-bold text-gray-800">{{ $image->name }}</h1>
                <p class="text-gray-600">{{ $image->description }}</p>
                <p class="text-xs text-gray-400">Lokasi file: storage/{{ $image->image_path }}</p>

                <hr>

                @if($image->features)
                    <p class="text-gray-800"><strong>Jumlah fitur:</strong> {{ count($image->features) }}</p>
                    <p class="text-gray-800"><strong>10 fitur pertama:</strong></p>
                    <code class="block bg-gray-100 p-3 rounded text-sm text-pink-700 break-all">
                        {{ implode(', ', array_slice($image->features, 0, 10)) }} ...
                    </code>
                @else
                    <p class="text-red-600 font-medium">Fitur belum diekstrak. Klik "Reindex Fitur" di halaman daftar.</p>
                @endif

                <div class="pt-4">
                    <a href="{{ route('images.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold px-5 py-2 rounded">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
