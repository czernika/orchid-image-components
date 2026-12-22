<ul
    @class([
        'list-unstyled oi-gallery',
        'oi-lightbox' => $lightbox,
        'oi-gallery--masonry' => $masonry,
    ])
    style="{{ $masonry ? 'columns' : 'grid-template-columns' }}: {{ $templateColumns }}; max-width: {{ $width }};"
>
    @forelse ($elements as $item)
        @if ($lightbox)
            @include('orchid-images::partials.gallery.lightbox-image')
        @else
            @include('orchid-images::partials.gallery.gallery-image')
        @endif
    @empty
        @include('orchid-images::partials.gallery.empty')
    @endforelse
</ul>
