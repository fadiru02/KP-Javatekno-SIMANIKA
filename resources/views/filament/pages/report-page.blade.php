<x-filament-panels::page>
    <x-filament::section>
        <form>
            {{ $this->form }}
        </form>
    </x-filament::section>

    <div style="display: flex; flex-direction: column; gap: 1rem; margin-top: 0.5rem;">
        
        @forelse ($this->reports as $report)
            <x-filament::section>
                <x-slot name="heading">
                    <div style="display: flex; flex-direction: column; gap: 2px;">
                        <span style="font-size: 10px; font-weight: bold; text-transform: uppercase; tracking: 0.05em; color: var(--primary-600);">
                            Nama Tugas
                        </span>
                        <h3 style="font-size: 1rem; font-weight: 700; line-height: 1.3; color: var(--gray-900);">
                            {{ $report->task?->name ?? 'Task Terhapus' }}
                        </h3>
                    </div>
                </x-slot>

                <x-slot name="headerEnd">
                    @if($report->team)
                        <span style="font-size: 11px; padding: 3px 10px; background-color: rgba(59, 130, 246, 0.1); color: rgb(59, 130, 246); border-radius: 6px; font-weight: 600; border: 1px solid rgba(59, 130, 246, 0.2);">
                            👥 Tim: {{ $report->team->name }}
                        </span>
                    @else
                        <span style="font-size: 11px; padding: 3px 10px; background-color: rgba(147, 51, 234, 0.1); color: rgb(147, 51, 234); border-radius: 6px; font-weight: 600; border: 1px solid rgba(147, 51, 234, 0.2);">
                            👤 Individu
                        </span>
                    @endif
                </x-slot>

                <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-top: 0.2rem; font-size: 13px;">
                    
                    <div style="background-color: rgba(34, 197, 94, 0.03); border-left: 4px solid #22c55e; padding: 8px 12px; border-radius: 0 8px 8px 0; display: flex; flex-direction: column; gap: 2px;">
                        <h4 style="font-weight: 700; color: #16a34a; display: flex; align-items: center; gap: 6px; font-size: 12px; text-transform: uppercase; tracking: 0.02em;">
                            <span>✅</span> Aktivitas yang Dilakukan
                        </h4>
                        <p style="color: #374151; dark:color: #cbd5e1; margin: 0; white-space: pre-line; line-height: 1.4;">
                            {{ $report->aktivitas }}
                        </p>
                    </div>

                    <div style="background-color: rgba(245, 158, 11, 0.03); border-left: 4px solid #f59e0b; padding: 8px 12px; border-radius: 0 8px 8px 0; display: flex; flex-direction: column; gap: 2px;">
                        <h4 style="font-weight: 700; color: #d97706; display: flex; align-items: center; gap: 6px; font-size: 12px; text-transform: uppercase; tracking: 0.02em;">
                            <span>⚠️</span> Kendala / Hambatan
                        </h4>
                        <p style="color: {{ $report->kendala ? '#374151' : '#9ca3af' }}; margin: 0; white-space: pre-line; font-style: {{ $report->kendala ? 'normal' : 'italic' }}; line-height: 1.4;">
                            {{ $report->kendala ?? 'Tidak ada kendala lapangan.' }}
                        </p>
                    </div>

                    <div style="background-color: rgba(59, 130, 246, 0.03); border-left: 4px solid #3b82f6; padding: 8px 12px; border-radius: 0 8px 8px 0; display: flex; flex-direction: column; gap: 2px;">
                        <h4 style="font-weight: 700; color: #2563eb; display: flex; align-items: center; gap: 6px; font-size: 12px; text-transform: uppercase; tracking: 0.02em;">
                            <span>🚀</span> Rencana Selanjutnya (Next Steps)
                        </h4>
                        <p style="color: {{ $report->next_steps ? '#374151' : '#9ca3af' }}; margin: 0; white-space: pre-line; font-style: {{ $report->next_steps ? 'normal' : 'italic' }}; line-height: 1.4;">
                            {{ $report->next_steps ?? 'Belum ada rencana lanjutan.' }}
                        </p>
                    </div>

                </div>

                <x-slot name="footer">
                    <div style="display: flex; justify-content: space-between; font-size: 11px; color: #6b7280; font-weight: 500;">
                        <span>Kiriman Oleh: <strong style="color: #374151;">{{ $report->user?->name }}</strong></span>
                        <span style="display: flex; align-items: center; gap: 4px;">📅 {{ \Carbon\Carbon::parse($report->tanggal)->translatedFormat('d F Y') }}</span>
                    </div>
                </x-slot>
            </x-filament::section>
        @empty
            <div style="text-align: center; padding: 2.5rem 0; border: 2px dashed #cbd5e1; border-radius: 12px; color: #6b7280;">
                <p style="font-size: 1.8rem; margin-bottom: 0.2rem;">📋</p>
                <h3 style="font-weight: 600; font-size: 14px; color: #374151;">Tidak ada laporan ditemukan</h3>
                <p style="font-size: 12px; margin-top: 2px;">Silakan sesuaikan kembali filter kombinasi task atau tanggal Anda.</p>
            </div>
        @endforelse

    </div>
</x-filament-panels::page>