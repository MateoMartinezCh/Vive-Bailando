@props(['card_header' => 'CardTittle', 'card_thumbnail' => 'Hola'])

@php
@endphp


<div class="max-w-sm bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
    <a href="#">
        <img class="rounded-t-lg w-full max-h-52 object-cover" src="{{ empty($card_thumbnail) ? asset('/storage/dancers-thumbnails/default.jpg') : $card_thumbnail}}" alt="" />
    </a>
    <div class="p-5">
        <a href="#">
            <h5 class="mb-2 text-2xl text-center font-bold tracking-tight text-gray-900 dark:text-white">Noteworthy technology acquisitions 2021</h5>
        </a>
    </div>
</div>