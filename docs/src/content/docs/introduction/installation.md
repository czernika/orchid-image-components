---
title: Installation
description: Package installation and configuration
sidebar:
    order: 1
---

## Requirements

| Version | PHP             | Laravel        | Orchid |
|---------|-----------------|----------------|--------|
| 2.0.x   | 8.1/8.2/8.3/8.4 | 10.x           | 14.x   |
| 2.2.x   | 8.2/8.3/8.4     | 11.x/12.x      | ^14.21 |
| 2.3.x   | 8.2/8.3/8.4/8.5 | 11.x/12.x/13.x | ^14.53 |
| 3.0.x   | 8.2/8.3/8.4/8.5 | 12.x/13.x      | ^14.53 |

Laravel 12 requires PHP 8.2 or later. Laravel 13 requires PHP 8.3 or later.

## Installation

Install the package with Composer

```sh
composer require czernika/orchid-image-components
```

### Publish assets

```sh
php artisan vendor:publish --provider="Czernika\OrchidImages\OrchidImagesServiceProvider"
```

This will copy the compiled JavaScript and CSS file into the `public/vendor/orchid-images` directory. You need to register them in Orchid's `platform.php` configuration file.

```php
'resource' => [
    'stylesheets' => [
        '/vendor/orchid-images/css/image.css',

        // If you're using the lightbox component
        '/vendor/orchid-images/css/lightbox.css',
    ],

    'scripts'     => [
        // If you're using the lightbox component
        '/vendor/orchid-images/js/lightbox.js',

        // If you need a carousel 
        '/vendor/orchid-images/js/carousel.js',
    ],
],
```
