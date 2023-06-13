<!-- Footer section with social media icons and newsletter sign-up -->
<style>
    .social-icon {
        width: 40px;
        height: 40px;
        background-color: #333;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.3s ease;
    }

    .social-icon:hover {
        background-color: #555;
    }

    .social-icon i {
        font-size: 20px;
        color: #fff;
    }
</style>
<footer class="bg-neutral-900 text-center text-white dark:bg-gray-800">
    <div class="flex justify-center gap-4 pt-2 mb-3">
        <a href="https://www.facebook.com" class="social-icon dark:bg-blue-400 dark:hover:bg-blue-600">
            <i class="fab fa-facebook text-white"></i>
        </a>
        <a href="https://www.instagram.com" class="social-icon dark:bg-pink-500 dark:hover:bg-pink-700">
            <i class="fab fa-instagram text-white"></i>
        </a>
        <a href="https://www.linkedin.com" class="social-icon dark:bg-blue-700 dark:hover:bg-blue-900">
            <i class="fab fa-linkedin text-white"></i>
        </a>
        <a href="https://github.com" class="social-icon dark:bg-gray-900 dark:hover:bg-gray-600">
            <i class="fab fa-github text-white"></i>
        </a>
        <a href="https://twitter.com" class="social-icon dark:bg-blue-400 dark:hover:bg-blue-600">
            <i class="fab fa-twitter text-white"></i>
        </a>
    </div>



    <!-- Newsletter sign-up form -->
    <div>
        <form action="">
            <div class="grid-cols-1 grid items-center justify-center gap-4 md:grid-cols-3">
                <div class="md:mb-6 md:ml-auto">
                    <p class="">
                        <strong>Sign up for our newsletter</strong>
                    </p>
                </div>

                <!-- Newsletter sign-up input field -->
                <div class="relative md:mb-6" data-te-input-wrapper-init>
                    <input type="text"
                        class="peer block min-h-[auto] w-full rounded border-0 bg-transparent px-3 py-[0.32rem] leading-[1.6] text-neutral-200 outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
                        id="exampleFormControlInput1" placeholder="Email address" />
                    <label for="exampleFormControlInput1"
                        class="pointer-events-none absolute left-3 top-0 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-200 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-neutral-200 peer-data-[te-input-state-active]:-translate-y-[0.9rem] peer-data-[te-input-state-active]:scale-[0.8] motion-reduce:transition-none dark:text-neutral-200 dark:peer-focus:text-neutral-200">Email
                        address
                    </label>
                </div>

                <!-- Newsletter sign-up submit button -->
                <div class="mb-6 md:mr-auto">
                    <button type="submit"
                        class="inline-block rounded border-2 border-neutral-50 px-6 pb-[6px] pt-2 text-xs font-medium uppercase leading-normal text-neutral-50 transition duration-150 ease-in-out hover:border-neutral-100 hover:bg-neutral-500 hover:bg-opacity-10 hover:text-neutral-100 focus:border-neutral-100 focus:text-neutral-100 focus:outline-none focus:ring-0 active:border-neutral-200 active:text-neutral-200 dark:hover:bg-neutral-100 dark:hover:bg-opacity-10"
                        data-te-ripple-init data-te-ripple-color="light">
                        Subscribe
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Links section -->
    <div class="mx-6 py-10 text-center md:text-left">
        <div class="grid-1 grid gap-8 md:grid-cols-2 lg:grid-cols-4">
            <!-- Tailwind Elements section -->
            <div class="">
                <h6 class="mb-4 flex items-center justify-center font-semibold uppercase md:justify-start">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                        class="mr-3 h-4 w-4">
                        <path
                            d="M12.378 1.602a.75.75 0 00-.756 0L3 6.632l9 5.25 9-5.25-8.622-5.03zM21.75 7.93l-9 5.25v9l8.628-5.032a.75.75 0 00.372-.648V7.93zM11.25 22.18v-9l-9-5.25v8.57a.75.75 0 00.372.648l8.628 5.033z" />
                    </svg>
                    Tailwind ELEMENTS
                </h6>
                <p>
                    Here you can use rows and columns to organize your footer
                    content. Lorem ipsum dolor sit amet, consectetur adipisicing
                    elit.
                </p>
            </div>
            <!-- Products section -->
            <div class="">
                <h6 class="mb-4 flex justify-center font-semibold uppercase md:justify-start">
                    Products
                </h6>
                <p class="mb-4">
                    <a href="#!" class="text-neutral-600 dark:text-neutral-200">Angular</a>
                </p>
                <p class="mb-4">
                    <a href="#!" class="text-neutral-600 dark:text-neutral-200">React</a>
                </p>
                <p class="mb-4">
                    <a href="#!" class="text-neutral-600 dark:text-neutral-200">Vue</a>
                </p>
                <p>
                    <a href="#!" class="text-neutral-600 dark:text-neutral-200">Laravel</a>
                </p>
            </div>
            <!-- Useful links section -->
            <div class="">
                <h6 class="mb-4 flex justify-center font-semibold uppercase md:justify-start">
                    Useful links
                </h6>
                <p class="mb-4">
                    <a href="#!" class="text-neutral-600 dark:text-neutral-200">Pricing</a>
                </p>
                <p class="mb-4">
                    <a href="#!" class="text-neutral-600 dark:text-neutral-200">Settings</a>
                </p>
                <p class="mb-4">
                    <a href="#!" class="text-neutral-600 dark:text-neutral-200">Orders</a>
                </p>
                <p>
                    <a href="#!" class="text-neutral-600 dark:text-neutral-200">Help</a>
                </p>
            </div>
            <!-- Contact section -->
            <div>
                <h6 class="mb-4 flex justify-center font-semibold uppercase md:justify-start">
                    Contact
                </h6>
                <p class="mb-4 flex items-center justify-center md:justify-start">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                        class="mr-3 h-5 w-5">
                        <path
                            d="M11.47 3.84a.75.75 0 011.06 0l8.69 8.69a.75.75 0 101.06-1.06l-8.689-8.69a2.25 2.25 0 00-3.182 0l-8.69 8.69a.75.75 0 001.061 1.06l8.69-8.69z" />
                        <path
                            d="M12 5.432l8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 01-.75-.75v-4.5a.75.75 0 00-.75-.75h-3a.75.75 0 00-.75.75V21a.75.75 0 01-.75.75H5.625a1.875 1.875 0 01-1.875-1.875v-6.198a2.29 2.29 0 00.091-.086L12 5.43z" />
                    </svg>
                    Rojales 03170, Alicante, España
                </p>
                <p class="mb-4 flex items-center justify-center md:justify-start">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                        class="mr-3 h-5 w-5">
                        <path
                            d="M1.5 8.67v8.58a3 3 0 003 3h15a3 3 0 003-3V8.67l-8.928 5.493a3 3 0 01-3.144 0L1.5 8.67z" />
                        <path
                            d="M22.5 6.908V6.75a3 3 0 00-3-3h-15a3 3 0 00-3 3v.158l9.714 5.978a1.5 1.5 0 001.572 0L22.5 6.908z" />
                    </svg>
                    help@vivebailando.com
                </p>
                <p class="mb-4 flex items-center justify-center md:justify-start">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                        class="mr-3 h-5 w-5">
                        <path fill-rule="evenodd"
                            d="M1.5 4.5a3 3 0 013-3h1.372c.86 0 1.61.586 1.819 1.42l1.105 4.423a1.875 1.875 0 01-.694 1.955l-1.293.97c-.135.101-.164.249-.126.352a11.285 11.285 0 006.697 6.697c.103.038.25.009.352-.126l.97-1.293a1.875 1.875 0 011.955-.694l4.423 1.105c.834.209 1.42.959 1.42 1.82V19.5a3 3 0 01-3 3h-2.25C8.552 22.5 1.5 15.448 1.5 6.75V4.5z"
                            clip-rule="evenodd" />
                    </svg>
                    + 34 923 324 777
                </p>
            </div>
        </div>
    </div>

    <!--Copyright section-->
    <div class="bg-neutral-200 p-6 text-center dark:bg-neutral-700">
        <span>© 2023 Copyright:</span>
        <a class="font-semibold text-neutral-600 dark:text-neutral-400" href="https://tailwind-elements.com/">Vive Bailando
        </a>
    </div>
    </div>
</footer>
