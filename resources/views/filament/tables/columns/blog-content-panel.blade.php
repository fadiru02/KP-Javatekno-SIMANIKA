@php
    $contents = $getRecord()->content;
@endphp

<div class="fi-blog-content-panel space-y-4">
    @forelse ($contents as $index => $item)
        <div class="rounded-lg border border-gray-200 dark:border-gray-700 p-4 space-y-3">
            <div class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">
                Bagian {{ $index + 1 }}
            </div>

            {{-- Body --}}
            <div class="prose prose-sm dark:prose-invert max-w-none">
                {!! Str::markdown($item->body ?? '') !!}
            </div>

            {{-- Lampiran --}}
            @if ($item->hasMedia('content_files'))
                <div class="flex flex-wrap gap-2">
                    @foreach ($item->getMedia('content_files') as $media)
                        <a
                            href="{{ $media->getUrl() }}"
                            target="_blank"
                            class="inline-flex items-center gap-1 text-sm text-primary-600 hover:underline dark:text-primary-400"
                        >
                            <x-heroicon-o-paper-clip class="w-4 h-4" />
                            {{ $media->file_name }}
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Video URL --}}
            @if (filled($item->video_url))
                <a
                    href="{{ $item->video_url }}"
                    target="_blank"
                    class="inline-flex items-center gap-1 text-sm text-primary-600 hover:underline dark:text-primary-400"
                >
                    <x-heroicon-o-video-camera class="w-4 h-4" />
                    {{ $item->video_url }}
                </a>
            @endif
        </div>
    @empty
        <div class="text-sm text-gray-400">
            Belum ada konten.
        </div>
    @endforelse
</div>