<dialog
    class="oi-viewer"
    aria-label="{{ __('Image gallery') }}"
    data-lightbox-target="dialog"
    data-action="
        keydown->lightbox#keydown
        wheel->lightbox#wheel:!passive
        pointerdown->lightbox#start
        pointermove->lightbox#move
        pointerup->lightbox#end
        pointercancel->lightbox#cancel
        resize@window->lightbox#resize
        close->lightbox#reset
        turbo:before-cache@document->lightbox#close
    "
>
    <img class="oi-viewer__image" data-lightbox-target="image" alt="" draggable="false">
    <div class="oi-viewer__toolbar">
        <button type="button" data-lightbox-target="zoom" data-action="lightbox#toggleZoom"
                aria-label="{{ __('Zoom') }}" aria-pressed="false">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="10" cy="10" r="7"/>
                <path d="M15 15l6 6M7 10h6"/>
                <path class="oi-viewer__plus" d="M10 7v6"/>
            </svg>
        </button>
        <button type="button" data-action="lightbox#close" aria-label="{{ __('Close') }}" autofocus>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l14 14M5 19L19 5"/></svg>
        </button>
    </div>
    @if (count($elements) > 1)
        <button type="button" class="oi-viewer__previous" data-action="lightbox#previous" aria-label="{{ __('Previous') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
        </button>
        <button type="button" class="oi-viewer__next" data-action="lightbox#next" aria-label="{{ __('Next') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
        </button>
    @endif
    <div class="oi-viewer__caption" aria-live="polite" aria-atomic="true">
        <span data-lightbox-target="counter"></span>
        <span data-lightbox-target="title"></span>
    </div>
</dialog>
