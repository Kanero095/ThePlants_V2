<nav class="bg-transparent border-gray-200 dark:bg-lime-900">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        <a href="/home" class="flex ml-5 items-center space-x-3 rtl:space-x-reverse">
            <img class="h-14 w-auto" src="{{ asset('image/logo/Logo_ThePlants.png') }}" alt="The Plants Logo">
            <p class="text-lime-900 text-3xl font-bold dark:text-white md:text-4xl">
                THE PLANTS
            </p>
        </a>
        <button data-collapse-toggle="navbar-default" type="button"
            class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
            aria-controls="navbar-default" aria-expanded="false">
            <span class="sr-only">Open main menu</span>
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 17 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M1 1h15M1 7h15M1 13h15" />
            </svg>
        </button>
        <div class="hidden w-full md:block md:w-auto" id="navbar-default">
            <ul
                class="font-medium flex flex-col p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-transparent md:flex-row md:space-x-8 rtl:space-x-reverse md:mt-0 md:border-0 dark:border-gray-700">
                <li class="mb-1">
                    <a href="/home"
                        class="text-lime-900 hover:bg-lime-900 hover:text-white hover:font-bold rounded-md px-1 py-2 text-sm font-bold dark:text-white dark:hover:bg-white dark:hover:text-lime-900">
                        HOME
                    </a>
                </li>
                <li class="mb-1">
                    <a href="/plant"
                        class="text-lime-900 hover:bg-lime-900 hover:text-white hover:font-bold rounded-md px-1 py-2 text-sm font-bold dark:text-white dark:hover:bg-white dark:hover:text-lime-900">
                        PLANT
                    </a>
                </li>
                <li class="mb-1">
                    <a href="/preserve-plant"
                        class="text-lime-900 hover:bg-lime-900 hover:text-white hover:font-bold rounded-md px-1 py-2 text-sm font-bold dark:text-white dark:hover:bg-white dark:hover:text-lime-900">
                        PRESERVE-PLANT
                    </a>
                </li>
                <li class="mb-1">
                    <a href="/about"
                        class="text-lime-900 hover:bg-lime-900 hover:text-white hover:font-bold rounded-md px-1 py-2 text-sm font-bold dark:text-white dark:hover:bg-white dark:hover:text-lime-900">
                        ABOUT
                    </a>
                </li>

                {{-- button mode night --}}
                <li>
                    {{-- <label class="swap swap-rotate">

                        <!-- this hidden checkbox controls the state -->
                        <input type="checkbox" class="theme-controller" value="aqua" />

                        <!-- sun icon -->
                        <svg class="swap-off fill-current size-7" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24">
                            <path
                                d="M5.64,17l-.71.71a1,1,0,0,0,0,1.41,1,1,0,0,0,1.41,0l.71-.71A1,1,0,0,0,5.64,17ZM5,12a1,1,0,0,0-1-1H3a1,1,0,0,0,0,2H4A1,1,0,0,0,5,12Zm7-7a1,1,0,0,0,1-1V3a1,1,0,0,0-2,0V4A1,1,0,0,0,12,5ZM5.64,7.05a1,1,0,0,0,.7.29,1,1,0,0,0,.71-.29,1,1,0,0,0,0-1.41l-.71-.71A1,1,0,0,0,4.93,6.34Zm12,.29a1,1,0,0,0,.7-.29l.71-.71a1,1,0,1,0-1.41-1.41L17,5.64a1,1,0,0,0,0,1.41A1,1,0,0,0,17.66,7.34ZM21,11H20a1,1,0,0,0,0,2h1a1,1,0,0,0,0-2Zm-9,8a1,1,0,0,0-1,1v1a1,1,0,0,0,2,0V20A1,1,0,0,0,12,19ZM18.36,17A1,1,0,0,0,17,18.36l.71.71a1,1,0,0,0,1.41,0,1,1,0,0,0,0-1.41ZM12,6.5A5.5,5.5,0,1,0,17.5,12,5.51,5.51,0,0,0,12,6.5Zm0,9A3.5,3.5,0,1,1,15.5,12,3.5,3.5,0,0,1,12,15.5Z" />
                        </svg>

                        <!-- moon icon -->
                        <svg class="swap-on fill-current size-7" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path
                                d="M21.64,13a1,1,0,0,0-1.05-.14,8.05,8.05,0,0,1-3.37.73A8.15,8.15,0,0,1,9.08,5.49a8.59,8.59,0,0,1,.25-2A1,1,0,0,0,8,2.36,10.14,10.14,0,1,0,22,14.05,1,1,0,0,0,21.64,13Zm-9.5,6.69A8.14,8.14,0,0,1,7.08,5.22v.27A10.15,10.15,0,0,0,17.22,15.63a9.79,9.79,0,0,0,2.1-.22A8.11,8.11,0,0,1,12.14,19.73Z" />
                        </svg>

                    </label> --}}
                </li>
            </ul>
        </div>
    </div>
</nav>
