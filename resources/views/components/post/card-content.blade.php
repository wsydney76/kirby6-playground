@props([
    'targetPage',
])

<div {{ $attributes->class(['mt-4 text-sm font-semibold text-slate-600']) }}>
    {{ $targetPage->date()->toDate( site()->shortDateFormat()->or('d.m.Y')->value(),) }},
    {{ $targetPage->author()?->nameOrEmail() }}
</div>
