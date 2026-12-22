<?php

use Czernika\OrchidImages\Enums\ObjectFit;
use Czernika\OrchidImages\Screen\Components\Lightbox;
use Orchid\Platform\Dashboard;
use Tests\Models\Attachment;
use Tests\Models\Post;
use Tests\Models\PostWithDefault;
use Tests\Models\AttachmentWithPlaceholder;
use Tests\Models\Attachment as TestAttachment;

uses()->group('lightbox');

describe('elements', function () {
    it('renders grid if collection exists', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment'), compact('post'));

        expect($rendered)->toContain(sprintf('src="%s"', $attachment->url()));
    });

    it('renders grid even on singular instance', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create([
            'thumb_id' => $attachment->id,
        ]);

        $rendered = $this->renderComponent(Lightbox::make('post.thumb'),
                        compact('post'));

        expect($rendered)->toContain(sprintf('src="%s"', $attachment->url()));
    });

    it('renders grid if data was passed manually', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('gallery')
                        ->elements($post->attachment));

        expect($rendered)->toContain(sprintf('src="%s"', $attachment->url()));
    });

    it('shows empty value when collection exists but with default models', function () {
        $post = PostWithDefault::create();

        $rendered = $this->renderComponent(Lightbox::make('post.thumb')
                        ->empty('No elements'), compact('post'));

        expect($rendered)->toContain('No elements')->not->toContain('<dialog');
    });

    it('renders placeholder when model has no url value', function () {
        Dashboard::useModel(Attachment::class, AttachmentWithPlaceholder::class);

        $rendered = $this->renderComponent(Lightbox::make('carousel')
                        ->placeholder('/no-image.jpg')
                        ->elements(Dashboard::model(Attachment::class)::factory()->create()));

        Dashboard::useModel(Attachment::class, TestAttachment::class);

        expect($rendered)->toContain('src="/no-image.jpg"');
    });

    it('renders placeholder when data has no url value', function () {
        $rendered = $this->renderComponent(Lightbox::make('carousel')
                        ->placeholder('/no-image.jpg')
                        ->elements([
                            ['url' => null]
                        ]));

        expect($rendered)->toContain('src="/no-image.jpg"');
    });
})->group('lightbox.elements');

describe('empty', function () {
    it('shows empty value if passed and no collection exists', function () {
        $post = Post::create();

        $rendered = $this->renderComponent(Lightbox::make('post.attachment')
                        ->empty('No elements'), compact('post'));

        expect($rendered)->toContain('No elements');
    });
})->group('lightbox.empty');

describe('layout', function () {
    it('uses auto-fit width for masonry while keeping lightbox navigation', function () {
        $rendered = $this->renderComponent(Lightbox::make('gallery')
                        ->elements(['/portrait.jpg', '/landscape.jpg'])
                        ->columns(4)
                        ->autoFit(360)
                        ->asMasonry());

        expect($rendered)->toContain('oi-gallery--masonry', 'style="columns: 360px; max-width: 100%;"')
            ->toContain('lightbox#open', 'lightbox#next');
    });

    it('shows 6 columns by default', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment'), compact('post'));

        expect($rendered)->toContain('style="grid-template-columns: repeat(6, 1fr); max-width: 100%;"');
    });

    it('can change number of columns', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment')
                            ->columns(3), compact('post'));

        expect($rendered)->toContain('style="grid-template-columns: repeat(3, 1fr); max-width: 100%;"');
    });

    it('set auto-fit and ignores columns that way', function () {
        $attachment = Dashboard::model(Attachment::class)::factory(2)->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment')
                        ->columns(3)
                        ->autoFit(250), compact('post'));

        expect($rendered)->toContain('style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); max-width: 100%;"');
    });

    it('changes auto-fit to auto-fill if there is less than 2 images', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment')
                        ->columns(3)
                        ->autoFit(250), compact('post'));

        expect($rendered)->toContain('style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); max-width: 100%;"');
    });

    it('can change lightbox max width', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment')
                                ->width('50vw'), compact('post'));

        expect($rendered)->toContain('style="grid-template-columns: repeat(6, 1fr); max-width: 50vw;"');
    });
})->group('lightbox.layout');

describe('aspect ratio', function () {
    it('has default ratio', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment'), compact('post'));

        expect($rendered)->toContain('style="--oi-gallery-aspect-ratio: auto;"');
    });

    it('can change gallery image ratio', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment')
                            ->aspectRatio('16 / 9'), compact('post'));

        expect($rendered)->toContain('style="--oi-gallery-aspect-ratio: 16 / 9;"');
    });
})->group('lightbox.ratio');

describe('fit', function () {
    it('renders correct object fit class', function (string $fit) {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment')
                        ->objectFit($fit), compact('post'));

        expect($rendered)->toContain(sprintf('object-fit-%s', $fit));
    })->with([
        'contain',
        'cover',
        'fill',
        'scale',
        'none',
    ]);

    it('expects default value for object image type to be cover', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment'), compact('post'));

        expect($rendered)->toContain('object-fit-cover');
    });

    it('renders object fit class when passed enum', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment')
                        ->objectFit(ObjectFit::COVER), compact('post'));

        expect($rendered)->toContain('object-fit-cover');
    });
})->group('lightbox.fit');

describe('images', function () {
    it('groups the links in one dialog and escapes the image URL', function () {
        $rendered = $this->renderComponent(Lightbox::make('gallery')
                        ->elements(['/photos/123?a=1&b=2', '/photos/456']));

        expect(substr_count($rendered, '<dialog'))->toBe(1)
            ->and(substr_count($rendered, 'data-lightbox-target="link"'))->toBe(2)
            ->and($rendered)->toContain('href="/photos/123?a=1&amp;b=2"')
            ->toContain('src="/photos/123?a=1&amp;b=2"')
            ->toContain('lightbox#previous', 'lightbox#next');
    });

    it('omits navigation for a single image', function () {
        $rendered = $this->renderComponent(Lightbox::make('gallery')->elements(['/photo.jpg']));

        expect($rendered)->toContain('<dialog')->not->toContain('lightbox#previous', 'lightbox#next');
    });

    it('has default zoomable effect', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment'), compact('post'));

        expect($rendered)->toContain('data-zoomable="true"');
    });

    it('zoomable effect can be changed', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment')
                    ->zoomable(false), compact('post'));

        expect($rendered)->toContain('data-zoomable="false"');
    });

    it('has default draggable effect', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment'), compact('post'));

        expect($rendered)->toContain('data-draggable="true"');
    });

    it('draggable effect can be changed', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Lightbox::make('post.attachment')
                    ->draggable(false), compact('post'));

        expect($rendered)->toContain('data-draggable="false"');
    });
})->group('lightbox.images');
