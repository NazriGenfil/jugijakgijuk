@props(['eyebrow','title','text'])
<div class="page-header">
    <div><p class="eyebrow">{{ $eyebrow }}</p><h1>{{ $title }}</h1><p>{{ $text }}</p></div>
    {{ $slot }}
</div>
