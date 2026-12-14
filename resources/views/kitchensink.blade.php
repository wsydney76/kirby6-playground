@php
    /** @var \Kirby\Cms\Page $page */
    $content = $page->content();
    $basicFields = [
        'Text Inputs' => [
            'textfield' => 'Text Field',
            'slugField' => 'Slug Field',
            'slugField2' => 'Slug Field (Auto Sync)',
            'textareafield' => 'Text Area Field',
            'writerfield' => 'Writer Field',
            'writerfield2' => 'Writer Field (Inline Formatting)',
            'writerfield3' => 'Writer Field (Toolbar)',
            'listfield' => 'List Field',
        ],
        'Links' => ['link' => 'Link', 'link2' => 'Link 2', 'link3' => 'Link 3'],
        'Numbers' => ['int' => 'Integer 0–10', 'price' => 'Price'],
        'Date and Time' => ['datefield' => 'Date', 'timefield' => 'Time', 'datetimefield' => 'Date and Time'],
        'Contact Inputs' => ['emailfield' => 'Email', 'telfield' => 'Telephone', 'urlfield' => 'URL'],
        'Selects' => [
            'toggleField' => 'Toggle Field',
            'checkboxesField' => 'Checkboxes Field',
            'radioField' => 'Radio Field',
            'selectField' => 'Select Field',
            'multiselectField' => 'Multi Select Field',
            'togglesField2' => 'Toggles Field (Icons)',
            'togglesField' => 'Toggles Field (Labels)',
            'rangeField' => 'Range Field',
        ],
        'Colors' => ['color1' => 'Color (Picker)', 'color3' => 'Color (Input Only)', 'color2' => 'Color (Options)'],
    ];
    $pageSelections = [
        'Relations' => [
            'related' => ['Related Pages (List)'],
            'related2' => ['Related Pages (Cardlets)', '8rem'],
            'related3' => ['Related Pages (Cards)', '12rem', '3/2'],
        ],
        'Sizes' => [
            'sizetiny' => ['Tiny', '6rem', '3/2'],
            'sizesmall' => ['Small', '8rem', '3/2'],
            'sizesmedium' => ['Medium', '12rem', '3/2'],
            'sizeslarge' => ['Large', '16rem', '3/2'],
            'sizeshuge' => ['Huge', '20rem', '3/2'],
        ],
        'Aspect Ratios' => [
            'ratiosquare' => ['Square (1/1)', '12rem', '1/1'],
            'ratiohigh' => ['Portrait (3/4)', '12rem', '3/4'],
            'ratiolandscape' => ['Landscape (16/9)', '12rem', '16/9'],
        ],
    ];
    $contact = $content->get('contact')->toObject();
    $addresses = $content->get('addresses')->toStructure();
    $audioTrack = $content->get('audioTrack')->toObject();
    $audioTrack2 = $content->get('audioTrack2')->toObject();
    $blocks = $content->get('blocksField')->toBlocks();
    $topics = $content->get('topics')->toPages();
@endphp

<x-layouts.app :page="$page">
    <article class="prose max-w-none prose-slate">
        <section>
            <h2>Basic Fields</h2>
            @foreach ($basicFields as $group => $fields)
                <h3>{{ $group }}</h3>
                <dl>
                    @foreach ($fields as $key => $label)
                        @php
                            $field = $content->get($key);
                        @endphp

                        @continue($field->isEmpty())

                        <dt>{{ $label }}</dt>
                        <dd>
                            @if ($group === 'Links' || $key === 'urlfield')
                                @if ($url = $field->toUrl())
                                    <a href="{{ $url }}">{{ $url }}</a>
                                @else
                                    {{ $field }}
                                @endif
                            @elseif ($key === 'textareafield')
                                {!! $field->kirbytext() !!}
                            @elseif (in_array($key, ['writerfield', 'writerfield2', 'writerfield3', 'listfield'], true))
                                {!! $field !!}
                            @elseif ($key === 'toggleField')
                                {{ $field->isTrue() ? 'Yay!' : 'Nope' }}
                            @elseif (in_array($key, ['price', 'rangeField'], true))
                                {{ $field }} €
                            @elseif ($group === 'Colors')
                                @if (preg_match('/\A#(?:[\da-f]{3}|[\da-f]{6}|[\da-f]{8})\z/i', $field->value()))
                                    <span
                                        aria-hidden="true"
                                        style="
                                            display: inline-block;
                                            width: 1em;
                                            height: 1em;
                                            border: 1px solid currentColor;
                                            background-color: {{ $field }};
                                        "
                                    ></span>
                                @endif

                                {{ $field }}
                            @else
                                {{ $field }}
                            @endif
                        </dd>
                    @endforeach
                </dl>
            @endforeach
        </section>

        <section>
            <h2>Grouping</h2>
            <h3>Entries (Repeatable Fields)</h3>
            @foreach (['entriestext' => 'Texts', 'entriescolor' => 'Colors', 'entriesdates' => 'Dates', 'entries' => 'Selects'] as $key => $label)
                @php
                    $entries = $content->get($key)->toEntries();
                @endphp

                @continue($entries->isEmpty())

                <h4>{{ $label }}</h4>
                <ul>
                    @foreach ($entries as $entry)
                        <li>{{ $entry }}</li>
                    @endforeach
                </ul>
            @endforeach

            <h3>Field Group (Page Metadata)</h3>
            <dl>
                @if ($content->get('date')->isNotEmpty())
                    <dt>Post Date</dt>
                    <dd>{{ $content->get('date') }}</dd>
                @endif

                @if ($author = $content->get('author')->toUser())
                    <dt>Author</dt>
                    <dd>{{ $author->name() }}</dd>
                @endif

                @if ($topics->isNotEmpty())
                    <dt>Topics</dt>
                    <dd>
                        <ul>
                            @foreach ($topics as $topic)
                                <li><a href="{{ $topic->url() }}">{{ $topic->title() }}</a></li>
                            @endforeach
                        </ul>
                    </dd>
                @endif
            </dl>
        </section>

        @foreach ($pageSelections as $group => $fields)
            <section>
                <h2>{{ $group }}</h2>
                @foreach ($fields as $key => $display)
                    @php
                        [$label, $width, $ratio] = array_pad($display, 3, null);
                        $relatedPages = $content->get($key)->toPages();
                    @endphp

                    @continue($relatedPages->isEmpty())

                    <h3>{{ $label }}</h3>
                    @if ($width === null)
                        <ul>
                            @foreach ($relatedPages as $relatedPage)
                                <li>
                                    <a href="{{ $relatedPage->url() }}">
                                        {{ $relatedPage->title() }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="flex flex-wrap gap-4">
                            @foreach ($relatedPages as $relatedPage)
                                <a
                                    href="{{ $relatedPage->url() }}"
                                    style="width: {{ $width }}; max-width: 100%"
                                >
                                    @if ($image = $relatedPage->featuredImage()->toFile())
                                        <x-img
                                            :image="$image"
                                            :transform="['width' => 360]"
                                            style="width: 100%; height: auto; aspect-ratio: {{ $ratio ?? '3/2' }}; object-fit: cover; margin: 0"
                                        />
                                    @endif

                                    {{ $relatedPage->title() }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                @endforeach

                @if ($group === 'Relations')
                    @foreach (['images' => 'Images (List)', 'imagescardlets' => 'Images (Cardlets)', 'images2' => 'Images (Optimized Uploads)'] as $key => $label)
                        @php
                            $images = $content->get($key)->toFiles();
                        @endphp

                        @continue($images->isEmpty())

                        <h3>{{ $label }}</h3>
                        <div class="flex flex-wrap gap-4">
                            @foreach ($images as $image)
                                <x-img
                                    :image="$image"
                                    :transform="['width' => 160]"
                                    class="m-0"
                                />
                            @endforeach
                        </div>
                    @endforeach

                    @php
                        $authors = $content->get('authors')->toUsers();
                    @endphp

                    @if ($authors->isNotEmpty())
                        <h3>Authors</h3>
                        <ul>
                            @foreach ($authors as $author)
                                <li>{{ $author->name() }}</li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($content->get('tags')->isNotEmpty())
                        <h3>Tags</h3>
                        <p>{{ $content->get('tags') }}</p>
                    @endif
                @endif
            </section>
        @endforeach

        <section>
            <h2>Complex Fields</h2>
            @if ($contact->toArray() !== [])
                <h3>Object Field (Contact)</h3>
                <x-contact :contact="$contact" />
                @if ($contact->text()->isNotEmpty())
                    {!! $contact->text()->kirbytext() !!}
                @endif

                <x-contact :contact="$contact->test()->toObject()" heading="Additional Contact" />
            @endif

            @if ($addresses->isNotEmpty())
                <h3>Structure Field (Addresses)</h3>
                @foreach ($addresses as $address)
                    <div class="mb-8">
                        <h4>{{ $address->street() }}</h4>
                        <p>{{ $address->zip() }} {{ $address->city() }}</p>
                        @if ($address->description()->isNotEmpty())
                            {!! $address->description()->kirbytext() !!}
                        @endif

                        <x-contact :contact="$address->contact()->toObject()" heading="Contact" />
                    </div>
                @endforeach
            @endif

            @if ($blocks->isNotEmpty())
                <h3>Default Blocks Field</h3>
                {!! $blocks->toHtml() !!}
            @endif
        </section>

        <section>
            <h2>Custom fields</h2>

            @if ($audioTrack->get('source')->toFile())
                <h3>Standalone Audio</h3>
                <x-audio :track="$audioTrack" />
            @endif

            @if ($audioTrack2->get('source')->toFile())
                <h3>Standalone Audio 2</h3>
                <x-audio :track="$audioTrack2" />
            @endif
        </section>
    </article>
</x-layouts.app>
