<?php

declare(strict_types=1);

namespace Czernika\OrchidImages\Screen\Components;

/**
 * @method self autoFit(string|int $fit)
 * @method self asMasonry(bool $masonry = true)
 * @method self objectFit(string|\Czernika\OrchidImages\Enums\ObjectFit $fit)
 * @method self empty(string $empty)
 * @method self aspectRatio(string $ratio)
 * @method self elements($elements)
 * @method self zoomable(bool $zoom = true)
 * @method self draggable(bool $drag = true)
 */
class Lightbox extends Gallery
{
    protected $view = 'orchid-images::components.lightbox';

    protected $attributes = [
        'elements' => [],
        'empty' => '',
        'placeholder' => '',
        'templateColumns' => 'repeat(6, 1fr)',
        'masonry' => false,
        'width' => '100%',
        'aspectRatio' => 'auto',
        'fit' => 'object-fit-cover', // 'cover', 'contain', 'fill', 'scale', 'none'

        // @see resources/js/controllers/lightbox-controller.js
        'data-zoomable' => 'true',
        'data-draggable' => 'true',
    ];

    /**
     * Set zoomable image
     *
     * @param boolean $zoom
     * @return static
     */
    public function zoomable(bool $zoom = true): static
    {
        return $this->set('data-zoomable', $zoom ? 'true' : 'false');
    }

    /**
     * Set draggable image
     *
     * @param boolean $drag
     * @return static
     */
    public function draggable(bool $drag = true): static
    {
        return $this->set('data-draggable', $drag ? 'true' : 'false');
    }
}
