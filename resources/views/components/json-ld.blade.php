@props(['data' => []])
{{-- Renders a JSON-LD <script>. Pass an associative array as :data. --}}
@if (!empty($data))
<script type="application/ld+json">{!! json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
