<x-filament-panels::page>
    <div class="report-page-wrapper" style="display: flex; gap: 1.5rem; align-items: start; width: 100%;">
        <style>
            .preview-container {
                font-family: 'Times New Roman', Times, serif !important;
                font-size: 12pt !important;
                color: black !important;
                line-height: 1.5 !important;
            }

            .preview-container h2,
            .preview-container h3,
            .preview-container p,
            .preview-container span,
            .preview-container b {
                font-family: 'Times New Roman', Times, serif !important;
                color: black !important;
            }

            .preview-container table {
                width: 100% !important;
                border-collapse: collapse !important;
                font-size: 12pt !important;
                font-family: 'Times New Roman', Times, serif !important;
            }

            .preview-container th {
                font-size: 12pt !important;
                font-weight: bold !important;
                padding: 6px 4px !important;
            }

            .preview-container td {
                font-size: 12pt !important;
                padding: 8px 4px !important;
            }

            /* Menjaga teks kecil agar tidak ikut raksasa */
            .preview-container .text-small {
                font-size: 11pt !important;
                color: #4b5563 !important;
            }

            .preview-container .badge-title {
                font-size: 11pt !important;
                font-weight: bold !important;
            }
        </style>

        <div style="flex: 1; max-width: 350px; position: sticky; top: 1rem;">
            <x-filament::section>
                <x-slot name="heading">
                    ⚙️ Filter & Cetak PDF
                </x-slot>

                <form style="display: flex; flex-direction: column; gap: 1rem;">
                    {{ $this->form }}
                    <x-filament::button tag="a" href="{{ route('reports.print', [
    'task_id' => $this->data['task_id'] ?? '',
    'periode' => $this->data['periode'] ?? '',
]) }}" target="_blank" color="success" icon="heroicon-o-arrow-down-tray" style="margin-top: 0.5rem;">
                        Cetak Laporan (PDF)
                    </x-filament::button>
                </form>
            </x-filament::section>
        </div>

        <div style="flex: 2; min-width: 0;">
            <div class="preview-container"
                style="background-color: white; color: black; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border: 1px solid #e5e7eb; border-radius: 8px; padding: 2.5rem; min-height: 297mm;">

                <div style="margin-bottom: 1.5rem;">
                    <div
                        style="display: flex; align-items: center; justify-content: center; gap: 1rem; border-bottom: 3px double #000; padding-bottom: 1rem; margin-bottom: 1rem;">
                        @php
                            $logoUrl = $company->getFirstMediaUrl('logo');
                        @endphp

                        @if ($logoUrl)
                            <img src="{{ $logoUrl }}" alt="Logo"
                                style="height:50px">
                        @else
                            <div
                                style="height: 5rem; width: 5rem; border-radius: 0.75rem; border: 2px dashed #d1d5db; display: flex; align-items: center; justify-content: center; background: #f9fafb;">
                                <x-heroicon-o-building-office style="width: 2rem; height: 2rem; color: #d1d5db;" />
                            </div>
                        @endif


                        <h2
                            style="font-size: 16pt; font-weight: bold; text-transform: uppercase; margin: 0; letter-spacing: 0.5px;">
                            {{ $data['name'] ?? 'Company Name' }}
                        </h2>
                    </div>

                    <div style="text-align: center; padding: 6px 12px;">
                        <h3
                            style="font-size: 14pt; font-weight: bold; text-transform: uppercase; margin: 0; color: #1f2937; letter-spacing: 0.5px;">
                            LAPORAN REKAPITULASI DATA TUGAS
                        </h3>
                        <p style="font-size: 12pt; margin: 4px 0 0 0; color: #4b5563;">System • Auto Generated</p>
                    </div>
                </div>

                <div
                    style="font-size: 12pt; margin-bottom: 1.5rem; display: flex; justify-content: space-between; background: #f9fafb; padding: 8px; border: 1px solid #e5e7eb; border-radius: 4px;">
                    <span>Periode:
                        <b>{{ ucfirst(str_replace('_', ' ', $this->data['periode'] ?? 'bulan_ini')) }}</b></span>
                    <span>Tanggal dibuat: <b>{{ now()->translatedFormat('d F Y H:i') }} WIB</b></span>
                </div>

                <table>
                    <thead>
                        <tr style="border-bottom: 2px solid #000; border-top: 1px solid #000;">
                            <th style="width: 5%;">NO</th>
                            <th style="width: 25%;">TASK / USER</th>
                            <th style="width: 45%;">AKTIVITAS & KENDALA</th>
                            <th style="width: 25%;">TANGGAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (($this->previewReports ?? collect()) as $index => $report)
                            <tr style="border-bottom: 1px dashed #d1d5db; vertical-align: top;">
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <b>{{ $report->task?->name ?? 'Task Terhapus' }}</b><br>
                                    <span class="text-small">Oleh: {{ $report->user?->name }}</span>
                                </td>
                                <td>
                                    <div class="badge-title" style="color: #16a34a;">[AKTIVITAS]</div>
                                    <div style="margin-bottom: 6px;">{{ $report->aktivitas }}</div>

                                    @if($report->kendala)
                                        <div class="badge-title" style="color: #d97706;">[KENDALA]</div>
                                        <div style="margin-bottom: 6px;">{{ $report->kendala }}</div>
                                    @endif

                                    @if($report->next_steps)
                                        <div class="badge-title" style="color: #2563eb;">[NEXT STEPS]</div>
                                        <div style="margin-bottom: 4px;">{{ $report->next_steps }}</div>
                                    @endif
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($report->tanggal)->translatedFormat('d M Y') }}<br>
                                    <span class="text-small" style="color: #6b7280;">
                                        {{ $report->team ? '👥 ' . $report->team->name : '👤 Individu' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"
                                    style="text-align: center; padding: 3rem; color: #9ca3af; font-style: italic;">
                                    Tidak ada data laporan yang sesuai dengan filter pilihan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div style="margin-top: 4rem; display: flex; justify-content: flex-end;">
                    <div style="text-align: center; width: 220px;">
                        <p>Madiun, {{ now()->translatedFormat('d F Y') }}</p>
                        <p
                            style="margin-top: 4.5rem; font-weight: bold; border-bottom: 1px solid #000; padding-bottom: 2px;">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </p>
                        <p style="font-size: 10pt; color: #6b7280; margin: 0;">NIP / ID Petugas</p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</x-filament-panels::page>