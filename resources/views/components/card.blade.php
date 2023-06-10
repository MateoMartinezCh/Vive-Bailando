@props(['route','id','card_header' => 'CardTittle', 'card_thumbnail' => ''])

@php
@endphp


<a href="{{ route("$route", $id) }}" class="p-1">
    <div class="max-w-sm bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
        <img class="rounded-t-lg w-full max-h-52 object-cover"
            src="{{ empty($card_thumbnail) ? asset('/storage/dancers-thumbnails/default.jpg') : $card_thumbnail }}"
            alt="" />
        <div class="p-5">
            <h5 class="mb-2 text-2xl text-center font-bold tracking-tight text-gray-900 dark:text-white">{{ $card_header }}</h5>
        </div>
    </div>
</a>
