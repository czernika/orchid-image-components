<?php

use Czernika\OrchidImages\Enums\ObjectFit;
use Czernika\OrchidImages\Screen\Components\Gallery;
use Orchid\Platform\Dashboard;
use Tests\Models\Attachment;
use Tests\Models\Post;
use Tests\Models\PostWithDefault;
use Tests\Models\AttachmentWithPlaceholder;
use Tests\Models\Attachment as TestAttachment;

uses()->group('gallery');

describe('elements', function () {
    it('renders grid if collection exists', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Gallery::make('post.attachment'), compact('post'));

        expect($rendered)->toContain(sprintf('src="%s"', $attachment->url()));
    });

    it('renders grid even on singular instance', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create([
            'thumb_id' => $attachment->id,
        ]);

        $rendered = $this->renderComponent(Gallery::make('post.thumb'),
                        compact('post'));

        expect($rendered)->toContain(sprintf('src="%s"', $attachment->url()));
    });

    it('renders grid if data was passed manually', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Gallery::make('gallery')
                        ->elements($post->attachment));

        expect($rendered)->toContain(sprintf('src="%s"', $attachment->url()));
    });

    it('renders grid if data was passed as array of links', function () {
        $rendered = $this->renderComponent(Gallery::make('gallery')
                        ->elements(['https://some.url']));

        expect($rendered)->toContain('src="https://some.url"');
    });

    it('renders links when the first array element was filtered out', function () {
        $rendered = $this->renderComponent(Gallery::make('gallery')
                        ->elements(array_filter([null, '/photo.jpg'])));

        expect($rendered)->toContain('src="/photo.jpg"');
    });

    it('renders grid if data was passed as array of attachments', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $rendered = $this->renderComponent(Gallery::make('gallery')
                        ->elements([$attachment]));

        expect($rendered)->toContain(sprintf('src="%s"', $attachment->url()));
    });

    it('renders grid if data was passed from query', function () {
        Dashboard::model(Attachment::class)::factory(2)->create();
        $rendered = $this->renderComponent(Gallery::make('gallery')
                        ->elements(Dashboard::model(Attachment::class)::query()->get()));

        expect($rendered)->toContain(sprintf('src="%s"', Dashboard::model(Attachment::class)::first()->url()));
    });

    it('renders grid if data was passed as associative array of links', function () {
        $rendered = $this->renderComponent(Gallery::make('gallery')
                        ->elements([
                            [
                                'url' => 'https://some.url',
                                'alt' => 'Some alt',
                                'title' => 'Some title',
                            ],
                        ]));

        expect($rendered)
            ->toContain('alt="Some alt"')
            ->toContain('title="Some title"')
            ->toContain('src="https://some.url"');
    });

    it('renders placeholder when model has no url value', function () {
        Dashboard::useModel(Attachment::class, AttachmentWithPlaceholder::class);

        $rendered = $this->renderComponent(Gallery::make('carousel')
                        ->placeholder('/no-image.jpg')
                        ->elements(Dashboard::model(Attachment::class)::factory()->create()));

        Dashboard::useModel(Attachment::class, TestAttachment::class);

        expect($rendered)->toContain('src="/no-image.jpg"');
    });

    it('renders placeholder when data has no url value', function () {
        $rendered = $this->renderComponent(Gallery::make('carousel')
                        ->placeholder('/no-image.jpg')
                        ->elements([
                            ['url' => null]
                        ]));

        expect($rendered)->toContain('src="/no-image.jpg"');
    });
})->group('gallery.elements');

describe('empty', function () {
    it('shows empty value if passed and no collection exists', function () {
        $post = Post::create();

        $rendered = $this->renderComponent(Gallery::make('post.attachment')
                        ->empty('No elements'), compact('post'));

        expect($rendered)->toContain('No elements');
    });

    it('shows empty value when collection exists but with default models', function () {
        $post = PostWithDefault::create();

        $rendered = $this->renderComponent(Gallery::make('post.thumb')
                        ->empty('No elements'), compact('post'));

        expect($rendered)->toContain('No elements');
    });
})->group('gallery.empty');

describe('layout', function () {
    it('stacks images in the requested number of masonry columns', function () {
        $rendered = $this->renderComponent(Gallery::make('gallery')
                        ->elements(['/portrait.jpg', '/landscape.jpg'])
                        ->asMasonry()
                        ->columns(2)
                        ->width(800));

        expect($rendered)->toContain('oi-gallery--masonry', 'style="columns: 2; max-width: 800px;"')
            ->not->toContain('grid-template-columns');
    });

    it('can switch back to the default grid', function () {
        $rendered = $this->renderComponent(Gallery::make('gallery')
                        ->elements(['/image.jpg'])
                        ->asMasonry()
                        ->asMasonry(false));

        expect($rendered)->toContain('grid-template-columns: repeat(6, 1fr)')
            ->not->toContain('oi-gallery--masonry');
    });

    it('shows 6 columns by default', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Gallery::make('post.attachment'), compact('post'));

        expect($rendered)->toContain('style="grid-template-columns: repeat(6, 1fr); max-width: 100%;"');
    });

    it('can change number of columns', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Gallery::make('post.attachment')
                            ->columns(3), compact('post'));

        expect($rendered)->toContain('style="grid-template-columns: repeat(3, 1fr); max-width: 100%;"');
    });

    it('set auto-fit and ignores columns that way', function () {
        $attachment = Dashboard::model(Attachment::class)::factory(2)->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Gallery::make('post.attachment')
                        ->columns(3)
                        ->autoFit(250), compact('post'));

        expect($rendered)->toContain('style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); max-width: 100%;"');
    });

    it('changes auto-fit to auto-fill if there is less than 2 images', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Gallery::make('post.attachment')
                        ->columns(3)
                        ->autoFit(250), compact('post'));

        expect($rendered)->toContain('style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); max-width: 100%;"');
    });

    it('can change gallery max width', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Gallery::make('post.attachment')
                                ->width('50vw'), compact('post'));

        expect($rendered)->toContain('style="grid-template-columns: repeat(6, 1fr); max-width: 50vw;"');
    });
})->group('gallery.layout');

describe('aspect ratio', function () {
    it('has default ratio', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Gallery::make('post.attachment'), compact('post'));

        expect($rendered)->toContain('style="--oi-gallery-aspect-ratio: auto;"');
    });

    it('can change gallery image ratio', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Gallery::make('post.attachment')
                            ->aspectRatio('16 / 9'), compact('post'));

        expect($rendered)->toContain('style="--oi-gallery-aspect-ratio: 16 / 9;"');
    });
})->group('gallery.ratio');

describe('fit', function () {
    it('renders correct object fit class', function (string $fit) {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Gallery::make('post.attachment')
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

        $rendered = $this->renderComponent(Gallery::make('post.attachment'), compact('post'));

        expect($rendered)->toContain('object-fit-cover');
    });

    it('renders object fit class when passed enum', function () {
        $attachment = Dashboard::model(Attachment::class)::factory()->create();
        $post = Post::create();
        $post->attachment()->syncWithoutDetaching($attachment);

        $rendered = $this->renderComponent(Gallery::make('post.attachment')
                        ->objectFit(ObjectFit::COVER), compact('post'));

        expect($rendered)->toContain('object-fit-cover');
    });
})->group('gallery.fit');
