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
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            <div id="navbar">
                @include('layouts.navigation')
            </div>

        </div>
        <div id="myVideoContainer">
            <div class="video-container">
                <video id="myVideo" src="{{ asset('/storage/video.mp4') }}" autoplay loop muted></video>
                <div class="video-text">BUENOS DÍAS</div>
            </div>
            <div id="darkOverlay"></div>
        </div>
        <div class="content">
            <h1>Contenido Adicional</h1>
            <p>
                Aquí puedes agregar más contenido que se desplazará mientras el video se
                mantiene en su lugar.
            </p>
            <p>Puedes hacer scroll hacia abajo para ver cómo funciona.</p>
            <p>¡Sigue bajando!</p>
            <h1>Contenido Adicional</h1>
            <p>
                Aquí puedes agregar más contenido que se desplazará mientras el video se
                mantiene en su lugar.
            </p>
            <p>Puedes hacer scroll hacia abajo para ver cómo funciona.</p>
            <p>¡Sigue bajando!</p>
            <h1>Contenido Adicional</h1>
            <p>
                Aquí puedes agregar más contenido que se desplazará mientras el video se
                mantiene en su lugar.
            </p>
            <p>Puedes hacer scroll hacia abajo para ver cómo funciona.</p>
            <p>¡Sigue bajando!</p>
            <h1>Contenido Adicional</h1>
            <p>
                Aquí puedes agregar más contenido que se desplazará mientras el video se
                mantiene en su lugar.
            </p>
            <p>Puedes hacer scroll hacia abajo para ver cómo funciona.</p>
            <p>¡Sigue bajando!</p>
            <h1>Contenido Adicional</h1>
            <p>
                Aquí puedes agregar más contenido que se desplazará mientras el video se
                mantiene en su lugar.
            </p>
            <p>Puedes hacer scroll hacia abajo para ver cómo funciona.</p>
            <p>¡Sigue bajando!</p>
            <h1>Contenido Adicional</h1>
            <p>
                Aquí puedes agregar más contenido que se desplazará mientras el video se
                mantiene en su lugar.
            </p>
            <p>Puedes hacer scroll hacia abajo para ver cómo funciona.</p>
            <p>¡Sigue bajando!</p>
            <h1>Contenido Adicional</h1>
            <p>
                Aquí puedes agregar más contenido que se desplazará mientras el video se
                mantiene en su lugar.
            </p>
            <p>Puedes hacer scroll hacia abajo para ver cómo funciona.</p>
            <p>¡Sigue bajando!</p>
            <h1>Contenido Adicional</h1>
            <p>
                Aquí puedes agregar más contenido que se desplazará mientras el video se
                mantiene en su lugar.
            </p>
            <p>Puedes hacer scroll hacia abajo para ver cómo funciona.</p>
            <p>¡Sigue bajando!</p>
            <h1>Contenido Adicional</h1>
            <p>
                Aquí puedes agregar más contenido que se desplazará mientras el video se
                mantiene en su lugar.
            </p>
            <p>Puedes hacer scroll hacia abajo para ver cómo funciona.</p>
            <p>¡Sigue bajando!</p>
        </div>

        <!-- Agrega más contenido adicional si lo deseas -->

        <!-- Page Content -->
        <main>
            <div class="relative overflow-hidden">
                <video class="w-full h-full object-cover" autoplay loop muted>
                    <source src="{{ asset('/storage/video.mp4') }}" type="video/mp4">
                    <!-- Si deseas agregar más formatos de video compatibles, puedes usar las etiquetas <source> adicionales aquí -->
                </video>
                <div
                    class="absolute top-0 right-0 bottom-0 left-0 h-full w-full overflow-hidden bg-[hsla(0,0%,0%,0.75)] bg-fixed">
                    <div class="flex h-full items-center justify-center">
                        <div class="px-6 text-center text-white {{-- dark:text-primary-400 --}} md:px-12">
                            <h1 class="mb-16 text-5xl font-bold tracking-tight md:text-6xl xl:text-7xl">
                                @lang('IMPROVE YOUR LIFE STYLE') <br /> <span class="dark:text-primary-900">@lang('DANCING')</span>
                            </h1>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="relative -mt-12 lg:-mt-24">
                    <svg viewBox="0 0 1428 174" version="1.1" xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <g transform="translate(-2.000000, 44.000000)" fill="#FFFFFF" fill-rule="nonzero">
                                <path
                                    d="M0,0 C90.7283404,0.927527913 147.912752,27.187927 291.910178,59.9119003 C387.908462,81.7278826 543.605069,89.334785 759,82.7326078 C469.336065,156.254352 216.336065,153.6679 0,74.9732496"
                                    opacity="0.100000001"></path>
                                <path
                                    d="M100,104.708498 C277.413333,72.2345949 426.147877,52.5246657 546.203633,45.5787101 C666.259389,38.6327546 810.524845,41.7979068 979,55.0741668 C931.069965,56.122511 810.303266,74.8455141 616.699903,111.243176 C423.096539,147.640838 250.863238,145.462612 100,104.708498 Z"
                                    opacity="0.100000001"></path>
                                <path
                                    d="M1046,51.6521276 C1130.83045,29.328812 1279.08318,17.607883 1439,40.1656806 L1439,120 C1271.17211,77.9435312 1140.17211,55.1609071 1046,51.6521276 Z"
                                    id="Path-4" opacity="0.200000003"></path>
                            </g>
                            <g transform="translate(-4.000000, 76.000000)" fill="#333333" fill-rule="nonzero">
                                <path
                                    d="M0.457,34.035 C57.086,53.198 98.208,65.809 123.822,71.865 C181.454,85.495 234.295,90.29 272.033,93.459 C311.355,96.759 396.635,95.801 461.025,91.663 C486.76,90.01 518.727,86.372 556.926,80.752 C595.747,74.596 622.372,70.008 636.799,66.991 C663.913,61.324 712.501,49.503 727.605,46.128 C780.47,34.317 818.839,22.532 856.324,15.904 C922.689,4.169 955.676,2.522 1011.185,0.432 C1060.705,1.477 1097.39,3.129 1121.236,5.387 C1161.703,9.219 1208.621,17.821 1235.4,22.304 C1285.855,30.748 1354.351,47.432 1440.886,72.354 L1441.191,104.352 L1.121,104.031 L0.457,34.035 Z">
                                </path>
                            </g>
                        </g>
                    </svg>
                </div> --}}
            <section class="bg-white dark:bg-gray-900 border-b py-8">
                <div class="container max-w-5xl mx-auto m-8">
                    <h2 class="w-full my-2 text-5xl font-bold leading-tight text-center text-gray-800">
                        Title
                    </h2>
                    <div class="w-full mb-4">
                        <div class="h-1 mx-auto gradient w-64 opacity-25 my-0 py-0 rounded-t"></div>
                    </div>
                    <div class="flex flex-wrap">
                        <div class="w-5/6 sm:w-1/2 p-6">
                            <h3 class="text-3xl text-gray-800 font-bold leading-none mb-3">
                                Lorem ipsum dolor sit amet
                            </h3>
                            <p class="text-gray-600 mb-8">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam at ipsum eu nunc
                                commodo
                                posuere et
                                sit amet ligula.
                                <br />
                                <br />

                            </p>
                        </div>

                    </div>
                    <div class="flex flex-wrap flex-col-reverse sm:flex-row">
                        <div class="w-full sm:w-1/2 p-6 mt-6">
                            <div class="align-middle">
                                <h3 class="text-3xl text-gray-800 font-bold leading-none mb-3">
                                    Lorem ipsum dolor sit amet
                                </h3>
                                <p class="text-gray-600 mb-8">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam at ipsum eu
                                    nunc
                                    commodo
                                    posuere et sit amet ligula.
                                    <br />
                                    <br />
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="bg-white border-b py-8">
                <div class="container mx-auto flex flex-wrap pt-4 pb-12">
                    <h2 class="w-full my-2 text-5xl font-bold leading-tight text-center text-gray-800">
                        Title
                    </h2>
                    <div class="w-full mb-4">
                        <div class="h-1 mx-auto gradient w-64 opacity-25 my-0 py-0 rounded-t"></div>
                    </div>
                    <div class="w-full md:w-1/3 p-6 flex flex-col flex-grow flex-shrink">
                        <div class="flex-1 bg-white rounded-t rounded-b-none overflow-hidden shadow">
                            <a href="#" class="flex flex-wrap no-underline hover:no-underline">
                                <p class="w-full text-gray-600 text-xs md:text-sm px-6">
                                    xGETTING STARTED
                                </p>
                                <div class="w-full font-bold text-xl text-gray-800 px-6">
                                    Lorem ipsum dolor sit amet.
                                </div>
                                <p class="text-gray-800 text-base px-6 mb-5">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam at ipsum eu
                                    nunc
                                    commodo
                                    posuere et sit amet ligula.
                                </p>
                            </a>
                        </div>
                        <div class="flex-none mt-auto bg-white rounded-b rounded-t-none overflow-hidden shadow p-6">
                            <div class="flex items-center justify-start">
                                <button
                                    class="mx-auto lg:mx-0 hover:underline gradient text-white font-bold rounded-full my-6 py-4 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out">
                                    Action
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-1/3 p-6 flex flex-col flex-grow flex-shrink">
                        <div class="flex-1 bg-white rounded-t rounded-b-none overflow-hidden shadow">
                            <a href="#" class="flex flex-wrap no-underline hover:no-underline">
                                <p class="w-full text-gray-600 text-xs md:text-sm px-6">
                                    xGETTING STARTED
                                </p>
                                <div class="w-full font-bold text-xl text-gray-800 px-6">
                                    Lorem ipsum dolor sit amet.
                                </div>
                                <p class="text-gray-800 text-base px-6 mb-5">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam at ipsum eu
                                    nunc
                                    commodo
                                    posuere et sit amet ligula.
                                </p>
                            </a>
                        </div>
                        <div class="flex-none mt-auto bg-white rounded-b rounded-t-none overflow-hidden shadow p-6">
                            <div class="flex items-center justify-center">
                                <button
                                    class="mx-auto lg:mx-0 hover:underline gradient text-white font-bold rounded-full my-6 py-4 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out">
                                    Action
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-1/3 p-6 flex flex-col flex-grow flex-shrink">
                        <div class="flex-1 bg-white rounded-t rounded-b-none overflow-hidden shadow">
                            <a href="#" class="flex flex-wrap no-underline hover:no-underline">
                                <p class="w-full text-gray-600 text-xs md:text-sm px-6">
                                    xGETTING STARTED
                                </p>
                                <div class="w-full font-bold text-xl text-gray-800 px-6">
                                    Lorem ipsum dolor sit amet.
                                </div>
                                <p class="text-gray-800 text-base px-6 mb-5">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam at ipsum eu
                                    nunc
                                    commodo
                                    posuere et sit amet ligula.
                                </p>
                            </a>
                        </div>
                        <div class="flex-none mt-auto bg-white rounded-b rounded-t-none overflow-hidden shadow p-6">
                            <div class="flex items-center justify-end">
                                <button
                                    class="mx-auto lg:mx-0 hover:underline gradient text-white font-bold rounded-full my-6 py-4 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out">
                                    Action
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="bg-white dark:bg-gray-900">
                <div class="max-w-screen-xl px-4 pb-8 mx-auto lg:pb-24 lg:px-6 ">
                    <h2
                        class="mb-6 text-3xl font-extrabold tracking-tight text-center text-gray-900 lg:mb-8 lg:text-3xl dark:text-white">
                        Frequently asked questions</h2>
                    <div class="max-w-screen-md mx-auto">
                        <div id="accordion-flush" data-accordion="collapse"
                            data-active-classes="bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            data-inactive-classes="text-gray-500 dark:text-gray-400">
                            <h3 id="accordion-flush-heading-1">
                                <button type="button"
                                    class="flex items-center justify-between w-full py-5 font-medium text-left text-gray-900 bg-white border-b border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                    data-accordion-target="#accordion-flush-body-1" aria-expanded="true"
                                    aria-controls="accordion-flush-body-1">
                                    <span>Can I use Landwind in open-source projects?</span>
                                    <svg data-accordion-icon="" class="w-6 h-6 rotate-180 shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </h3>
                            <div id="accordion-flush-body-1" class=""
                                aria-labelledby="accordion-flush-heading-1">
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
                                    <span>Is there a Figma file available?</span>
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
                                    <span>What are the differences between Landwind and Tailwind UI?</span>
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
                                    <span>What about browser support?</span>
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
        </main>

        <x-footer></x-footer>
    </body>

</html>
