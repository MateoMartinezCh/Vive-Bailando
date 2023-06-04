<x-app-layout>
    <x-slot name="slot">
        <x-h1 class="text-center">@lang('Dancers list')</x-h1>
        <div class="row flex justify-center align-middle mt-10">
            <div
                class="grid grid-cols-3 text-sm font-medium text-gray-900 rounded-lg bg-white border border-gray-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                @forelse($dancers as $dancer)
                <x-card card_header="{{ $dancer->name }} {{ $dancer->surnames }}" card_thumbnail="{{ $dancer->thumbnail_img }}"></x-card>
                @empty
                    <p class='text-center'>@lang('There\'s no dancers')</p>
                @endforelse
            </div>
        </div>
    </x-slot>

</x-app-layout>
