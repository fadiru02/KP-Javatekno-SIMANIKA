@php
    $companyName = cache()->remember('company_name', 3600, fn() => \App\Models\Company::first()?->name ?? 'Javatekno');
    $companyLogo = cache()->remember('company_logo', 3600, fn() => \App\Models\Company::first()?->getFirstMediaUrl('logo') ?: asset('images/logo.svg'));
@endphp

<nav class="bg-white dark:bg-zinc-950 border-b border-zinc-200 dark:border-zinc-800 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            
            {{-- Bagian Kiri: Logo & Navigasi Menggunakan Sub-Komponen Sheaf UI --}}
            <div class="flex items-center gap-x-6">
                <a href="/" class="flex items-center gap-x-3 text-xl font-bold text-zinc-900 dark:text-zinc-50 tracking-tight flex-shrink-0">
                    @if($companyLogo)
                        <img src="{{ $companyLogo }}" alt="{{ $companyName }}" class="h-8 w-auto object-contain">
                    @endif
                    <span>{{ $companyName }}</span>
                </a>

                <x-ui.navbar class="hidden sm:flex">
                    <x-ui.navbar.item 
                        href="/javatekno" 
                        label="Home" 
                        icon="home"
                    />
                </x-ui.navbar>
            </div>

            {{-- Bagian Kanan: Tombol Aksi (Desktop) --}}
            <div class="hidden sm:flex sm:items-center space-x-3">
                @auth
                    <x-ui.button variant="outline" href="/javatekno/users" size="sm">
                        Ke Panel Akun
                    </x-ui.button>
                @else
                    <x-ui.button variant="outline" href="/javatekno/login" size="sm">
                        Masuk
                    </x-ui.button>
                    
                    {{-- Disesuaikan menggunakan route('register') sesuai rute Laravel Anda --}}
                    <x-ui.button variant="primary" href="{{ route('javatekno.register') }}" size="sm">
                        Daftar Magang
                    </x-ui.button>
                @endauth
            </div>

            {{-- Hamburger Menu untuk Layar Mobile (Alpine.js) --}}
            <div class="-mr-2 flex items-center sm:hidden" x-data="{ open: false }">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-zinc-400 hover:text-zinc-500 hover:bg-zinc-100 dark:hover:bg-zinc-900 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div x-show="open" @click.away="open = false" x-transition class="absolute top-16 left-0 w-full bg-white dark:bg-zinc-950 border-b border-zinc-200 dark:border-zinc-800 px-4 py-3 space-y-1 sm:hidden shadow-lg z-50">
                    <x-ui.navbar class="flex flex-col items-stretch gap-y-1 py-2">
                        <x-ui.navbar.item href="/javatekno" label="Home" class="w-full justify-start px-3 py-2" />
                    </x-ui.navbar>
                    
                    <hr class="border-zinc-100 dark:border-zinc-800 my-2" />
                    
                    <div class="flex flex-col gap-y-2 px-3 pb-2">
                        @auth
                            <x-ui.button variant="outline" href="/javatekno/users" class="w-full">Ke Panel Akun</x-ui.button>
                        @else
                            <x-ui.button variant="outline" href="/javatekno/login" class="w-full">Masuk</x-ui.button>
                            <x-ui.button variant="primary" href="{{ route('javatekno.register') }}" class="w-full">Daftar Magang</x-ui.button>
                        @endauth
                    </div>
                </div>
            </div>

        </div>
    </div>
</nav>