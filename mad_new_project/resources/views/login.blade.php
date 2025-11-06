<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Rachmad Truck</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-900 via-black to-gray-800 flex items-center justify-center min-h-screen text-gray-100 font-sans">

  <div class="bg-gray-800/80 border border-gray-700 rounded-3xl shadow-2xl backdrop-blur-md p-10 w-96 text-center relative overflow-hidden">
    <!-- Neon border effect -->
    <div class="absolute inset-0 rounded-3xl border-2 border-transparent bg-gradient-to-r from-blue-600 via-cyan-400 to-orange-500 blur opacity-25"></div>
    <div class="relative z-10">

      <h2 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-orange-400 mb-8 drop-shadow-lg">
        🔥Login Rachmad Ah
      </h2>

      <!-- Notifikasi Error -->
      @if(session('error'))
        <div class="bg-red-500/20 text-red-300 rounded-lg p-3 mb-4 border border-red-500/40">
          {{ session('error') }}
        </div>
      @endif

      <!-- Notifikasi Sukses -->
      @if(session('success'))
        <div class="bg-green-500/20 text-green-300 rounded-lg p-3 mb-4 border border-green-500/40">
          {{ session('success') }}
        </div>
      @endif

      <!-- Form Login -->
      <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
        @csrf
        <input type="text" name="username" placeholder="Username"
               class="w-full rounded-lg bg-gray-900 border border-gray-700 px-4 py-3 text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <input type="password" name="password" placeholder="Password"
               class="w-full rounded-lg bg-gray-900 border border-gray-700 px-4 py-3 text-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500">

        <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-orange-500 text-white font-semibold py-3 rounded-lg shadow-lg hover:scale-105 transition">
          🚀 Masuk Sekarang
        </button>
      </form>

      <!-- Keterangan Username & Password -->
      <div class="mt-6 bg-gray-900/60 border border-gray-700 rounded-lg p-4 text-sm text-gray-400">
        <p class="text-gray-300 font-semibold mb-1">💡 Gunakan Username dan Password dibawah :</p>
        <p><span class="text-blue-400 font-semibold">Username:</span>rachmad</p>
        <p><span class="text-orange-400 font-semibold">Password:</span>toko kendaraan</p>
      </div>

      <!-- Link Kembali -->
      <a href="{{ route('beranda') }}" 
         class="block mt-6 text-sm text-gray-400 hover:text-orange-400 transition">
         ⬅ Kembali ke Beranda
      </a>

    </div>
  </div>

</body>
</html>
