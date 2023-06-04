<x-app-layout>
    <x-slot name="slot">
        <x-h1 class="text-center">@lang('Edit a dance style')</x-h1>
        <div
            class="w-full mx-auto sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">

            <form method="POST" action="{{ route('styles.update', $style->id) }}">
                @csrf
                @method("PUT")
                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="$style->name ?? old('name')"
                        required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="description" :value="__('Description')" />
                    <x-text-input id="description" class="block mt-1 w-full" type="text" name="description"
                        :value="$style->description ?? old('description')" required autofocus autocomplete="description" />
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="musical_instruments" :value="__('Musical Instruments')" />
                    <x-text-input id="musical_instruments" class="block mt-1 w-full" type="text" name="musical_instruments"
                        :value="$style->musical_instruments ?? old('musical_instruments')" required autofocus autocomplete="musical_instruments" />
                    <x-input-error :messages="$errors->get('musical_instruments')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="origins" :value="__('Stylistic origins')" />
                    <x-text-input id="origins" class="block mt-1 w-full" type="text" name="origins"
                        :value="$style->origins ?? old('origins')" required autofocus autocomplete="origins" />
                    <x-input-error :messages="$errors->get('origins')" class="mt-2" />
                </div>
                <x-datepicker id="origin_date" type="text" class="mt-4" name="origin_date" :value="$style->origin_date ?? old('origin_date')">
                </x-datepicker>
                <x-primary-button class="mt-4 text-xs">
                    {{ __('Edit') }}
                </x-primary-button>
                <a href="{{ route('styles.index') }}"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                    @lang('Return')
                </a>
            </form>
        </div>
    </x-slot>

</x-app-layout>
