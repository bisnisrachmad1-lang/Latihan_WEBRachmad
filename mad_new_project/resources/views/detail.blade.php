<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Produk</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-black via-gray-900 to-gray-800 text-gray-100 min-h-screen">

  <!-- Header -->
  <header class="bg-gray-900/80 backdrop-blur-md py-5 border-b border-gray-700 text-center shadow-lg">
    <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-500 via-cyan-400 to-orange-400">
      🔎 Detail Produk
    </h1>
  </header>

  <!-- Konten Utama -->
  <main class="max-w-5xl mx-auto bg-gray-800/80 border border-gray-700 rounded-3xl shadow-2xl mt-10 overflow-hidden">
    <div class="md:flex">
      <!-- Gambar -->
      <div class="md:w-1/2">
        <img src="{{ asset($detail['foto']) }}" alt="{{ $detail['nama'] }}" class="w-full h-96 object-cover">
      </div>

      <!-- Deskripsi -->
      <div class="md:w-1/2 p-8">
        <h2 class="text-3xl font-bold text-gray-100 mb-3">{{ $detail['nama'] }}</h2>
        <p class="text-gray-400 mb-5 leading-relaxed">{{ $detail['deskripsi'] }}</p>
        <p class="text-2xl font-bold text-orange-400 mb-6">{{ $detail['harga'] }}</p>

        <!-- Tombol Aksi -->
        <div class="flex gap-4">
          <a href="{{ route('produk') }}" 
             class="bg-gray-700 hover:bg-gray-600 text-gray-100 px-5 py-2 rounded-lg font-medium transition">
            ⬅ Kembali
          </a>

          <!-- Tombol Beli Sekarang (Sudah diarahkan ke halaman transaksi) -->
          <a href="{{ route('produk.beli', $id) }}" 
             class="bg-gradient-to-r from-blue-600 to-orange-500 hover:scale-105 text-white px-6 py-2 rounded-lg font-semibold shadow-lg transition duration-300">
            🛒 Beli Sekarang
          </a>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="text-center text-gray-500 py-6 mt-10">
    © {{ date('Y') }} Create by <span class="text-orange-400 font-semibold">Preystar Anjay 😎</span>
  </footer>

</body>
</html>
