@props(['image'])

<figure {{ $attributes->class(['my-8 relative']) }}>
    <x-img :image="$image"
           :transform="option('custom.transforms.featuredImage')"
           :srcset="option('custom.srcsets.featuredImage')"
           :loading="false"
           fetchpriority="high" />
    <x-copyright-overlay :copyright="$image->copyright()" />
</figure>
