<x-app-layout>
    <x-slot name="slot">

        <div class="flex flex-col">
            @isset($dancer)
                <div class="profile-page mt-96">
                    <div class="absolute top-16 w-full h-80 bg-left-top bg-cover bg-no-repeat"
                        style="background-image: url({{ empty($dancer->banner_img) ? asset('/storage/dancers-banners/default.jpg)') : $dancer->banner_img }}";>
                    </div>
                    <div class="top-auto bottom-0 left-0 right-0 w-full absolute pointer-events-none overflow-hidden h-70-px"
                        style="transform: translateZ(0px)">
                        <svg class="absolute bottom-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg"
                            preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 100" x="0" y="0">
                            <polygon class="text-blueGray-200 fill-current" points="2560 0 2560 100 0 100"></polygon>
                        </svg>
                    </div>
                    <section class="relative py-16 bg-gray-900">
                        <div class="container mx-auto px-4">
                            <div
                                class="relative flex flex-col min-w-0 break-words bg-white w-full mb-6 shadow-xl rounded-lg -mt-64">
                                <div class="px-6">
                                    <div class="flex flex-wrap justify-center">
                                        <div class="w-full lg:w-3/12 px-4 lg:order-2 flex justify-center">
                                            <img alt="..."
                                                src="{{ empty($dancer->avatar) ? asset('/storage/users-avatar/avatar.png') : asset('/storage/users-avatar/' . $dancer->avatar) }}"
                                                class="shadow-xl rounded-full h-auto align-middle border-none absolute -m-16 -ml-20 lg:-ml-16 w-52">
                                        </div>
                                        <div
                                            class="w-full lg:w-4/12 px-4 ms-64 lg:ms-0 lg:order-3 lg:text-right lg:self-center lg:flex lg:flex-row-reverse">
                                            <div class="py-6 px-3 ms-20 sm:mt-0 ">
                                                <x-heart-svg></x-heart-svg>
                                            </div>
                                        </div>
                                        <div class="w-full lg:w-4/12 px-4 lg:order-1">
                                            <div class="flex justify-center py-4 lg:pt-4 mt-10">
                                                <div class="mr-4 p-3 text-center">
                                                    <span
                                                        class="text-xl font-bold block uppercase tracking-wide text-blueGray-600">22</span><span
                                                        class="text-sm text-blueGray-400">Friends</span>
                                                </div>
                                                <div class="mr-4 p-3 text-center">
                                                    <span
                                                        class="text-xl font-bold block uppercase tracking-wide text-blueGray-600">10</span><span
                                                        class="text-sm text-blueGray-400">Photos</span>
                                                </div>
                                                <div class="lg:mr-4 p-3 text-center">
                                                    <span
                                                        class="text-xl font-bold block uppercase tracking-wide text-blueGray-600">89</span><span
                                                        class="text-sm text-blueGray-400">Comments</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center mt-12">
                                        <h3 class="text-4xl font-semibold leading-normal text-blueGray-700 mb-2">
                                            {{ $dancer->name }} {{ $dancer->surnames }}
                                        </h3>
                                        <div class="text-sm leading-normal mt-0 mb-2 text-blueGray-400 font-bold uppercase">
                                            <i class="fas fa-map-marker-alt mr-2 text-lg text-blueGray-400"></i>
                                            {{ $dancer->location }}
                                        </div>
                                        <div class="mb-2 text-blueGray-600 mt-10">
                                            {{ $dancer->role == 'ADMIN' ? 'DANCER' : $dancer->role }}
                                        </div>
                                        <div class="flex flex-wrap justify-center">
                                            <div class="w-full lg:w-9/12 px-4">
                                                <p class="mb-4 text-lg leading-relaxed text-blueGray-700">
                                                    {{ $dancer->description }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-10 py-10 border-t border-blueGray-200 text-center">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            @else
                <div class="alert alert-danger">@lang('The user does not exists')<div>
                        <a href="{{ route('dancers.index') }}"
                            class="inline-flex items-center px-3 py-2 text-sm font-medium text-center dark:text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            @lang('Return')
                            <svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </a>
                    </div>
                @endisset
            </div>
    </x-slot>
</x-app-layout>
