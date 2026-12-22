<li @class([
    'carousel-item h-100',
    'active' => $index === 0,
])>
    @include('orchid-images::partials.lightbox-link', ['src' => $item->url($placeholder), 'fullHeight' => true])
</li>
