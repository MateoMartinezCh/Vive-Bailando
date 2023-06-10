<x-app-layout>
    <x-slot name="slot">
        <x-h1 class="text-center">@lang('Dancers list')</x-h1>
        <div class="row flex mt-10">
            <div class="w-1/4 mx-4">

                <form method="GET" {{-- action="{{ dancers.filter }}" --}}>
                    @csrf
                    <label for="default-search"
                        class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="search" id="default-search"
                            class="block w-full p-4 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="@lang('Filter dancers by name')" required>
                        <button type="submit"
                            class="text-white absolute right-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">@lang('Filter')</button>
                    </div>
                </form>

                <form id="myForm" method="POST" {{-- action="{{ dancers.filter }}" --}}>
                    @forelse ($styles as $style)
                        <ul class="max-w-md space-y-1 text-gray-500 list-inside dark:text-gray-400">
                            <li class="flex items-center py-2">
                                <input type="checkbox" class="checkbox-input cursor-pointer" name="checkboxes[]"
                                    value="{{ $style->name }}">
                                <label for="checkbox" class="ms-3">{{ $style->name }}</label>
                            </li>
                        </ul>
                    @empty
                    @endforelse
                </form>
                <script>
                    const checkboxes = document.querySelectorAll('.checkbox-input');
                    const form = document.getElementById('myForm');

                    checkboxes.forEach(checkbox => {
                        checkbox.addEventListener('click', function() {
                            form.submit();
                        });
                    });
                </script>
            </div>
            <div
                class="grid w-3/4 md:grid-cols-3 grid-cols-1 me-4 text-sm font-medium text-gray-900 rounded-lg bg-white border border-gray-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                @forelse($dancers as $dancer)
                    <x-card card_header="{{ $dancer->name }} {{ $dancer->surnames }}"
                        card_thumbnail="{{ $dancer->thumbnail_img }}" route="dancers.show" id="{{ $dancer->id }}"></x-card>
                @empty
                    <p class='text-center'>@lang('There\'s no dancers')</p>
                @endforelse
            </div>
        </div>
    </x-slot>
</x-app-layout>
