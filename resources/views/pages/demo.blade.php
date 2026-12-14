@php
    $german =
        kirby()
            ->language()
            ?->code() === 'de';
    $title = $german ? 'Beispiel für eine Seite ohne Eintrag' : 'Example for a page without a content entry';
    $featuredImage = site()
        ->index()
        ->images()
        ->add(site()->images())
        ->filter(fn ($image) => $image->width() > 900)
        ->shuffle()
        ->first();
@endphp

<x-layouts.app :page="null" :title="$title" :featured-image="$featuredImage">
    <p>{{ $title }}</p>
</x-layouts.app>
