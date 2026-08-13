<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Header Section (Native Filament) --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-gray-200 dark:border-gray-800 pb-5">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Manage your organization's public identity, branding, and contact details.
                </p>
            </div>
            <div class="flex shrink-0 items-center gap-3">
                <x-filament::button wire:click="save" size="sm">
                    Save Changes
                </x-filament::button>
            </div>
        </div>

        {{-- Layout Grid 2 Kolom --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-5 items-start">

            {{-- Form Section (Native) --}}
            <div class="lg:col-span-3">
                <x-filament::section heading="Company Information">
                    {{ $this->profileForm }}
                </x-filament::section>
            </div>

            {{-- Preview Card Section (Native) --}}
            <div class="lg:col-span-2 lg:sticky lg:top-6 space-y-3">
                <x-filament::section heading="Live Preview">
                    <div class="flex flex-col items-center text-center p-4 gap-6">

                        {{-- Avatar / Logo Perusahaan --}}
                        @php
                            $logoUrl = $company->getFirstMediaUrl('logo');
                        @endphp

                        @if ($logoUrl)
                            <div class="relative flex h-28 w-28 shrink-0 overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-2 shadow-sm">
                                <img src="{{ $logoUrl }}" alt="Logo" class="h-full w-full object-contain">
                            </div>
                        @else
                            <div class="flex h-24 w-24 items-center justify-center rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                                <x-heroicon-o-building-office class="w-8 h-8 text-gray-400 dark:text-gray-600" />
                            </div>
                        @endif

                        {{-- Identitas Utama --}}
                        <div class="space-y-1">
                            <h3 class="text-lg font-semibold tracking-tight text-gray-950 dark:text-white">
                                {{ $data['name'] ?? 'Company Name' }}
                            </h3>
                            @if (!empty($data['website']))
                                <a href="{{ $data['website'] }}" target="_blank"
                                    class="inline-flex items-center text-xs font-medium text-primary-600 dark:text-primary-400 hover:underline gap-1">
                                    {{ $data['website'] }}
                                    <x-heroicon-m-arrow-up-right class="w-3 h-3" />
                                </a>
                            @endif
                        </div>

                        <hr class="w-full border-gray-100 dark:border-gray-800">

                        {{-- Daftar Informasi Kontak --}}
                        <div class="w-full flex flex-col gap-4 text-left text-sm">
                            @php
                                $fields = [
                                    ['icon' => 'o-envelope', 'key' => 'email', 'placeholder' => 'company@example.com'],
                                    ['icon' => 'o-phone', 'key' => 'phone', 'placeholder' => '+62 xxx-xxxx-xxxx'],
                                    ['icon' => 'o-map-pin', 'key' => 'address', 'placeholder' => 'Company Address'],
                                ];
                            @endphp

                            @foreach ($fields as $field)
                                @php
                                    $hasValue = !empty($data[$field['key']]);
                                @endphp
                                <div class="flex items-start gap-3">
                                    <div class="flex shrink-0 w-8 h-8 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-800 items-center justify-center">
                                        <x-dynamic-component :component="'heroicon-' . $field['icon']"
                                            class="w-4 h-4 {{ $hasValue ? 'text-gray-600 dark:text-gray-400' : 'text-gray-300 dark:text-gray-700' }}" />
                                    </div>
                                    <div class="grid gap-0.5 pt-0.5">
                                        <span class="text-[10px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">{{ $field['key'] }}</span>
                                        <span class="leading-snug {{ $hasValue ? 'text-gray-700 dark:text-gray-300 font-medium' : 'text-gray-400 dark:text-gray-600 italic' }}">
                                            {{ $data[$field['key']] ?? $field['placeholder'] }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </x-filament::section>
            </div>

        </div>
    </div>
</x-filament-panels::page>
