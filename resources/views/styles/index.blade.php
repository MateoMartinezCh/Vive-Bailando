<x-app-layout>
    <x-slot name="slot">
        <div class="row flex justify-center align-middle mt-10">
            <div class="w-48 text-sm font-medium text-gray-900 rounded-lg bg-white border border-gray-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                @forelse($styles as $style )
                <a href="{{route('styles.show',$style->id)}}" class="block w-full px-4 py-2 rounded-lg cursor-pointer hover:bg-gray-100 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:border-gray-600 dark:hover:bg-gray-600 dark:hover:text-white dark:focus:ring-gray-500 dark:focus:text-white">
                    {{$style->name}}
                </a>
                @empty
                <p>No hay ningún Estilo</p>
                @endforelse
            </div>
        </div>
    </x-slot>

</x-app-layout>