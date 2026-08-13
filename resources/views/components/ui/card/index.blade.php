@props(['size' => 'xl'])

@php
    $variantClasses = match ($size) {
        'xs' => 'max-w-xs',
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' =>  'max-w-2xl',
        '3xl' => 'max-w-3xl',
    };
    
    $classes = [
        'bg-white dark:bg-neutral-900 border border-black/10 dark:border-white/10',
        '[:where(&)]:p-4 [:where(&)]:rounded-lg',
        $variantClasses
    ];

@endphp

<div {{ $attributes->class(Arr::toCssClasses($classes)) }}>
    @isset($header)
        <div class="mb-4">
            {{ $header }}
        </div>
    @endisset
 
    {{ $slot }}
 
    @isset($footer)
        <div class="mt-6 pt-4 border-t border-black/10 dark:border-white/10">
            {{ $footer }}
        </div>
    @endisset
</div>