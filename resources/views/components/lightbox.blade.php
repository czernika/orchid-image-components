@component($typeForm, get_defined_vars())
    <div data-controller="lightbox" {{ $dataAttributes }}>
        @include('orchid-images::partials.gallery.list', ['lightbox' => true])
        @if (count($elements))
            @include('orchid-images::partials.lightbox-dialog')
        @endif
    </div>
@endcomponent
