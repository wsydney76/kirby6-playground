@props(['page', 'latestPost', 'posts', 'pagination'])

<x-app :page="$page" main-width="xl" :featured-image="$latestPost?->featuredImage()->toFile()">
    <x-page-blocks :page="$page" />
    <x-pages-cards :items="$posts->all()" :pagination="$pagination" />
</x-app>
