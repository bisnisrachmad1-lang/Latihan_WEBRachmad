<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transaksi Pembelian | Mahasiswa Store</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-black via-gray-900 to-gray-800 text-gray-100 min-h-screen font-sans">

  <header class="sticky top-0 bg-gray-900/80 backdrop-blur-md border-b border-gray-700 py-4 shadow-lg flex justify-between items-center px-10">
    <h1 class="text-2xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-500 via-cyan-400 to-orange-400">💳 Transaksi</h1>
    <a href="{{ route('logout') }}"
       class="bg-gradient-to-r from-orange-600 to-red-600 text-white font-semibold px-5 py-2 rounded-lg shadow-lg hover:scale-110 hover:shadow-orange-500/40 transition-all duration-300">
       🚪 Logout
    </a>
  </header>

  <main class="max-w-3xl mx-auto mt-10 bg-gray-800/80 border border-gray-700 rounded-2xl shadow-2xl p-8">
    <div class="text-center mb-6">
      <img src="{{ asset($item['foto']) }}" alt="{{ $item['nama'] }}" class="w-48 mx-auto rounded-xl mb-4 shadow-lg">
      <h2 class="text-3xl font-bold text-orange-400">{{ $item['nama'] }}</h2>
      <p class="text-gray-400">Harga: Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
    </div>

    <form action="{{ route('produk.transaksi', $id) }}" method="POST" class="space-y-5">
      @csrf
      <div>
        <label class="block mb-1 text-gray-300 font-semibold">Nama Pembeli</label>
        <input type="text" name="nama_pembeli" required class="w-full rounded-lg bg-gray-900 border border-gray-700 px-4 py-2 text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block mb-1 text-gray-300 font-semibold">Alamat</label>
        <textarea name="alamat" required class="w-full rounded-lg bg-gray-900 border border-gray-700 px-4 py-2 text-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500"></textarea>
      </div>

      <div>
        <label class="block mb-1 text-gray-300 font-semibold">Jumlah</label>
        <input type="number" name="jumlah" min="1" value="1" required class="w-full rounded-lg bg-gray-900 border border-gray-700 px-4 py-2 text-gray-200 focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block mb-1 text-gray-300 font-semibold">Metode Pembayaran</label>
        <select name="metode" required class="w-full rounded-lg bg-gray-900 border border-gray-700 px-4 py-2 text-gray-200 focus:ring-2 focus:ring-orange-500">
          <option value="">-- Pilih Metode --</option>
          <option value="Transfer Bank">Transfer Bank</option>
          <option value="COD">COD (Bayar di Tempat)</option>
          <option value="E-Wallet">E-Wallet (Dana / Gopay / OVO)</option>
        </select>
      </div>

      <button type="submit"
              class="w-full bg-gradient-to-r from-blue-600 to-orange-500 text-white font-semibold py-3 rounded-lg shadow-lg hover:scale-105 transition">
        🧾 Proses Transaksi
      </button>
    </form>

    <a href="{{ route('produk') }}" class="block mt-6 text-center text-gray-400 hover:text-orange-400 transition">⬅ Kembali ke Produk</a>
  </main>
</body>
</html>
