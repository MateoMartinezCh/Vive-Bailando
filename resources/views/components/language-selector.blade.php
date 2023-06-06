@if (app()->getLocale() == 'en')
    <button type="button" data-dropdown-toggle="language-dropdown-menu"
        class="inline-flex items-center font-medium justify-end px-4 py-2 text-sm text-gray-900 dark:text-white rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700 dark:hover:text-white">
        <svg class="w-5 h-5 mr-2" version="1.1" xmlns="http://www.w3.org/2000/svg"
            xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 130 120" enable-background="new 0 0 130 120"
            xml:space="preserve">
            <g id="Infos">
                <rect id="BG" x="-200" y="-1350" fill="#D8D8D8" width="2180" height="1700" />
            </g>
            <g id="Others">
                <g>
                    <rect y="0" fill="#DC4437" width="130" height="13.3" />
                    <rect y="26.7" fill="#DC4437" width="130" height="13.3" />
                    <rect y="80" fill="#DC4437" width="130" height="13.3" />
                    <rect y="106.7" fill="#DC4437" width="130" height="13.3" />
                    <rect y="53.3" fill="#DC4437" width="130" height="13.3" />
                    <rect y="13.3" fill="#FFFFFF" width="130" height="13.3" />
                    <rect y="40" fill="#FFFFFF" width="130" height="13.3" />
                    <rect y="93.3" fill="#FFFFFF" width="130" height="13.3" />
                    <rect y="66.7" fill="#FFFFFF" width="130" height="13.3" />
                    <rect y="0" fill="#2A66B7" width="70" height="66.7" />
                    <polygon fill="#FFFFFF"
                        points="13.5,4 15.8,8.9 21,9.7 17.2,13.6 18.1,19 13.5,16.4 8.9,19 9.8,13.6 6,9.7 11.2,8.9 " />
                    <polygon fill="#FFFFFF"
                        points="34,4 36.3,8.9 41.5,9.7 37.8,13.6 38.6,19 34,16.4 29.4,19 30.2,13.6 26.5,9.7 31.7,8.9 " />
                    <polygon fill="#FFFFFF"
                        points="54.5,4 56.8,8.9 62,9.7 58.2,13.6 59.1,19 54.5,16.4 49.9,19 50.8,13.6 47,9.7 52.2,8.9 " />
                    <polygon fill="#FFFFFF"
                        points="24,24 26.3,28.9 31.5,29.7 27.8,33.6 28.6,39 24,36.4 19.4,39 20.2,33.6 16.5,29.7 21.7,28.9 	" />
                    <polygon fill="#FFFFFF"
                        points="44.5,24 46.8,28.9 52,29.7 48.2,33.6 49.1,39 44.5,36.4 39.9,39 40.8,33.6 37,29.7 42.2,28.9 " />
                    <polygon fill="#FFFFFF"
                        points="13.5,45.2 15.8,50.1 21,50.9 17.2,54.7 18.1,60.2 13.5,57.6 8.9,60.2 9.8,54.7 6,50.9 11.2,50.1 " />
                    <polygon fill="#FFFFFF"
                        points="34,45.2 36.3,50.1 41.5,50.9 37.8,54.7 38.6,60.2 34,57.6 29.4,60.2 30.2,54.7 26.5,50.9 	31.7,50.1" />
                    <polygon fill="#FFFFFF"
                        points="54.5,45.2 56.8,50.1 62,50.9 58.2,54.7 59.1,60.2 54.5,57.6 49.9,60.2 50.8,54.7 47,50.9 	52.2,50.1" />
                </g>
            </g>
            <g id="Europe">
                <g id="Row_5">
                </g>
                <g id="Row_4">
                </g>
                <g id="Row_3">
                </g>
                <g id="Row_2">
                </g>
                <g id="Row_1">
                </g>
            </g>
        </svg>
        English (US)
    </button>
@else
    <button type="button" data-dropdown-toggle="language-dropdown-menu"
        class="inline-flex items-center font-medium justify-end px-4 py-2 text-sm text-gray-900 dark:text-white rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700 dark:hover:text-white">
        <svg class="h-5 w-5 mr-2" viewBox="0 0 36 36" xmlns="http://www.w3.org/2000/svg"
            xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img"
            class="iconify iconify--twemoji" preserveAspectRatio="xMidYMid meet">
            <path fill="#C60A1D" d="M36 27a4 4 0 0 1-4 4H4a4 4 0 0 1-4-4V9a4 4 0 0 1 4-4h28a4 4 0 0 1 4 4v18z"></path>
            <path fill="#FFC400" d="M0 12h36v12H0z"></path>
            <path fill="#EA596E" d="M9 17v3a3 3 0 1 0 6 0v-3H9z"></path>
            <path fill="#F4A2B2" d="M12 16h3v3h-3z"></path>
            <path fill="#DD2E44" d="M9 16h3v3H9z"></path>
            <ellipse fill="#EA596E" cx="12" cy="14.5" rx="3" ry="1.5"></ellipse>
            <ellipse fill="#FFAC33" cx="12" cy="13.75" rx="3" ry=".75"></ellipse>
            <path fill="#99AAB5" d="M7 16h1v7H7zm9 0h1v7h-1z"></path>
            <path fill="#66757F" d="M6 22h3v1H6zm9 0h3v1h-3zm-8-7h1v1H7zm9 0h1v1h-1z"></path>
        </svg>
        Español (ES)
    </button>
@endif
<!-- Dropdown -->
<div class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded-lg shadow dark:bg-gray-700"
    id="language-dropdown-menu">
    <ul class="py-2 font-medium" role="none">
        @if (app()->getLocale() == 'es')
            <li>
                <a href="/locale/en"
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-600 dark:hover:text-white"
                    role="menuitem">
                    <div class="inline-flex items-center">
                        <svg class="w-3.5 h-3.5 mr-2" version="1.1" xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 130 120"
                            enable-background="new 0 0 130 120" xml:space="preserve">
                            <g id="Infos">
                                <rect id="BG" x="-200" y="-1350" fill="#D8D8D8" width="2180"
                                    height="1700" />
                            </g>
                            <g id="Others">
                                <g>
                                    <rect y="0" fill="#DC4437" width="130" height="13.3" />
                                    <rect y="26.7" fill="#DC4437" width="130" height="13.3" />
                                    <rect y="80" fill="#DC4437" width="130" height="13.3" />
                                    <rect y="106.7" fill="#DC4437" width="130" height="13.3" />
                                    <rect y="53.3" fill="#DC4437" width="130" height="13.3" />
                                    <rect y="13.3" fill="#FFFFFF" width="130" height="13.3" />
                                    <rect y="40" fill="#FFFFFF" width="130" height="13.3" />
                                    <rect y="93.3" fill="#FFFFFF" width="130" height="13.3" />
                                    <rect y="66.7" fill="#FFFFFF" width="130" height="13.3" />
                                    <rect y="0" fill="#2A66B7" width="70" height="66.7" />
                                    <polygon fill="#FFFFFF"
                                        points="13.5,4 15.8,8.9 21,9.7 17.2,13.6 18.1,19 13.5,16.4 8.9,19 9.8,13.6 6,9.7 11.2,8.9 " />
                                    <polygon fill="#FFFFFF"
                                        points="34,4 36.3,8.9 41.5,9.7 37.8,13.6 38.6,19 34,16.4 29.4,19 30.2,13.6 26.5,9.7 31.7,8.9 " />
                                    <polygon fill="#FFFFFF"
                                        points="54.5,4 56.8,8.9 62,9.7 58.2,13.6 59.1,19 54.5,16.4 49.9,19 50.8,13.6 47,9.7 52.2,8.9 " />
                                    <polygon fill="#FFFFFF"
                                        points="24,24 26.3,28.9 31.5,29.7 27.8,33.6 28.6,39 24,36.4 19.4,39 20.2,33.6 16.5,29.7 21.7,28.9 " />
                                    <polygon fill="#FFFFFF"
                                        points="44.5,24 46.8,28.9 52,29.7 48.2,33.6 49.1,39 44.5,36.4 39.9,39 40.8,33.6 37,29.7 42.2,28.9 " />
                                    <polygon fill="#FFFFFF"
                                        points="13.5,45.2 15.8,50.1 21,50.9 17.2,54.7 18.1,60.2 13.5,57.6 8.9,60.2 9.8,54.7 6,50.9 11.2,50.1 " />
                                    <polygon fill="#FFFFFF"
                                        points="34,45.2 36.3,50.1 41.5,50.9 37.8,54.7 38.6,60.2 34,57.6 29.4,60.2 30.2,54.7 26.5,50.9 31.7,50.1 " />
                                    <polygon fill="#FFFFFF"
                                        points="54.5,45.2 56.8,50.1 62,50.9 58.2,54.7 59.1,60.2 54.5,57.6 49.9,60.2 50.8,54.7 47,50.9 	52.2,50.1 " />
                                </g>
                            </g>
                            <g id="Europe">
                                <g id="Row_5">
                                </g>
                                <g id="Row_4">
                                </g>
                                <g id="Row_3">
                                </g>
                                <g id="Row_2">
                                </g>
                                <g id="Row_1">
                                </g>
                            </g>
                        </svg>
                        English (US)
                    </div>
                </a>
            </li>
        @else
            <li>
                <a href="/locale/es"
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-600 dark:hover:text-white"
                    role="menuitem">
                    <div class="inline-flex items-center">
                        <svg class="h-3.5 w-3.5 mr-2" viewBox="0 0 36 36" xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img"
                            class="iconify iconify--twemoji" preserveAspectRatio="xMidYMid meet">
                            <path fill="#C60A1D"
                                d="M36 27a4 4 0 0 1-4 4H4a4 4 0 0 1-4-4V9a4 4 0 0 1 4-4h28a4 4 0 0 1 4 4v18z"></path>
                            <path fill="#FFC400" d="M0 12h36v12H0z"></path>
                            <path fill="#EA596E" d="M9 17v3a3 3 0 1 0 6 0v-3H9z"></path>
                            <path fill="#F4A2B2" d="M12 16h3v3h-3z"></path>
                            <path fill="#DD2E44" d="M9 16h3v3H9z"></path>
                            <ellipse fill="#EA596E" cx="12" cy="14.5" rx="3" ry="1.5">
                            </ellipse>
                            <ellipse fill="#FFAC33" cx="12" cy="13.75" rx="3" ry=".75">
                            </ellipse>
                            <path fill="#99AAB5" d="M7 16h1v7H7zm9 0h1v7h-1z"></path>
                            <path fill="#66757F" d="M6 22h3v1H6zm9 0h3v1h-3zm-8-7h1v1H7zm9 0h1v1h-1z"></path>
                        </svg>
                        Español (ES)
                    </div>
                </a>
            </li>
        @endif
    </ul>
</div>
