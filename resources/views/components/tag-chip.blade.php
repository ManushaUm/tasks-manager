@props(['tag' => null, 'interactive' => false])

@if (filled($tag))
    @if ($interactive)
        <button type="button"
                data-tag-filter="{{ $tag }}"
                title="Filter by {{ $tag }}"
                {{ $attributes->merge(['class' => 'inline-flex items-center px-2 py-0.5 rounded bg-light-secondary-container text-light-on-secondary-container font-label text-label-md hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-light-primary transition-opacity duration-state-change cursor-pointer']) }}>
            {{ $tag }}
        </button>
    @else
        <span {{ $attributes->merge(['class' => 'inline-flex items-center px-2 py-0.5 rounded bg-light-secondary-container text-light-on-secondary-container font-label text-label-md']) }}>
            {{ $tag }}
        </span>
    @endif
@endif
