@props(['page', 'posts'])

<x-app :page="$page">
    <x-page-blocks :page="$page" />
    <x-pages-list :items="$posts->all()" heading="New Posts" />
</x-app>
