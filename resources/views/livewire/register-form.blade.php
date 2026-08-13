<div class="p-16">
    <x-ui.card class="max-w-4xl mx-auto">
        <x-slot name="header">
            <x-ui.heading>Detail Profil</x-ui.heading>
            <x-ui.text class="opacity-60">Lengkapi data dirimu untuk melamar magang</x-ui.text>
        </x-slot>
        @if ($successMessageVisible)
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                Pendaftaran magang berhasil dikirim. Silakan menunggu proses verifikasi dari admin.
            </div>
        @endif

        <form wire:submit="save" class="space-y-8">

            {{-- Posisi Magang --}}
            <div>
                <x-ui.heading size="sm" class="mb-3">
                    Posisi Magang
                </x-ui.heading>

                <x-ui.input
                    wire:model="position"
                    label="Posisi yang Dilamar"
                    placeholder="Contoh: Backend Developer Intern"
                    :error="$errors->first('position')"
                />
            </div>

            {{-- Durasi Magang --}}
            <div>
                <x-ui.heading size="sm" class="mb-3">
                    Durasi Magang
                </x-ui.heading>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <x-ui.input
                        type="date"
                        wire:model="start_date"
                        label="Tanggal Mulai"
                        :error="$errors->first('start_date')"
                    />

                    <x-ui.input
                        type="date"
                        wire:model="end_date"
                        label="Tanggal Selesai"
                        :error="$errors->first('end_date')"
                    />
                </div>

                @if($start_date && $end_date)
                    <div class="mt-3 rounded-lg bg-gray-50 p-3 text-sm text-gray-600">
                        Periode magang dipilih dari
                        <strong>{{ \Carbon\Carbon::parse($start_date)->translatedFormat('d F Y') }}</strong>
                        sampai
                        <strong>{{ \Carbon\Carbon::parse($end_date)->translatedFormat('d F Y') }}</strong>.
                    </div>
                @endif
            </div>

            <hr class="my-6 border-gray-200">

            {{-- Informasi Akun --}}
            <div>
                <x-ui.heading size="sm" class="mb-3">
                    Informasi Akun
                </x-ui.heading>

                <div class="space-y-4">

                    <x-ui.input
                        wire:model="name"
                        label="Nama Lengkap"
                        placeholder="Masukkan nama lengkap Anda"
                        :error="$errors->first('name')"
                    />

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                        <x-ui.input
                            type="email"
                            wire:model="email"
                            label="Alamat Email"
                            placeholder="nama@email.com"
                            :error="$errors->first('email')"
                        />

                        <x-ui.input
                            type="password"
                            wire:model="password"
                            label="Kata Sandi"
                            placeholder="Minimal 8 karakter"
                            :error="$errors->first('password')"
                        />

                    </div>

                </div>
            </div>

            <hr class="my-6 border-gray-200">

            {{-- Data Pribadi --}}
            <div>

                <x-ui.heading size="sm" class="mb-3">
                    Data Pribadi
                </x-ui.heading>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                    <x-ui.input
                        wire:model="phone"
                        label="Nomor Telepon"
                        placeholder="08xxxxxxxxxx"
                        :error="$errors->first('phone')"
                    />

                    <x-ui.input
                        wire:model="address"
                        label="Alamat"
                        placeholder="Alamat domisili"
                        :error="$errors->first('address')"
                    />

                </div>

            </div>

            <hr class="my-6 border-gray-200">

            {{-- Data Pendidikan --}}
            <div>

                <x-ui.heading size="sm" class="mb-3">
                    Data Pendidikan
                </x-ui.heading>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                    <x-ui.input
                        wire:model="pendidikan"
                        label="Jenjang Pendidikan"
                        placeholder="Contoh: S1"
                        :error="$errors->first('pendidikan')"
                    />

                    <x-ui.input
                        wire:model="institusi"
                        label="Institusi"
                        placeholder="Nama kampus/sekolah"
                        :error="$errors->first('institusi')"
                    />

                    <x-ui.input
                        wire:model="semester"
                        label="Semester"
                        placeholder="Contoh: 6"
                        :error="$errors->first('semester')"
                    />

                </div>

            </div>

            <hr class="my-6 border-gray-200">

            {{-- Preferensi Kerja --}}
            <div>

                <x-ui.heading size="sm" class="mb-3">
                    Preferensi Kerja
                </x-ui.heading>

                <x-ui.radio.group
                    wire:model="preferensi_kerja"
                    name="preferensi_kerja"
                    label="Metode Kerja"
                    variant="segmented"
                    direction="horizontal"
                    :error="$errors->first('preferensi_kerja')"
                >
                    <x-ui.radio.item value="WFH" label="WFH" />
                    <x-ui.radio.item value="WFO" label="WFO" />
                    <x-ui.radio.item value="Keduanya" label="Keduanya" />
                </x-ui.radio.group>

            </div>

            <hr class="my-6 border-gray-200">

            {{-- Keahlian --}}
            <div>

                <x-ui.heading size="sm" class="mb-3">
                    Keahlian & Pengalaman
                </x-ui.heading>

                <div class="space-y-4">

                    <x-ui.textarea
                        wire:model="skills"
                        label="Keahlian"
                        rows="3"
                        placeholder="Contoh: PHP, Laravel, MySQL, Tailwind CSS"
                        :error="$errors->first('skills')"
                    />

                    <x-ui.textarea
                        wire:model="prestasi"
                        label="Prestasi"
                        rows="3"
                        placeholder="Tuliskan prestasi yang pernah diraih"
                        :error="$errors->first('prestasi')"
                    />

                    <x-ui.textarea
                        wire:model="project"
                        label="Project"
                        rows="3"
                        placeholder="Ceritakan project yang pernah dikerjakan"
                        :error="$errors->first('project')"
                    />

                </div>

            </div>

            <hr class="my-6 border-gray-200">

            {{-- Upload CV --}}
            <div>

                <x-ui.heading size="sm" class="mb-3">
                    Upload Curriculum Vitae (CV)
                </x-ui.heading>

                <div class="space-y-3">

                    <x-ui.input
                        type="file"
                        wire:model="file"
                        label="Pilih File CV"
                        :error="$errors->first('file')"
                    />

                    <div class="rounded-lg bg-gray-50 p-3 text-sm text-gray-600">
                        Unggah Curriculum Vitae dalam format <strong>PDF</strong> sesuai ketentuan yang berlaku.
                    </div>

                    <div wire:loading wire:target="file" class="text-sm text-primary-600">
                        Mengunggah file...
                    </div>

                </div>

            </div>

            <div class="flex justify-end border-t border-black/10 pt-4 dark:border-white/10">

                <x-ui.button
                    type="submit"
                    variant="primary"
                    wire:loading.attr="disabled"
                    wire:target="save,file"
                >
                    <span wire:loading.remove wire:target="save">
                        Kirim Pendaftaran
                    </span>

                    <span wire:loading wire:target="save">
                        Menyimpan...
                    </span>
                </x-ui.button>

            </div>

        </form>
    </x-ui.card>
</div>