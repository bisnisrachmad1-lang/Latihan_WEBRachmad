<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nota Transaksi | Mahasiswa Store</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-black via-gray-900 to-gray-800 text-gray-100 min-h-screen font-sans">

  <main class="max-w-2xl mx-auto mt-16 bg-gray-800/80 border border-gray-700 rounded-2xl shadow-2xl p-8 text-center">
    <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-500 via-cyan-400 to-orange-400 mb-6">🧾 Nota Transaksi</h1>

    <div class="text-left space-y-3">
      <p><span class="font-semibold text-gray-300">Nama Pembeli:</span> {{ $transaksi['nama_pembeli'] }}</p>
      <p><span class="font-semibold text-gray-300">Alamat:</span> {{ $transaksi['alamat'] }}</p>
      <p><span class="font-semibold text-gray-300">Produk:</span> {{ $transaksi['produk'] }}</p>
      <p><span class="font-semibold text-gray-300">Jumlah:</span> {{ $transaksi['jumlah'] }}</p>
      <p><span class="font-semibold text-gray-300">Metode:</span> {{ $transaksi['metode'] }}</p>
      <p class="text-xl font-bold text-orange-400">Total: Rp {{ number_format($transaksi['total'], 0, ',', '.') }}</p>
    </div>

    <a href="{{ route('produk') }}" 
       class="inline-block mt-8 bg-gradient-to-r from-blue-600 to-orange-500 text-white font-semibold px-6 py-3 rounded-lg shadow-lg hover:scale-105 transition">
       ⬅ Kembali ke Produk
    </a>
  </main>
</body>
</html>
