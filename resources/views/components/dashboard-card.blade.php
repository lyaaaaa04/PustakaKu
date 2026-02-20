@props(['title', 'value', 'color' => 'blue'])

<div class="bg-white overflow-hidden shadow rounded-xl p-5 text-center">
    <div class="text-sm text-gray-500">{{ $title }}</div>
    <div class="text-3xl font-bold text-{{ $color }}-600">{{ $value }}</div>
</div>

