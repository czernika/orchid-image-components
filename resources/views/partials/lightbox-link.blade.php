<a
    href="{{ $src }}"
    @class(['oi-image d-block', 'h-100' => $fullHeight ?? false])
    style="--oi-gallery-aspect-ratio: {{ $aspectRatio }};"
    data-lightbox-target="link"
    data-action="click->lightbox#open"
    data-turbo="false"
    aria-haspopup="dialog"
    @if (blank($item->alt))
        aria-label="{{ $item->title ?: __('Image :number', ['number' => $loop->iteration]) }}"
    @endif
>
    @include('orchid-images::partials.image', ['alt' => $item->alt, 'title' => $item->title])
</a>
