<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rachmad Truck</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-black via-gray-900 to-gray-800 text-gray-100 min-h-screen">

  <header class="sticky top-0 bg-gray-900/80 backdrop-blur-md border-b border-gray-700 py-4 shadow-lg text-center">
    <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-500 via-cyan-400 to-orange-400">🛒 Rachmad Truck</h1>
  </header>

  <main class="max-w-6xl mx-auto py-10 px-6 grid sm:grid-cols-2 md:grid-cols-3 gap-8">
    @foreach ($produk as $p)
      <div class="bg-gray-800/80 border border-gray-700 rounded-2xl shadow-lg hover:shadow-blue-600/30 hover:-translate-y-2 transition-all duration-300">
        <img src="{{ asset($p['foto']) }}" alt="{{ $p['nama'] }}" class="w-full h-56 object-cover rounded-t-2xl">
        <div class="p-5">
          <h2 class="text-xl font-semibold text-gray-100 mb-2">{{ $p['nama'] }}</h2>
          <p class="text-gray-400 text-sm mb-3">{{ Str::limit($p['deskripsi'], 70) }}</p>
          <p class="text-blue-400 font-bold text-lg mb-4">{{ $p['harga'] }}</p>
          <a href="{{ route('produk.detail', $p['id']) }}" 
             class="inline-block bg-gradient-to-r from-blue-600 to-orange-500 text-white px-4 py-2 rounded-full shadow hover:scale-105 transition">
             🔍 Detail
          </a>
        </div>
      </div>
    @endforeach
  </main>

  <footer class="text-center text-gray-500 py-6">
    © create by Rachmad Ah Ah Ah🔥
  </footer>

</body>
</html>
