@props(['items' => []])
{{--
    BreadcrumbList JSON-LD. Pass :items as an array of ['name' => ..., 'url' => ...].
    Omit/empty 'url' on the final (current) crumb if you prefer, though Google
    accepts a URL on every item.
--}}
@php
    $list = [];
    $position = 1;
    foreach ($items as $it) {
        $entry = ['@type' => 'ListItem', 'position' => $position++, 'name' => $it['name']];
        if (!empty($it['url'])) {
            $entry['item'] = $it['url'];
        }
        $list[] = $entry;
    }
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $list,
    ];
@endphp
<x-json-ld :data="$data" />
