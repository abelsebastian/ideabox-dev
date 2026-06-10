@props(['url' => null, 'target' => '_self', 'reordering' => false, 'customAttributes' => []])

@if (!$reordering && $attributes->has('wire:sortable.item'))
    @php
        $attributes = $attributes->filter(fn ($value, $key) => $key !== 'wire:sortable.item');
    @endphp
@endif

<tr
    {{-- {{ $attributes->merge($customAttributes) }} --}}

    {{ $attributes->merge(array_merge(['class' => 'flex md:table-row flex-col py-2 mb-3 md:p-0 md:m-0 shadow md:shadow-none'], $customAttributes)) }}

    @if ($url)
        onclick="window.open('{{ $url }}', '{{ $target }}')"
        style="cursor:pointer"
    @endif
>
    {{ $slot }}
</tr>
