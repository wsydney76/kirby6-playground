<x-app :page="$page">
    <x-page-blocks :page="$page" />
    <x-pages-list :items="$posts->all()" :heading="t('New Posts', 'New Posts')" />
</x-app>
