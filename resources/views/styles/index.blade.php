<x-app-layout>
    <x-slot name="slot">
        @auth
            @if (auth()->user()->role === 'ADMIN')
                <x-primary-link :href="route('styles.create')">
                    {{ __('New Style') }}
                </x-primary-link>
            @endif
        @endauth
        <x-h1 class="text-center">@lang('Dance Styles')</x-h1>
        <div class="row flex justify-center align-middle mt-10">
            <div
                class="w-56 text-sm font-medium text-gray-900 rounded-lg bg-white border border-gray-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                @forelse($styles as $style)
                    <a href="{{ route('styles.show', $style->id) }}"
                        class="block px-4 py-2 rounded-lg cursor-pointer hover:bg-gray-100 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:border-gray-600 dark:hover:bg-gray-600 dark:hover:text-white dark:focus:ring-gray-500 dark:focus:text-white">
                        {{ $style->name }}
                    </a>
                    @auth
                        @if (auth()->user()->role === 'ADMIN')
                            <x-primary-link :href="route('styles.edit', $style)">
                                {{ __('Edit') }}
                            </x-primary-link>
                            <form method="POST" action="{{ route('styles.destroy', $style) }}">
                                @method('DELETE')
                                @csrf
                                <x-danger-button>
                                    @lang('Delete')
                                </x-danger-button>
                            </form>
                        @endif
                    @endauth
                @empty
                    <p class='text-center'>@lang('There\'s no styles')</p>
                @endforelse
            </div>
        </div>
    </x-slot>

</x-app-layout>
