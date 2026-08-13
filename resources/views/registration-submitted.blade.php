<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Berhasil Dikirim</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-auto p-8 bg-white rounded-2xl shadow-lg text-center">
        <div class="flex justify-center mb-4">
            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
        </div>

        <h1 class="text-xl font-semibold text-gray-800 mb-2">
            Registrasi Berhasil Dikirim
        </h1>

        <p class="text-gray-500 mb-6">
            Akun Anda sedang menunggu persetujuan Admin. Kami akan menginformasikan
            melalui email setelah akun Anda disetujui.
        </p>

        <a href="{{ \Filament\Facades\Filament::getPanel('users')->getLoginUrl() }}"
           class="inline-block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-4 rounded-lg transition">
            Kembali ke Halaman Login
        </a>
    </div>
</body>
</html>