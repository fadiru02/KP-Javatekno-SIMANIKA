<div>
    {{-- ================= HERO ================= --}}
    <section class="bg-gradient-to-b from-slate-50 to-white">
        <div class="max-w-6xl mx-auto px-6 py-24 text-center">
            <span class="inline-block mb-4 px-4 py-1 rounded-full bg-indigo-50 text-indigo-600 text-sm font-medium">
                Program Magang Javatekno Mitra Solusi {{ date('Y') }}
            </span>
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 leading-tight">
                Mulai Karir Teknologi Anda <br class="hidden md:block">
                Bersama <span class="text-indigo-600">Javatekno Mitra Solusi</span>
            </h1>
            <p class="mt-6 text-lg text-slate-600 max-w-2xl mx-auto">
                Dapatkan pengalaman kerja riil, bimbingan dari mentor profesional, dan kesempatan mengerjakan proyek teknologi nyata untuk mengasah skill Anda.
            </p>
            <div class="mt-8 flex justify-center gap-4">
                {{-- Menggunakan route('register') sesuai dengan routes/web.php --}}
                <a href="{{ route('javatekno.register') }}"
                   class="px-6 py-3 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 transition">
                    Daftar Magang Sekarang
                </a>
                <a href="#tentang-program"
                   class="px-6 py-3 rounded-lg border border-slate-300 text-slate-700 font-medium hover:bg-slate-50 transition">
                    Informasi Program
                </a>
            </div>
        </div>
    </section>

    {{-- ================= FOOTER ================= --}}
    <footer class="py-10 bg-slate-900">
        <div class="max-w-6xl mx-auto px-6 text-center text-slate-400 text-sm">
            &copy; {{ date('Y') }} JavaTekno Internship Program. Seluruh hak cipta dilindungi.
        </div>
    </footer>
</div>