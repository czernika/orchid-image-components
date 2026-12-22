---
title: Lightbox Component
description: Documentation for the Lightbox component
sidebar:
    order: 4
---

The Lightbox component represents interactive gallery and is based on [Gallery](/orchid-image-components/usage/gallery) with identical API.

:::caution
Both JavaScript and CSS files for lightbox needs to be registered within your admin panel.

```php
// config/platform.php

'resource' => [
    'stylesheets' => [
        '/vendor/orchid-images/css/image.css',
        '/vendor/orchid-images/css/lightbox.css', // here
    ],

    'scripts' => [
        '/vendor/orchid-images/js/lightbox.js', // here
    ],
],
```
:::

Lightbox uses a native `<dialog>` and Orchid's Stimulus controller. Each gallery opens only its own images. Without JavaScript, the links open the image files directly.

When upgrading to 3.0, republish the assets with `php artisan vendor:publish --provider="Czernika\OrchidImages\OrchidImagesServiceProvider" --force`. The CSS and JavaScript paths stay the same.

## Usage

Identical to [Gallery](/orchid-image-components/usage/gallery#usage) you need to register relations or pass elements manually via `elements()` method.

```php
use Czernika\OrchidImages\Screen\Components\Lightbox;

Lightbox::make('post.gallery'),
```

## Options

:::note
Most of them are the same as for [Gallery](/orchid-image-components/usage/gallery#options).
:::

### Columns

See [columns for Gallery](/orchid-image-components/usage/gallery#columns).

### Masonry

Lightbox supports the [Masonry layout](/orchid-image-components/usage/gallery#masonry) for images with different aspect ratios.

```php
Lightbox::make('post.gallery')
    ->asMasonry()
    ->autoFit(360),
```

### Aspect ratio

See [aspect ratio for Gallery](/orchid-image-components/usage/gallery#aspect-ratio).

### Fit property

See [fit property for Gallery](/orchid-image-components/usage/gallery#fit-property).

### Empty value

See [empty value for Gallery](/orchid-image-components/usage/gallery#empty-value).

### Elements

See [element for Gallery](/orchid-image-components/usage/gallery#elements).

### Navigation and zoom

Use the arrow buttons or the left and right arrow keys to browse images. Press Escape, select the close button or click the background to close the viewer.

Both options are enabled by default.

- `zoomable()` lets you zoom with a click, the zoom button, the mouse wheel, the + and − keys or a two-finger pinch.
- `draggable()` lets you swipe between images or pan a zoomed image. Disabling it leaves the buttons and keyboard available.

```php
Lightbox::make('post.gallery')
    ->zoomable()
    ->draggable(false), // disable swiping and panning
```

### Layout max width

See [max width for Gallery](/orchid-image-components/usage/gallery#layout-max-width).
