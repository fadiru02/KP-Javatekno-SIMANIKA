<x-filament-panels::page>

    @php
        $users = $this->getPendingUsers();
    @endphp

    <style>
        .approval-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .approval-card {
            display: grid;
            grid-template-columns: 1fr 260px;
            gap: 24px;
            align-items: flex-start;
        }

        .approval-content {
            width: 100%;
        }

        .approval-name {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }

        .approval-email {
            margin: 6px 0 20px;
            color: #6b7280;
        }

        .approval-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 24px;
        }

        .approval-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .approval-item strong {
            color: #6b7280;
            font-size: 13px;
        }

        .approval-sidebar {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .cv-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
        }

        .cv-icon {
            font-size: 52px;
            margin-bottom: 12px;
        }

        .cv-title {
            font-weight: 600;
            margin-bottom: 16px;
        }

        .cv-empty {
            border: 1px dashed #d1d5db;
            border-radius: 12px;
            padding: 32px 16px;
            text-align: center;
            color: #9ca3af;
        }

        .approval-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .approval-actions .fi-btn {
            width: 100%;
            justify-content: center;
        }

        @media (max-width: 900px) {
            .approval-card {
                grid-template-columns: 1fr;
            }

            .approval-grid {
                grid-template-columns: 1fr;
            }

            .approval-sidebar {
                width: 100%;
            }
        }
    </style>

    @if ($users->isEmpty())
        <x-filament::section>
            <div style="text-align:center;padding:48px 24px;">
                <div style="font-size:48px;">📋</div>

                <h2 style="margin-top:12px;font-size:20px;font-weight:600;">
                    Tidak ada yang mendaftar
                </h2>

                <p style="color:#6b7280;">
                    Belum ada pendaftaran magang yang menunggu persetujuan.
                </p>
            </div>
        </x-filament::section>
    @else
        <div class="approval-list">

            @foreach ($users as $user)
                <x-filament::section>

                    <div class="approval-card">

                        {{-- KIRI --}}
                        <div class="approval-content">

                            <h2 class="approval-name">
                                {{ $user->name }}
                            </h2>

                            <p class="approval-email">
                                {{ $user->email }}
                            </p>

                            <div class="approval-grid">

                                <div class="approval-item">
                                    <strong>Posisi</strong>
                                    <span>{{ $user->detailUser?->position ?? '-' }}</span>
                                </div>

                                <div class="approval-item">
                                    <strong>Team</strong>
                                    <span>{{ $user->teams->first()?->name ?? '-' }}</span>
                                </div>

                                <div class="approval-item">
                                    <strong>Pendidikan</strong>
                                    <span>{{ $user->detailUser?->pendidikan ?? '-' }}</span>
                                </div>

                                <div class="approval-item">
                                    <strong>Institusi</strong>
                                    <span>{{ $user->detailUser?->institusi ?? '-' }}</span>
                                </div>

                                <div class="approval-item">
                                    <strong>Semester</strong>
                                    <span>{{ $user->detailUser?->semester ?? '-' }}</span>
                                </div>

                                <div class="approval-item">
                                    <strong>Preferensi</strong>
                                    <span>{{ $user->detailUser?->preferensi_kerja ?? '-' }}</span>
                                </div>

                                <div class="approval-item" style="grid-column: span 2;">
                                    <strong>Durasi Magang</strong>

                                    @if ($user->detailUser?->start_date && $user->detailUser?->end_date)
                                        <span>
                                            {{ \Carbon\Carbon::parse($user->detailUser->start_date)->translatedFormat('d M Y') }}
                                            -
                                            {{ \Carbon\Carbon::parse($user->detailUser->end_date)->translatedFormat('d M Y') }}
                                        </span>
                                    @else
                                        <span>-</span>
                                    @endif
                                </div>

                            </div>

                        </div>

                        {{-- KANAN --}}
                        <div class="approval-sidebar">

                            @if ($user->detailUser?->file)

                                <div class="cv-card">

                                    <div class="cv-icon">
                                        📄
                                    </div>

                                    <div class="cv-title">
                                        File CV
                                    </div>

                                    <x-filament::button
                                        tag="a"
                                        href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($user->detailUser->file) }}"
                                        target="_blank"
                                        color="gray"
                                        style="width:100%;"
                                    >
                                        Lihat CV
                                    </x-filament::button>

                                </div>

                            @else

                                <div class="cv-empty">
                                    CV belum diunggah
                                </div>

                            @endif

                            <div class="approval-actions">

                                <x-filament::button
                                    color="success"
                                    wire:click="approve({{ $user->id }})"
                                >
                                    Approve
                                </x-filament::button>

                                <x-filament::button
                                    color="danger"
                                    wire:click="reject({{ $user->id }})"
                                >
                                    Reject
                                </x-filament::button>

                            </div>

                        </div>

                    </div>

                </x-filament::section>
            @endforeach

        </div>
    @endif

</x-filament-panels::page>