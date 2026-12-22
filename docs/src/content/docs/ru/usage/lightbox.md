---
title: Компонент Lightbox
description: Документация для компонента Lightbox
sidebar:
    order: 4
---

Lightbox представляет из себя интерактивный компонент [Gallery](/orchid-image-components/usage/gallery) с идентичным API.

:::caution
Для корректной работы нужно зарегистрировать JavaScript и CSS файлы для лайтбокса.

```php
// config/platform.php

'resource' => [
    'stylesheets' => [
        '/vendor/orchid-images/css/image.css',
        '/vendor/orchid-images/css/lightbox.css', // здесь
    ],

    'scripts' => [
        '/vendor/orchid-images/js/lightbox.js', // здесь
    ],
],
```
:::

Lightbox использует нативный `<dialog>` и Stimulus из Orchid. Каждая галерея показывает только свои изображения. Без JavaScript ссылки открывают изображения напрямую.

При переходе на 3.0 заново опубликуйте стили и скрипты командой `php artisan vendor:publish --provider="Czernika\OrchidImages\OrchidImagesServiceProvider" --force`. Пути к файлам остались прежними.

## Использование

Идентично компоненту [Gallery](/orchid-image-components/usage/gallery#usage) можно передать картинки через ключ или передать в метод `elements()`.

```php
use Czernika\OrchidImages\Screen\Components\Lightbox;

Lightbox::make('post.gallery'),
```

## Опции

:::note
Большинство опций такие же, как и для [Gallery](/orchid-image-components/usage/gallery#options).
:::

### Колонки

Смотрите [columns для Gallery](/orchid-image-components/usage/gallery#columns).

### Masonry

Для снимков разных пропорций в Lightbox можно включить [раскладку Masonry](/orchid-image-components/ru/usage/gallery#masonry).

```php
Lightbox::make('post.gallery')
    ->asMasonry()
    ->autoFit(360),
```

### Соотношение сторон

Смотрите [aspect ratio для Gallery](/orchid-image-components/usage/gallery#aspect-ratio).

### Вписываемость

Смотрите [fit property для Gallery](/orchid-image-components/usage/gallery#fit-property).

### Пустое значение

Смотрите [empty value для Gallery](/orchid-image-components/usage/gallery#empty-value).

### Элементы

Смотрите [element для Gallery](/orchid-image-components/usage/gallery#elements).

### Навигация и масштабирование

Переключайте изображения кнопками или стрелками на клавиатуре. Чтобы закрыть просмотр, нажмите Escape, кнопку закрытия или кликните по фону.

Обе опции включены по умолчанию.

- `zoomable()` позволяет менять масштаб кликом по изображению, кнопкой с лупой, колесом мыши, клавишами + и − или жестом двумя пальцами.
- `draggable()` позволяет листать изображения свайпом и перемещать увеличенную картинку. Если отключить эту опцию, кнопки и клавиатура продолжат работать.

```php
Lightbox::make('post.gallery')
    ->zoomable()
    ->draggable(false), // отключить свайпы и перетаскивание
```

### Максимальная ширина галереи

Смотрите [max width для Gallery](/orchid-image-components/usage/gallery#layout-max-width).
