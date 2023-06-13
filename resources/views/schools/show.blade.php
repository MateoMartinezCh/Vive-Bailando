<x-app-layout>
    <x-slot name="slot">

        <div class="flex flex-col">
            @isset($school)
                <div class="profile-page mt-96">
                    <div class="absolute top-16 w-full h-80 bg-left-top bg-cover bg-no-repeat"
                        style="background-image: url({{ empty($school->banner_img) ? asset('/storage/schools-banners/default.jpg)') : $school->banner_img }}";>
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
                                                src="{{ empty($school->avatar) ? asset('/storage/schools-thumbnails/descarga.jpg') : asset('/storage/users-avatar/' . $school->avatar) }}"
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
                                            {{ $school->name }} {{ $school->surnames }}
                                        </h3>
                                        <div class="text-sm leading-normal mt-0 mb-2 text-blueGray-400 font-bold uppercase">
                                            <i class="fas fa-map-marker-alt mr-2 text-lg text-blueGray-400"></i>
                                            {{ $school->location }}
                                        </div>
                                        <div class="mb-2 text-blueGray-600 mt-10">
                                            {{ $school->role == 'ADMIN' ? 'school' : $school->role }}
                                        </div>
                                        <div class="flex flex-wrap justify-center">
                                            <div class="w-full lg:w-9/12 px-4">
                                                <p class="mb-4 text-lg leading-relaxed text-blueGray-700">
                                                    {{ $school->description }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-10 py-10 border-t border-blueGray-200 text-center">

                                        <article>
                                            <div class="flex items-center mb-4 space-x-4">
                                                <img class="w-10 h-10 rounded-full"
                                                    src="{{ asset('/storage/users-avatar/avatar.png') }}" alt="">
                                                <div class="space-y-1 font-medium dark:text-white">
                                                    <p>Jese Leos <time datetime="2014-08-16 19:00"
                                                            class="block text-sm text-gray-500 dark:text-gray-400">Joined on
                                                            August 2014</time></p>
                                                </div>
                                            </div>
                                            <div class="flex items-center mb-1">
                                                <svg aria-hidden="true" class="w-5 h-5 text-yellow-400 dark:text-yellow-500" fill="currentColor"
                                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                    <title>First star</title>
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                    </path>
                                                </svg>

                                                <svg aria-hidden="true" class="w-5 h-5 dark:text-yellow-400"
                                                    fill="currentColor" viewBox="0 0 20 20"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <title>Second star</title>
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                    </path>
                                                </svg>
                                                <svg aria-hidden="true" class="w-5 h-5 text-yellow-400" fill="currentColor"
                                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                    <title>Third star</title>
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                    </path>
                                                </svg>
                                                <svg aria-hidden="true" class="w-5 h-5 text-yellow-400" fill="currentColor"
                                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                    <title>Fourth star</title>
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                    </path>
                                                </svg>
                                                <svg aria-hidden="true" class="w-5 h-5 text-yellow-400" fill="currentColor"
                                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                    <title>Fifth star</title>
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                    </path>
                                                </svg>
                                                <h3 class="ml-2 text-sm font-semibold text-gray-900 dark:text-white">
                                                    Thinking to buy another one!</h3>
                                            </div>
                                            <footer class="mb-5 text-sm text-gray-500 dark:text-gray-400">
                                                <p>Reviewed in the United Kingdom on <time datetime="2017-03-03 19:00">March
                                                        3, 2017</time></p>
                                            </footer>
                                            <p class="mb-2 text-gray-500 dark:text-gray-400">This is my third Invicta Pro
                                                Diver. They are just fantastic value for money. This one arrived yesterday
                                                and the first thing I did was set the time, popped on an identical strap
                                                from another Invicta and went in the shower with it to test the
                                                waterproofing.... No problems.</p>
                                            <p class="mb-3 text-gray-500 dark:text-gray-400">It is obviously not the same
                                                build quality as those very expensive watches. But that is like comparing a
                                                Citroën to a Ferrari. This watch was well under £100! An absolute bargain.
                                            </p>
                                            <a href="#"
                                                class="block mb-5 text-sm font-medium text-blue-600 hover:underline dark:text-blue-500">Read
                                                more</a>
                                            <aside>
                                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">19 people found
                                                    this helpful</p>
                                                <div
                                                    class="flex items-center mt-3 space-x-3 divide-x divide-gray-200 dark:divide-gray-600">
                                                    <a href="#"
                                                        class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-xs px-2 py-1.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Helpful</a>
                                                    <a href="#"
                                                        class="pl-4 text-sm font-medium text-blue-600 hover:underline dark:text-blue-500">Report
                                                        abuse</a>
                                                </div>
                                            </aside>
                                        </article>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            @else
                <div class="alert alert-danger">@lang('The user does not exists')<div>
                        <a href="{{ route('schools.index') }}"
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
