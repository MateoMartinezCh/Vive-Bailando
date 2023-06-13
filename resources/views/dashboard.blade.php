<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('/favicon.ico') }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/datepicker.min.js"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@auth

    <body class="font-sans antialiased {{ auth()->user()->theme }}">
    @else

        <body class="font-sans antialiased dark">
        @endauth
        <div class="bg-gray-100 dark:bg-gray-900">
            <div id="navbar">
                @include('layouts.navigation')
            </div>
        </div>

        <div id="myVideoContainer">
            <div class="video-container">
                <video id="myVideo" src="{{ asset('/storage/video.mp4') }}" autoplay loop muted></video>
                <div class="absolute top-0 right-0 bottom-0 left-0 overflow-hidden">
                    <div class="flex h-full items-center justify-center">
                        <div class="px-6 text-center text-white md:px-12">
                            <h1 class="mb-16 text-5xl font-bold tracking-tight md:text-6xl xl:text-7xl">
                                @lang('IMPROVE YOUR LIFE STYLE') <br /> <span class="dark:text-primary-900">@lang('DANCING')</span>
                            </h1>
                        </div>
                    </div>
                </div>
            </div>
            <div id="darkOverlay"></div>
        </div>

        <div class="content">
            <section class="py-8">
                <div class="container max-w-5xl mx-auto m-8">
                    <h2 class="w-full my-2 text-5xl font-bold leading-tight text-center text-primary-700">
                        @lang('Events')
                    </h2>
                    <div class="w-full mb-4">
                        <div class="h-1 mx-auto gradient w-64 opacity-25 my-0 py-0 rounded-t"></div>
                    </div>
                    <div class="flex flex-wrap">
                        <div class="w-5/6 sm:w-1/2 p-6">
                            <h3 class="text-3xl text-primary-700 font-bold leading-none mb-3">
                                @lang('Join in the best events of the community')
                            </h3>
                            <p class="text-white mb-8 text-justify  ">
                                @lang('Clicking here you can find the upcoming dance events to participate. You will also be able to buy the tickets here').
                                <br />
                                <br />

                            </p>
                        </div>
                        <div class="w-5/6 sm:w-1/2 p-6">
                            <img src="https://www.saborsbk.com/wp-content/uploads/2022/10/7-consejos-para-disfrutar-de-los-sociales-sbk.jpg"
                                alt="">
                        </div>
                    </div>
                    <h2 class="w-full my-2 text-5xl font-bold leading-tight text-center text-primary-700">
                        @lang('Schools')
                    </h2>
                    <div class="w-full mb-4">
                        <div class="h-1 mx-auto gradient w-64 opacity-25 my-0 py-0 rounded-t"></div>
                    </div>
                    <div class="flex flex-wrap flex-row-reverse">
                        <div class="w-5/6 sm:w-1/2 p-6">
                            <h3 class="text-3xl text-primary-700 font-bold leading-none mb-3">
                                @lang('Learn to dance in the best schools')
                            </h3>
                            <p class="text-white mb-8 text-justify">
                                @lang('Are you interested to learn to dance any style, click here to find the best school for you')
                                <br />
                                <br />
                            </p>
                        </div>
                        <div class="w-5/6 sm:w-1/2 p-6">
                            <img src="https://img2.rtve.es/imagenes/clases-danza-academia-baile/1619427007904.jpg"
                                alt="">
                        </div>
                    </div>
                    <h2 class="w-full my-2 text-5xl font-bold leading-tight text-center text-primary-700">
                        @lang('Pubs')
                    </h2>
                    <div class="w-full mb-4">
                        <div class="h-1 mx-auto gradient w-64 opacity-25 my-0 py-0 rounded-t"></div>
                    </div>
                    <div class="flex flex-wrap">
                        <div class="w-5/6 sm:w-1/2 p-6">
                            <h3 class="text-3xl text-primary-700 font-bold leading-none mb-3">
                                @lang('Locate a pub to sweet your day dancing')
                            </h3>
                            <p class="text-white mb-8 text-justify ">
                                @lang('Here you will find the best pubs to enjoy your night and have a good time')
                                <br />
                                <br />

                            </p>
                        </div>
                        <div class="w-5/6 sm:w-1/2 p-6">
                            <img src="https://weekmen.com/wp-content/uploads/2019/07/salsa-bachata-cadiz-sala-diwalli.jpg"
                                alt="">
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-white dark:bg-gray-900">
                <div class="max-w-screen-xl px-4 pb-8 mx-auto lg:pb-24 lg:px-6 ">
                    <h2
                        class="mb-6 text-3xl font-extrabold tracking-tight text-center text-gray-900 lg:mb-8 lg:text-3xl dark:text-white">
                        @lang('Frequently asked questions')</h2>
                    <div class="max-w-screen-md mx-auto">
                        <div id="accordion-flush" data-accordion="collapse"
                            data-active-classes="bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            data-inactive-classes="text-gray-500 dark:text-gray-400">
                            <h3 id="accordion-flush-heading-1">
                                <button type="button"
                                    class="flex items-center justify-between w-full py-5 font-medium text-left text-gray-900 bg-white border-b border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                    data-accordion-target="#accordion-flush-body-1" aria-expanded="true"
                                    aria-controls="accordion-flush-body-1">
                                    <span>@lang('How can I purchase tickets for the events displayed on the website?')</span>
                                    <svg data-accordion-icon="" class="w-6 h-6 rotate-180 shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </h3>
                            <div id="accordion-flush-body-1" class="" aria-labelledby="accordion-flush-heading-1">
                                <div class="py-5 border-b border-gray-200 dark:border-gray-700">
                                    <p class="mb-2 text-gray-500 dark:text-gray-400">Landwind is an open-source
                                        library of interactive components built on top of Tailwind CSS including
                                        buttons, dropdowns, modals, navbars, and more.</p>
                                    <p class="text-gray-500 dark:text-gray-400">Check out this guide to learn how
                                        to <a href="#"
                                            class="text-purple-600 dark:text-purple-500 hover:underline">get
                                            started</a> and start developing websites even faster with components on
                                        top of Tailwind CSS.</p>
                                </div>
                            </div>
                            <h3 id="accordion-flush-heading-2">
                                <button type="button"
                                    class="flex items-center justify-between w-full py-5 font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-700 dark:text-gray-400"
                                    data-accordion-target="#accordion-flush-body-2" aria-expanded="false"
                                    aria-controls="accordion-flush-body-2">
                                    <span>@lang('Is there a way to make reservations or secure seats for specific events?')</span>
                                    <svg data-accordion-icon="" class="w-6 h-6 shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </h3>
                            <div id="accordion-flush-body-2" class="hidden"
                                aria-labelledby="accordion-flush-heading-2">
                                <div class="py-5 border-b border-gray-200 dark:border-gray-700">
                                    <p class="mb-2 text-gray-500 dark:text-gray-400">Landwind is first
                                        conceptualized and designed using the Figma software so everything you see
                                        in the library has a design equivalent in our Figma file.</p>
                                    <p class="text-gray-500 dark:text-gray-400">Check out the <a href="#"
                                            class="text-purple-600 dark:text-purple-500 hover:underline">Figma
                                            design system</a> based on the utility classes from Tailwind CSS and
                                        components from Landwind.</p>
                                </div>
                            </div>
                            <h3 id="accordion-flush-heading-3">
                                <button type="button"
                                    class="flex items-center justify-between w-full py-5 font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-700 dark:text-gray-400"
                                    data-accordion-target="#accordion-flush-body-3" aria-expanded="false"
                                    aria-controls="accordion-flush-body-3">
                                    <span>@lang('What payment methods does the website accept for ticket purchases?')</span>
                                    <svg data-accordion-icon="" class="w-6 h-6 shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </h3>
                            <div id="accordion-flush-body-3" class="hidden"
                                aria-labelledby="accordion-flush-heading-3">
                                <div class="py-5 border-b border-gray-200 dark:border-gray-700">
                                    <p class="mb-2 text-gray-500 dark:text-gray-400">The main difference is that
                                        the core components from Landwind are open source under the MIT license,
                                        whereas Tailwind UI is a paid product. Another difference is that Landwind
                                        relies on smaller and standalone components, whereas Tailwind UI offers
                                        sections of pages.</p>
                                    <p class="mb-2 text-gray-500 dark:text-gray-400">However, we actually recommend
                                        using both Landwind, Landwind Pro, and even Tailwind UI as there is no
                                        technical reason stopping you from using the best of two worlds.</p>
                                    <p class="mb-2 text-gray-500 dark:text-gray-400">Learn more about these
                                        technologies:</p>
                                    <ul class="pl-5 text-gray-500 list-disc dark:text-gray-400">
                                        <li><a href="#"
                                                class="text-purple-600 dark:text-purple-500 hover:underline">Landwind
                                                Pro</a></li>
                                        <li><a href="#"
                                                class="text-purple-600 dark:text-purple-500 hover:underline">Tailwind
                                                UI</a></li>
                                    </ul>
                                </div>
                            </div>
                            <h3 id="accordion-flush-heading-4">
                                <button type="button"
                                    class="flex items-center justify-between w-full py-5 font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-700 dark:text-gray-400"
                                    data-accordion-target="#accordion-flush-body-4" aria-expanded="false"
                                    aria-controls="accordion-flush-body-4">
                                    <span>@lang('How can I contact the support team or customer service if I have any questions or issues related to the website or ticket purchases?')</span>
                                    <svg data-accordion-icon="" class="w-6 h-6 shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </h3>
                            <div id="accordion-flush-body-4" class="hidden"
                                aria-labelledby="accordion-flush-heading-4">
                                <div class="py-5 border-b border-gray-200 dark:border-gray-700">
                                    <p class="mb-2 text-gray-500 dark:text-gray-400">The main difference is that
                                        the core components from Landwind are open source under the MIT license,
                                        whereas Tailwind UI is a paid product. Another difference is that Landwind
                                        relies on smaller and standalone components, whereas Tailwind UI offers
                                        sections of pages.</p>
                                    <p class="mb-2 text-gray-500 dark:text-gray-400">However, we actually recommend
                                        using both Landwind, Landwind Pro, and even Tailwind UI as there is no
                                        technical reason stopping you from using the best of two worlds.</p>
                                    <p class="mb-2 text-gray-500 dark:text-gray-400">Learn more about these
                                        technologies:</p>
                                    <ul class="pl-5 text-gray-500 list-disc dark:text-gray-400">
                                        <li><a href="#"
                                                class="text-purple-600 dark:text-purple-500 hover:underline">Landwind
                                                Pro</a></li>
                                        <li><a href="#"
                                                class="text-purple-600 dark:text-purple-500 hover:underline">Tailwind
                                                UI</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <x-footer></x-footer>
        </div>
    </body>

</html>
