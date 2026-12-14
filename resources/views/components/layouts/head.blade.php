@props([
    'title',
    'siteTitle',
])

<head {{ $attributes }}>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>{{ $title }} | {{ $siteTitle }}</title>
    <link rel="icon" href="/favicon.ico" type="image/x-icon" />

    <?= vite()->css('resources/js/app.js') ?>
</head>
