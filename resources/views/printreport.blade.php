<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Rekapitulasi</title>
    <style>
        body {
            background-color: white;
            color: black;
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            padding: 20mm;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12pt;
            /* Perbaikan: diubah dari 12px ke 12pt agar serasi dengan Word */
            text-align: left;
            margin-top: 1.5rem;
        }

        th {
            padding: 6px 4px;
            font-size: 12pt;
        }

        td {
            padding: 8px 4px;
            vertical-align: top;
            font-size: 12pt;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 15mm;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>

    <div style="margin-bottom: 1.5rem;">
        <div
            style="display:flex; align-items:center; justify-content:center; gap:1rem; border-bottom:3px double #000; padding-bottom:1rem; margin-bottom:1rem;">

            @php
                $logoUrl = $company->getFirstMediaUrl('logo');
            @endphp

            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="Logo" style="height:50px">
            @else
                <div
                    style="height: 5rem; width: 5rem; border-radius: 0.75rem; border: 2px dashed #d1d5db; display: flex; align-items: center; justify-content: center; background: #f9fafb;">
                    <x-heroicon-o-building-office style="width: 2rem; height: 2rem; color: #d1d5db;" />
                </div>
            @endif

            <h2
                style="font-size: 16pt; font-weight: bold; text-transform: uppercase; margin: 0; letter-spacing: 0.5px;">
                {{ $company->name ?? 'Company Name' }}
            </h2>

        </div>

        <div style="text-align:center; padding:6px 12px;">
            <h3 style="font-size:14pt; font-weight:bold; text-transform:uppercase; margin:0;">
                LAPORAN REKAPITULASI DATA TUGAS
            </h3>

            <p style="font-size:12pt; margin:4px 0 0 0;">
                System • Auto Generated
            </p>
        </div>
    </div>

    <div
        style="font-size: 12pt; margin-bottom: 1.5rem; display: flex; justify-content: space-between; background: #f9fafb; padding: 8px; border: 1px solid #e5e7eb;">
        <span>Periode: <b>{{ ucfirst(str_replace('_', ' ', $periode)) }}</b></span>
        <span>Tanggal Unduh: <b>{{ now()->translatedFormat('d F Y H:i') }} WIB</b></span>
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
            @forelse ($reports as $index => $report)
                <tr style="border-bottom: 1px dashed #d1d5db;">
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <b>{{ $report->task?->name ?? 'Task Terhapus' }}</b><br>
                        <span style="font-size: 11pt; color: #4b5563;">Oleh: {{ $report->user?->name }}</span>
                    </td>
                    <td style="line-height: 1.5;">
                        <div style="color: #16a34a; font-weight: bold; font-size: 11pt;">[AKTIVITAS]</div>
                        <div style="margin-bottom: 6px;">{{ $report->aktivitas }}</div>

                        @if($report->kendala)
                            <div style="color: #d97706; font-weight: bold; font-size: 11pt;">[KENDALA]</div>
                            <div style="margin-bottom: 4px;">{{ $report->kendala }}</div>
                        @endif
                    </td>
                    <td>
                        {{ \Carbon\Carbon::parse($report->tanggal)->translatedFormat('d M Y') }}<br>
                        <span
                            style="font-size: 11pt; color: #6b7280;">{{ $report->team ? '👥 ' . $report->team->name : '👤 Individu' }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 3rem; color: #9ca3af; font-style: italic;">
                        Tidak ada data laporan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 4rem; display: flex; justify-content: flex-end; font-size: 12pt; page-break-inside: avoid;">
        <div style="text-align: center; width: 220px;">
            <p>Madiun, {{ now()->translatedFormat('d F Y') }}</p>
            <p style="margin-top: 4.5rem; font-weight: bold; border-bottom: 1px solid #000; padding-bottom: 2px;">
                {{ auth()->user()->name ?? 'Administrator' }}
            </p>
        </div>
    </div>

    <script>
        window.onload = function () {
            window.print();
        }
    </script>
</body>

</html>