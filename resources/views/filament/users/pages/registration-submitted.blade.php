<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pendaftaran Terkirim</title>

    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-gray-50 flex items-center justify-center">

    <div class="w-full max-w-lg px-6">
        <div class="bg-white rounded-2xl shadow-sm border p-8 text-center">

            <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-green-100">
                <svg
                    class="h-8 w-8 text-green-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M5 13l4 4L19 7"
                    />
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-gray-900">
                Pendaftaran Terkirim
            </h1>

            <p class="mt-4 text-gray-600">
                Pendaftaran kamu telah berhasil dikirim.
            </p>

            <p class="mt-2 text-gray-600">
                Data pendaftaran akan diperiksa oleh admin.
                Hasil persetujuan akan dikirim melalui email.
            </p>

            <div class="mt-6 rounded-lg bg-blue-50 p-4 text-sm text-blue-700">
                Silakan tunggu konfirmasi dari admin sebelum melakukan login.
            </div>

            <a
                href="{{ url('/users/login') }}"
                class="mt-6 inline-block rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
            >
                Kembali ke Login
            </a>

        </div>
    </div>

</body>
</html>