@props([
    'layouts',
])

<div {{ $attributes->class(['space-y-12']) }}>
    @foreach ($layouts as $layout)
        <section class="{{ $layout->attrs()->class() }} grid grid-cols-1 gap-8 lg:grid-cols-12">
            @foreach ($layout->columns() as $column)
                <div
                    class="layout-column lg:col-span-{{ $column->span() }} prose prose-lg max-w-none [&>*:first-child]:mt-0! [&>*:last-child]:mb-0!"
                >
                    @php
                        $blocks = $column->blocks()->values();
                    @endphp

                    @foreach ($blocks as $block)
                        <x-content-block
                            :data="['block' => $block, 'blocks' => $blocks, 'span' => $column->span()]"
                        />
                    @endforeach
                </div>
            @endforeach
        </section>
    @endforeach
</div>

<style>
    .layout-column > .cta {
        margin-top: -56px;
    }
</style>
