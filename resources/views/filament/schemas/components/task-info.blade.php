@php
    $taskId = $get('task_id');

    $task = $taskId
    ? \App\Models\Task::with(['details.media'])->find($taskId)
    : null;
@endphp

<style>
    .task-info {
        width: 100%;
        margin-top: 12px;
    }

    .task-header {
        margin-bottom: 24px;
    }

    .task-label {
        font-size: 14px;
        font-weight: 600;
        color: #6b7280;
        margin-bottom: 8px;
    }

    .task-deadline {
        font-size: 14px;
        font-weight: 700;
        color: #c2410c;
    }

    .task-section-title {
        margin-bottom: 16px;
        text-align: center;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .08em;
        color: #6b7280;
    }

    .task-detail {
        padding: 16px;
        margin-bottom: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .task-detail:hover {
        border-color: #cbd5e1;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
    }

    .task-detail-label {
        margin-bottom: 10px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #94a3b8;
    }

    .task-detail-content {
        font-size: 14px;
        line-height: 1.7;
        color: #334155;
    }

    .task-deadline-card {
        background: #fff7ed;
        border-color: #fdba74;
    }

    .task-file {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #e2e8f0;
    }

    .task-file a {
        color: #2563eb;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .task-file a:hover {
        text-decoration: underline;
    }

    .task-empty {
        padding: 16px;
        border-radius: 12px;
        border: 1px dashed #cbd5e1;
        background: #f8fafc;
        color: #64748b;
        font-size: 14px;
        text-align: center;
    }
</style>

<div class="task-info">
    @if (!$task)
        <div class="task-empty">
            Silakan pilih task di atas untuk melihat detail.
        </div>
    @else
        <div class="task-section-title">
            DAFTAR INSTRUKSI
        </div>

        {{-- Tenggat waktu --}}
        <div class="task-detail task-deadline-card">
            <div class="task-detail-label">
                Tenggat Waktu
            </div>

            <div class="task-deadline">
                {{ $task->tenggat_waktu }}
            </div>
        </div>

        {{-- Instruksi --}}
        @foreach ($task->details as $index => $detail)
            <div class="task-detail">
                <div class="task-detail-label">
                    Instruksi {{ $index + 1 }}
                </div>

                <div class="task-detail-content">
                    {!! $detail->deskripsi !!}
                </div>

                @if ($detail->hasMedia('task_files'))
                    <div class="task-file">
                        <a href="{{ $detail->getFirstMediaUrl('task_files') }}" target="_blank">
                            📎 Lihat Lampiran
                        </a>
                    </div>
                @endif
            </div>
        @endforeach
    @endif
</div>